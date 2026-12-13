<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'role',
        'district',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'is_active' => 'boolean',
            'email_verified_at' => 'datetime',
        ];
    }

    public function getRoleLabelAttribute(): string
    {
        return [
            'admin' => 'Admin',
            'owner' => 'Pengelola',
            'assistant' => 'Pendamping',
            'agent' => 'Agen',
            'quality' => 'Petugas Mutu',
            'finance' => 'Keuangan',
        ][$this->role] ?? $this->role;
    }
}
