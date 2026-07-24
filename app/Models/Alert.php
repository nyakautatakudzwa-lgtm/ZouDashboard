<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Alert extends Model
{
    use HasFactory;

    protected $fillable = [
        'source_system',
        'external_id',
        'title',
        'event_type',
        'severity',
        'status',
        'source_ip',
        'destination_ip',
        'affected_hostname',
        'description',
        'detected_at',
        'resolved_at',
        'raw_payload',
    ];

    protected $casts = [
        'detected_at' => 'datetime',
        'resolved_at' => 'datetime',
        'raw_payload' => 'array',
    ];
}
