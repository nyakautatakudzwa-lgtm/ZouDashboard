<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SignInLog extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'user_upn',
        'user_type',
        'app_name',
        'ip_address',
        'location',
        'status',
        'failure_reason',
        'mfa_used',
        'conditional_access',
        'created_at',
    ];

    protected $casts = [
        'mfa_used' => 'boolean',
        'created_at' => 'datetime',
    ];
}
