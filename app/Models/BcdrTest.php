<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BcdrTest extends Model
{
    use HasFactory;

    protected $table = 'bcdr_tests';

    protected $fillable = [
        'system_name',
        'backup_type',
        'backup_success',
        'rto_hours',
        'rpo_hours',
        'rto_achieved',
        'rpo_achieved',
        'last_dr_test_date',
    ];

    protected $casts = [
        'backup_success' => 'boolean',
        'rto_achieved' => 'boolean',
        'rpo_achieved' => 'boolean',
        'rto_hours' => 'integer',
        'rpo_hours' => 'integer',
        'last_dr_test_date' => 'date',
    ];
}
