<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Asset extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'asset_type',
        'ip_address',
        'mac_address',
        'is_critical_system',
        'has_unsupported_os',
        'owner_department',
    ];

    protected $casts = [
        'is_critical_system' => 'boolean',
        'has_unsupported_os' => 'boolean',
    ];
}
