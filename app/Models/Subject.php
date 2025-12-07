<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    use HasFactory;

    protected $table = 'subjects';

    protected $fillable = [
        'subject_code',
        'subject_name',
        'name',
        'description',
        'units',
        'course_id',
        'year_level',
    ];

    /**
     * Get the schedule classes for the subject
     */
    public function scheduleClasses()
    {
        return $this->hasMany(ScheduleClass::class, 'subject', 'id');
    }
}