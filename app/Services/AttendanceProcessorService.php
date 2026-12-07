<?php

namespace App\Services;

use App\Models\Attendance;
use App\Models\AttendanceLog;
use App\Models\Employee;
use App\Models\HrSetting;
use App\Models\WorkShift;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class AttendanceProcessorService
{
    public function ingestLog(array $data, string $source = 'webhook'): AttendanceLog
    {
        $cloudId = trim((string) ($data['cloud_id'] ?? HrSetting::getValue('fingerspot_cloud_id', '')));
        $pin = trim((string) ($data['pin'] ?? $data['fingerspot_pin'] ?? ''));
        $scannedAt = Carbon::parse($data['scan'] ?? $data['scanned_at'], config('app.timezone', 'Asia/Jakarta'));

        $employee = Employee::query()->where('fingerspot_pin', $pin)->first();

        $log = AttendanceLog::query()->updateOrCreate(
            [
                'cloud_id' => $cloudId !== '' ? $cloudId : null,
                'fingerspot_pin' => $pin,
                'scanned_at' => $scannedAt,
            ],
            [
                'employee_id' => $employee?->id,
                'verify_mode' => isset($data['verify']) ? (string) $data['verify'] : null,
                'status_scan' => isset($data['status_scan']) ? (string) $data['status_scan'] : null,
                'source' => $source,
                'raw_payload' => $data['raw_payload'] ?? $data,
            ]
        );

        if ($employee) {
            $this->processEmployeeDay($employee, $scannedAt->copy()->startOfDay());
        }

        return $log;
    }

    public function processEmployeeDay(Employee $employee, Carbon $workDate): ?Attendance
    {
        $existing = Attendance::query()
            ->where('employee_id', $employee->id)
            ->whereDate('work_date', $workDate->toDateString())
            ->first();

        if ($existing && $existing->is_manual_override) {
            return $existing;
        }

        $logs = AttendanceLog::query()
            ->where('employee_id', $employee->id)
            ->whereDate('scanned_at', $workDate->toDateString())
            ->orderBy('scanned_at')
            ->get();

        if ($logs->isEmpty()) {
            return $existing;
        }

        $checkInAt = $logs->first()->scanned_at->copy();
        $shift = $this->detectShift($checkInAt);

        $minCheckoutGap = max(10, (int) HrSetting::getValue('min_checkout_gap_minutes', 60));
        $checkOutAt = null;

        if ($logs->count() > 1) {
            $lastSameDay = $logs->last()->scanned_at->copy();
            if ($checkInAt->diffInMinutes($lastSameDay) >= $minCheckoutGap) {
                $checkOutAt = $lastSameDay;
            }
        }

        $lateMinutes = 0;
        $overtimeMinutes = 0;

        if ($shift) {
            $targetStart = $workDate->copy()->setTimeFromTimeString($shift->start_time);
            $tolerance = $shift->tolerance_minutes > 0
                ? $shift->tolerance_minutes
                : (int) HrSetting::getValue('late_tolerance_minutes', 0);

            $rawLate = (int) $targetStart->diffInMinutes($checkInAt, false);
            if ($rawLate > $tolerance) {
                $lateMinutes = $rawLate;
            }

            if ($checkOutAt) {
                $targetEnd = $workDate->copy()->setTimeFromTimeString($shift->end_time);
                if ($targetEnd->lessThan($targetStart)) {
                    $targetEnd->addDay();
                }
                $rawOvertime = (int) $targetEnd->diffInMinutes($checkOutAt, false);
                if ($rawOvertime > 0) {
                    $overtimeMinutes = $rawOvertime;
                }
            }
        }

        $penaltyPerMinute = max(0, (int) HrSetting::getValue('late_penalty_per_minute', 1000));
        $latePenaltyAmount = $lateMinutes * $penaltyPerMinute;

        $attributes = [
            'work_shift_id' => $shift?->id,
            'check_in_at' => $checkInAt,
            'check_out_at' => $checkOutAt,
            'status' => $lateMinutes > 0 ? 'late' : 'present',
            'late_minutes' => $lateMinutes,
            'late_penalty_amount' => $latePenaltyAmount,
            'overtime_minutes' => $overtimeMinutes,
            'is_manual_override' => false,
        ];

        if ($existing) {
            $existing->update($attributes);

            return $existing;
        }

        return Attendance::query()->create(array_merge([
            'employee_id' => $employee->id,
            'work_date' => $workDate->toDateString(),
        ], $attributes));
    }

    public function reprocessDateRange(Carbon $startDate, Carbon $endDate): int
    {
        $employees = Employee::query()->where('is_active', true)->get();
        $processed = 0;

        $cursor = $startDate->copy()->startOfDay();
        while ($cursor->lessThanOrEqualTo($endDate)) {
            foreach ($employees as $employee) {
                if ($this->processEmployeeDay($employee, $cursor)) {
                    $processed++;
                }
            }
            $cursor->addDay();
        }

        return $processed;
    }

    public function detectShift(Carbon $checkInAt): ?WorkShift
    {
        /** @var Collection<int, WorkShift> $shifts */
        $shifts = WorkShift::query()->where('is_active', true)->orderBy('start_time')->get();
        if ($shifts->isEmpty()) {
            return null;
        }

        $scanTime = $checkInAt->format('H:i:s');

        foreach ($shifts as $shift) {
            if ($scanTime >= $shift->scan_in_start && $scanTime <= $shift->scan_in_end) {
                return $shift;
            }
        }

        // Fallback: nearest shift start_time
        return $shifts->sortBy(function (WorkShift $shift) use ($checkInAt) {
            $target = $checkInAt->copy()->setTimeFromTimeString($shift->start_time);

            return abs($checkInAt->diffInMinutes($target, false));
        })->first();
    }
}
