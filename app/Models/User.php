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
        'address',
        'role',
        'profile_picture',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function pets()
{
    return $this->hasMany(Pet::class, 'user_id');
}


    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }
    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
