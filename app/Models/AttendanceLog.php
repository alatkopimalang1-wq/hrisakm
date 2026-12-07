<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AttendanceLog extends Model
{
    protected $fillable = [
        'cloud_id',
        'fingerspot_pin',
        'employee_id',
        'scanned_at',
        'verify_mode',
        'status_scan',
        'source',
        'raw_payload',
    ];

    protected $casts = [
        'scanned_at' => 'datetime',
        'raw_payload' => 'array',
    ];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }
}
