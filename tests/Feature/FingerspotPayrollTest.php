<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\Employee;
use App\Models\User;
use App\Services\PayrollGeneratorService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FingerspotPayrollTest extends TestCase
{
    use RefreshDatabase;

    public function test_fingerspot_webhook_detects_shifts_calculates_late_penalty_and_generates_payroll(): void
    {
        $this->seed(DatabaseSeeder::class);

        $emp1 = Employee::create([
            'name' => 'Budi Santoso',
            'fingerspot_pin' => '101',
            'position' => 'Barista',
            'base_salary' => 3000000,
            'allowance' => 300000,
            'is_active' => true,
        ]);

        $emp2 = Employee::create([
            'name' => 'Siti Aminah',
            'fingerspot_pin' => '102',
            'position' => 'Kasir',
            'base_salary' => 2800000,
            'allowance' => 200000,
            'is_active' => true,
        ]);

        // Shift 1 (09:00 - 17:00): Budi scans in 12 minutes late at 09:12, out at 17:05
        $this->postJson('/api/fingerspot/webhook', [
            'type' => 'attlog',
            'cloud_id' => 'C263045107200B2D',
            'data' => [
                'pin' => '101',
                'scan' => '2026-12-08 09:12:00',
                'verify' => '1',
                'status_scan' => '0',
            ],
        ])->assertOk()->assertJson(['status' => 'ok', 'employee_matched' => true]);

        $this->postJson('/api/fingerspot/webhook', [
            'type' => 'attlog',
            'cloud_id' => 'C263045107200B2D',
            'data' => [
                'pin' => '101',
                'scan' => '2026-12-08 17:05:00',
                'verify' => '1',
                'status_scan' => '1',
            ],
        ])->assertOk();

        // Shift 2 (15:00 - 23:00): Siti scans in on time at 14:55, out at 23:02
        $this->postJson('/api/fingerspot/webhook', [
            'type' => 'attlog',
            'cloud_id' => 'C263045107200B2D',
            'data' => [
                'pin' => '102',
                'scan' => '2026-12-08 14:55:00',
                'verify' => '1',
                'status_scan' => '0',
            ],
        ])->assertOk();

        $this->postJson('/api/fingerspot/webhook', [
            'type' => 'attlog',
            'cloud_id' => 'C263045107200B2D',
            'data' => [
                'pin' => '102',
                'scan' => '2026-12-08 23:02:00',
                'verify' => '1',
                'status_scan' => '1',
            ],
        ])->assertOk();

        $att1 = Attendance::where('employee_id', $emp1->id)->firstOrFail();
        $this->assertEquals('S1', $att1->workShift->code);
        $this->assertEquals('late', $att1->status);
        $this->assertEquals(12, $att1->late_minutes);
        $this->assertEquals(12000, $att1->late_penalty_amount);

        $att2 = Attendance::where('employee_id', $emp2->id)->firstOrFail();
        $this->assertEquals('S2', $att2->workShift->code);
        $this->assertEquals('present', $att2->status);
        $this->assertEquals(0, $att2->late_minutes);
        $this->assertEquals(0, $att2->late_penalty_amount);

        // Generate monthly payroll for Dec 2026
        $payroll = app(PayrollGeneratorService::class)->generateForPeriod(12, 2026);
        $item1 = $payroll->items->firstWhere('employee_id', $emp1->id);
        $item2 = $payroll->items->firstWhere('employee_id', $emp2->id);

        $this->assertEquals(3300000 - 12000, $item1->net_salary);
        $this->assertEquals(3000000, $item2->net_salary);

        // Admin & payslip route accessible
        $admin = User::where('email', 'admin@alatkopimalang.co.id')->firstOrFail();
        $this->actingAs($admin)->get('/admin')->assertOk();
        $this->actingAs($admin)->get("/slip-gaji/{$item1->id}")->assertOk()->assertSee('Budi Santoso');
    }
}
