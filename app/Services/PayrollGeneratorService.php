<?php

namespace App\Services;

use App\Models\Attendance;
use App\Models\Employee;
use App\Models\Payroll;
use App\Models\PayrollItem;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class PayrollGeneratorService
{
    public function generateForPeriod(int $month, int $year): Payroll
    {
        $periodStart = Carbon::createFromDate($year, $month, 1)->startOfMonth();
        $periodEnd = $periodStart->copy()->endOfMonth();

        return DB::transaction(function () use ($month, $year, $periodStart, $periodEnd) {
            $payroll = Payroll::query()->firstOrCreate(
                [
                    'period_year' => $year,
                    'period_month' => $month,
                ],
                [
                    'period_start' => $periodStart->toDateString(),
                    'period_end' => $periodEnd->toDateString(),
                    'status' => 'draft',
                ]
            );

            $employees = Employee::query()->where('is_active', true)->orderBy('name')->get();

            foreach ($employees as $employee) {
                $attendances = Attendance::query()
                    ->where('employee_id', $employee->id)
                    ->whereBetween('work_date', [$periodStart->toDateString(), $periodEnd->toDateString()])
                    ->get();

                $presentDays = $attendances->whereIn('status', ['present', 'late'])->count();
                $lateDays = $attendances->where('status', 'late')->count();
                $lateMinutes = (int) $attendances->sum('late_minutes');
                $latePenaltyTotal = (int) $attendances->sum('late_penalty_amount');
                $overtimeMinutes = (int) $attendances->sum('overtime_minutes');

                $overtimePay = $employee->overtime_rate_per_hour > 0
                    ? (int) round(($overtimeMinutes / 60) * $employee->overtime_rate_per_hour)
                    : 0;

                $existingItem = PayrollItem::query()
                    ->where('payroll_id', $payroll->id)
                    ->where('employee_id', $employee->id)
                    ->first();

                $bonus = $existingItem?->bonus ?? 0;
                $otherDeduction = $existingItem?->other_deduction ?? 0;

                $gross = $employee->base_salary + $employee->allowance + $bonus + $overtimePay;
                $netSalary = max(0, $gross - ($latePenaltyTotal + $otherDeduction));

                PayrollItem::query()->updateOrCreate(
                    [
                        'payroll_id' => $payroll->id,
                        'employee_id' => $employee->id,
                    ],
                    [
                        'base_salary' => $employee->base_salary,
                        'allowance' => $employee->allowance,
                        'bonus' => $bonus,
                        'overtime_pay' => $overtimePay,
                        'total_present_days' => $presentDays,
                        'total_late_days' => $lateDays,
                        'total_late_minutes' => $lateMinutes,
                        'late_penalty_total' => $latePenaltyTotal,
                        'other_deduction' => $otherDeduction,
                        'deduction_notes' => $existingItem?->deduction_notes,
                        'net_salary' => $netSalary,
                    ]
                );
            }

            return $payroll->fresh(['items.employee']);
        });
    }
}
