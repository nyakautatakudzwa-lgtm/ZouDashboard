<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Endpoint extends Model
{
    use HasFactory;

    protected $fillable = [
        'hostname',
        'ip_address',
        'os_name',
        'os_version',
        'agent_status',
        'is_protected',
        'av_status',
        'edr_status',
        'encryption_status',
        'source_system',
        'last_seen',
    ];

    protected $casts = [
        'is_protected' => 'boolean',
        'last_seen' => 'datetime',
    ];
}
