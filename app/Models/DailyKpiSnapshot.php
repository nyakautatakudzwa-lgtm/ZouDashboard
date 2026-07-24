<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DailyKpiSnapshot extends Model
{
    use HasFactory;

    protected $fillable = [
        'snapshot_date',
        'security_score',
        'active_incidents',
        'critical_vulnerabilities',
        'patch_compliance_pct',
        'mfa_adoption_pct',
        'phishing_click_pct',
    ];

    protected $casts = [
        'snapshot_date' => 'date',
        'security_score' => 'integer',
        'active_incidents' => 'integer',
        'critical_vulnerabilities' => 'integer',
        'patch_compliance_pct' => 'float',
        'mfa_adoption_pct' => 'float',
        'phishing_click_pct' => 'float',
    ];
}
