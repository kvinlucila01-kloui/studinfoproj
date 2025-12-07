<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    use HasFactory;

    protected $table = 'schedules';

    protected $fillable = [
        'college',
        'course',
        'year_level',
        'section'    // This stores section letter like "A", "B", "C"
    ];

    /**
     * Get the classes for the schedule.
     */
    public function classes()
    {
        return $this->hasMany(ScheduleClass::class, 'schedule_id');
    }
}