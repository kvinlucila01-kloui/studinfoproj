<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Section extends Model
{
    use HasFactory;

    protected $table = 'sections';

    protected $fillable = [
        'name',          // A, B, C, etc.
        'course_id',     // BS Civil Engineering, etc.
        'year_level',    // 1st Year, 2nd Year, etc.
        'capacity',
        'status'
    ];

    /**
     * Get the students for the section
     */
    public function students()
    {
        return $this->hasMany(Student::class, 'section_id');
    }

    /**
     * Get the schedules for the section
     */
    public function schedules()
    {
        return $this->hasMany(Schedule::class, 'section_id');

    }

   
}