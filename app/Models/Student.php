<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
    'user_id',
    'first_name',
    'middle_name',
    'last_name',
    'gender',
    'birthday',
    'phone',

    'house_no',
    'street',
    'barangay',
    'city',
    'province',
    'zip',

    'student_number',
    'academic_year',
    'lrn',
    'college',
    'course',
    'year_level',
    'section',
    'status'
];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
