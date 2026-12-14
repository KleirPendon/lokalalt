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
        'email',
        'phone_number',
        'birthdate',
        'gender',
        'address',
        'password',
        'role',
        'is_verified',
        'text_government_id_number',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'birthdate'   => 'date',
            'is_verified' => 'boolean',
            'password'    => 'hashed',
        ];
    }

    public function skills()
    {
        return $this->hasMany(Skill::class);
    }
}