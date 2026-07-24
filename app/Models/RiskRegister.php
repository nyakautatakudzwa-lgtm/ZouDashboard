<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RiskRegister extends Model
{
    use HasFactory;

    protected $table = 'risk_registers';

    protected $fillable = [
        'risk_id',
        'title',
        'risk_level',
        'category',
        'owner',
        'treatment_status',
        'treatment_due_date',
        'mitigation_plan',
    ];

    protected $casts = [
        'treatment_due_date' => 'date',
    ];
}
