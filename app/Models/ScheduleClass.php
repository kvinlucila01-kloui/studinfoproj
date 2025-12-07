<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ScheduleClass extends Model
{
    use HasFactory;

    protected $fillable = [
        'schedule_id',
        'subject',
        'instructor',
        'day',
        'room',
        'start_time',
        'end_time'
    ];

    /**
     * Get the schedule that owns the class.
     */
    public function schedule()
    {
        return $this->belongsTo(Schedule::class);
    }
    /**
     * Get the subject for this class.
     * 'subject' column contains the subject ID
     */
    public function subjectRelation()
    {
        return $this->belongsTo(Subject::class, 'subject', 'id');
    }
    
}