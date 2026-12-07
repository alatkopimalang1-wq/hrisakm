<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WorkShift extends Model
{
    protected $fillable = [
        'name',
        'code',
        'start_time',
        'end_time',
        'scan_in_start',
        'scan_in_end',
        'tolerance_minutes',
        'is_active',
    ];

    protected $casts = [
        'tolerance_minutes' => 'integer',
        'is_active' => 'boolean',
    ];

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }
}
