<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
    'name',
    'email',
    'password',
    'is_active',
    'disabled_at',
    'receive_alerts',
    'invitation_token',
    'invited_by',
];

    protected $hidden = [
        'password',
        'remember_token',
        'invitation_token',
    ];

    protected function casts(): array
    {
    return [
        'email_verified_at' => 'datetime',
        'is_active'         => 'boolean',
        'disabled_at'       => 'datetime',
        'receive_alerts'    => 'boolean',
    ];
    }
}