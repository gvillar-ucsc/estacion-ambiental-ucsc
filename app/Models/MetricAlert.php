<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MetricAlert extends Model
{
    protected $fillable = [
        'scope',
        'message_id',
        'triggered_at',
        'resolved_at',
    ];

    protected $casts = [
        'triggered_at' => 'datetime',
        'resolved_at'  => 'datetime',
    ];
}