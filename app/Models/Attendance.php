<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Attendance extends Model
{
    protected $fillable = [
        'employee_id',
        'work_date',
        'work_shift_id',
        'check_in_at',
        'check_out_at',
        'status',
        'late_minutes',
        'late_penalty_amount',
        'overtime_minutes',
        'notes',
        'is_manual_override',
    ];

    protected $casts = [
        'work_date' => 'date',
        'check_in_at' => 'datetime',
        'check_out_at' => 'datetime',
        'late_minutes' => 'integer',
        'late_penalty_amount' => 'integer',
        'overtime_minutes' => 'integer',
        'is_manual_override' => 'boolean',
    ];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function workShift(): BelongsTo
    {
        return $this->belongsTo(WorkShift::class);
    }
}
