<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FirewallEvent extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'source_system',
        'external_id',
        'attack_type',
        'action',
        'source_ip',
        'destination_ip',
        'destination_port',
        'bytes',
        'created_at',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'bytes' => 'integer',
    ];
}
