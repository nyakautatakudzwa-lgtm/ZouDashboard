<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmailThreat extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'sender',
        'recipient',
        'subject',
        'threat_type',
        'action_taken',
        'has_attachment',
        'attachment_name',
        'created_at',
    ];

    protected $casts = [
        'has_attachment' => 'boolean',
        'created_at' => 'datetime',
    ];
}
