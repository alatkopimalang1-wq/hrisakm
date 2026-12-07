<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Employee extends Model
{
    protected $fillable = [
        'name',
        'fingerspot_pin',
        'position',
        'department',
        'phone',
        'join_date',
        'base_salary',
        'allowance',
        'overtime_rate_per_hour',
        'bank_name',
        'bank_account_number',
        'bank_account_holder',
        'is_active',
    ];

    protected $casts = [
        'join_date' => 'date',
        'base_salary' => 'integer',
        'allowance' => 'integer',
        'overtime_rate_per_hour' => 'integer',
        'is_active' => 'boolean',
    ];

    public function attendanceLogs(): HasMany
    {
        return $this->hasMany(AttendanceLog::class);
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    public function payrollItems(): HasMany
    {
        return $this->hasMany(PayrollItem::class);
    }
}
