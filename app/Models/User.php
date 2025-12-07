<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

   protected $fillable = [
    'first_name',
    'middle_name',
    'last_name',
    'gender',
    'birthday',

    'house_no',
    'street',
    'barangay',
    'city',
    'province',
    'zip',

    'email',
    'phone',
    'password',
    'role',
];



    protected $hidden = [
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    // ✅ Add this
    public function student()
    {
        return $this->hasOne(Student::class);
        return $this->hasOne(\App\Models\Student::class, 'user_id');
    }

   // In App\Models\User.php


    


}
