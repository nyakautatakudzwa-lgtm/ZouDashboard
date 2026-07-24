<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FrameworkMapping extends Model
{
    use HasFactory;

    protected $fillable = [
        'framework',
        'control_id',
        'control_name',
        'status',
        'coverage_percentage',
        'mapped_metric',
    ];

    protected $casts = [
        'coverage_percentage' => 'float',
    ];
}
