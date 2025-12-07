<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StudentScheduleController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $student = $user->student;
        
        if (!$student || !$student->section) {
            return view('nav.schedule', [
                'schedules' => collect(),
                'scheduleGrid' => [],
                'section' => null
            ]);
        }
        
        // Get the parent schedule record that matches student's section and course
        $parentSchedule = DB::table('schedules')
            ->where('section', $student->section)
            ->where('course', $student->course)
            ->first();
        
        if (!$parentSchedule) {
            return view('nav.schedule', [
                'schedules' => collect(),
                'scheduleGrid' => [],
                'section' => (object)[
                    'name' => $student->section,
                    'section_name' => $student->section,
                    'grade_level' => $student->year_level,
                    'school_year' => $student->academic_year
                ]
            ]);
        }
        
        // Get all classes for this schedule
        $schedules = DB::table('schedule_classes')
            ->where('schedule_id', $parentSchedule->id)
            ->get()
            ->map(function($class) {
                return (object)[
                    'id' => $class->id,
                    'subject' => (object)['subject_name' => $class->subject, 'name' => $class->subject],
                    'teacher' => (object)['name' => $class->instructor],
                    'room' => (object)['room_name' => $class->room, 'name' => $class->room],
                    'day' => $class->day,
                    'start_time' => $class->start_time,
                    'end_time' => $class->end_time
                ];
            });
        
        // Group schedules by day and time
        $scheduleGrid = $this->organizeScheduleGrid($schedules);
        
        return view('nav.schedule', [
            'schedules' => $schedules,
            'scheduleGrid' => $scheduleGrid,
            'section' => (object)[
                'name' => $student->section,
                'section_name' => $parentSchedule->college . ' ' . $parentSchedule->course . ' - Section ' . $student->section,
                'grade_level' => $student->year_level,
                'school_year' => $student->academic_year
            ]
        ]);
    }
    
    private function organizeScheduleGrid($schedules)
    {
        $grid = [];
        
        foreach ($schedules as $schedule) {
            if (!$schedule->start_time || !$schedule->end_time || !$schedule->day) {
                continue;
            }
            
            $startTime = date('H:i', strtotime($schedule->start_time));
            $endTime = date('H:i', strtotime($schedule->end_time));
            $day = ucfirst($schedule->day);
            
            // Calculate time slots (each slot is 30 minutes)
            $start = strtotime($schedule->start_time);
            $end = strtotime($schedule->end_time);
            $timeSlots = ($end - $start) / 1800; // 1800 seconds = 30 minutes
            
            if (!isset($grid[$day])) {
                $grid[$day] = [];
            }
            
            $grid[$day][$startTime] = [
                'schedule' => $schedule,
                'rowspan' => max(1, $timeSlots),
                'end_time' => $endTime
            ];
        }
        
        return $grid;
    }
}