<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // Pakai cara standar ini supaya Laravel pasti ngebaca kolomnya
   protected $fillable = [
    'name',
    'username',
    'email',
    'phone',
    'password',
    'is_admin',
    'is_member',
      'photo',
];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function reservasis()
{
    return $this->hasMany(\App\Models\Reservasi::class, 'user_id');
}
}
