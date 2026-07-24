<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SocMetric extends Model
{
    use HasFactory;

    protected $table = 'soc_metrics_hourly';

    protected $fillable = [
        'hour_timestamp',
        'events_collected',
        'alerts_investigated',
        'escalated_incidents',
        'false_positive_rate',
        'avg_mttd_seconds',
        'avg_mttr_seconds',
    ];

    protected $casts = [
        'hour_timestamp' => 'datetime',
        'events_collected' => 'integer',
        'alerts_investigated' => 'integer',
        'escalated_incidents' => 'integer',
        'false_positive_rate' => 'float',
        'avg_mttd_seconds' => 'integer',
        'avg_mttr_seconds' => 'integer',
    ];
}
