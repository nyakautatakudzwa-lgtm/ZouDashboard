<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AwarenessTraining extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_upn',
        'user_group',
        'training_completed',
        'phishing_sim_clicked',
        'reported_phishing_email',
        'last_training_date',
    ];

    protected $casts = [
        'training_completed' => 'boolean',
        'phishing_sim_clicked' => 'boolean',
        'reported_phishing_email' => 'boolean',
        'last_training_date' => 'date',
    ];
}
