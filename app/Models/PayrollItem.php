<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PayrollItem extends Model
{
    protected $fillable = [
        'payroll_id',
        'employee_id',
        'base_salary',
        'allowance',
        'bonus',
        'overtime_pay',
        'total_present_days',
        'total_late_days',
        'total_late_minutes',
        'late_penalty_total',
        'other_deduction',
        'deduction_notes',
        'net_salary',
    ];

    protected $casts = [
        'base_salary' => 'integer',
        'allowance' => 'integer',
        'bonus' => 'integer',
        'overtime_pay' => 'integer',
        'total_present_days' => 'integer',
        'total_late_days' => 'integer',
        'total_late_minutes' => 'integer',
        'late_penalty_total' => 'integer',
        'other_deduction' => 'integer',
        'net_salary' => 'integer',
    ];

    public function payroll(): BelongsTo
    {
        return $this->belongsTo(Payroll::class);
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function recalculateNetSalary(): void
    {
        $gross = $this->base_salary + $this->allowance + $this->bonus + $this->overtime_pay;
        $deductions = $this->late_penalty_total + $this->other_deduction;

        $this->net_salary = max(0, $gross - $deductions);
        $this->save();
    }
}
