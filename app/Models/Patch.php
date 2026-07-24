<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Patch extends Model
{
    use HasFactory;

    protected $fillable = [
        'hostname',
        'os_name',
        'missing_patch_id',
        'patch_severity',
        'is_installed',
        'is_eol_software',
        'days_overdue',
    ];

    protected $casts = [
        'is_installed' => 'boolean',
        'is_eol_software' => 'boolean',
        'days_overdue' => 'integer',
    ];
}
