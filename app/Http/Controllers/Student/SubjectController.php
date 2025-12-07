<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SubjectController extends Controller
{
    private $prefixes = [
        // GENERAL
        'GEC' => 'GEC',
        'PE' => 'PE',
        'NSTP' => 'NSTP',

        // ENGINEERING
        'BS Civil Engineering' => 'CENG',
        'BS Mechanical Engineering' => 'MENG',
        'BS Electrical Engineering' => 'EENG',
        'BS Electronics Engineering' => 'ELEX',
        'BS Industrial Engineering' => 'IENG',

        // CCS
        'BS Information Technology' => 'ITEC',
        'BS Computer Science' => 'COSC',
        'BS Information Systems' => 'INFS',
        'BS Data Science' => 'DATA',
        'BS Cybersecurity' => 'CYSE',

        // CBA
        'BS Accountancy' => 'ACCT',
        'BSBA' => 'BSBA',
        'BS Marketing Management' => 'MARK',
        'BS Financial Management' => 'FINM',
        'BS Human Resource Management' => 'HRM',
        'BS Operations Management' => 'OPSM',
        'BS Entrepreneurship' => 'ENTR',

        // CAS
        'BA Communication' => 'COMM',
        'BA English' => 'ENGL',
        'BS Psychology' => 'PSYC',
        'BS Biology' => 'BIOL',
        'BS Environmental Science' => 'ENVS',

        // CCJ
        'BS Criminology' => 'CRIM',

        // CHM
        'BS Hospitality Management' => 'HOPS',
        'BS Tourism Management' => 'TOUR',

        // CTE
        'BSED English' => 'BSEEN',
        'BSED Science' => 'BSESC',
        'BSED Math' => 'BSEMA',
        'BSED Filipino' => 'BSEFI',
        'BEED' => 'BEED',
    ];

    public function index()
    {
        $user = Auth::user();
        $student = $user->student;

        if (!$student || !$student->section) {
            return $this->emptyView();
        }

        $parentSchedule = DB::table('schedules')
            ->where('section', $student->section)
            ->where('course', $student->course)
            ->first();

        if (!$parentSchedule) {
            return $this->emptyView($student);
        }

        $subjects = DB::table('schedule_classes')
            ->where('schedule_id', $parentSchedule->id)
            ->select('subject', 'instructor', 'room')
            ->distinct()
            ->get()
            ->map(function ($class) use ($student) {

                $generatedCode = $this->generateStaticCode(
                    $student->course,
                    $student->year_level,
                    $class->subject
                );

                return (object) [
                    'course_code' => $generatedCode,
                    'descriptive_title' => $class->subject,
                    'subject_type' => 'Lecture',
                    'unit' => 3,
                    'lecture_unit' => 3,
                    'lab_unit' => 0,
                    'instructor' => $class->instructor,
                    'room' => $class->room
                ];
            });

        return view('nav.subjects', [
            'subjects' => $subjects,
            'totalUnits' => $subjects->sum('unit'),
            'lectureUnits' => $subjects->sum('lecture_unit'),
            'labUnits' => $subjects->sum('lab_unit'),
            'studentInfo' => (object)[
                'section' => $student->section,
                'year_level' => $student->year_level,
                'academic_year' => $student->academic_year,
                'course' => $student->course,
                'college' => $parentSchedule->college ?? ''
            ]
        ]);
    }

    /**
     * ======================================================
     * STATIC COURSE CODE GENERATOR (YOUR RULES EXACTLY)
     * ======================================================
     * Major: ITEC 101, ITEC 203, COSC 102, etc.
     * GEC: GEC 101, GEC 102, etc.
     * PE: PE 101, PE 102
     * NSTP: NSTP 101
     */
    private function generateStaticCode($course, $year, $subject)
    {
        $year = intval($year); // 1–4

        $subjectUpper = strtoupper($subject);

        /**
         * -------------------------------
         * GENERAL EDUCATION SUBJECTS
         * -------------------------------
         */
        if (str_contains($subjectUpper, 'NSTP')) {
            return "NSTP {$year}01";
        }

        if (preg_match('/\bPE\b/', $subjectUpper)) {
            return "PE {$year}01";
        }

        // GEC – all general education subjects
        if (str_contains($subjectUpper, 'GEC') ||
            str_contains($subjectUpper, 'GENERAL') ||
            str_contains($subjectUpper, 'GE ')) {

            return "GEC {$year}01";
        }

        /**
         * -------------------------------
         * MAJOR SUBJECTS
         * -------------------------------
         */

        // Find prefix for course
        $prefix = $this->prefixes[$course] ?? 'SUBJ';

        // Generate a stable index (01–99)
        $index = substr(abs(crc32($subject)), 0, 2);
        if ($index === "00") $index = "01";

        // Final format
        return $prefix . " " . $year . $index;
    }

    /**
     * Empty state (no schedule found)
     */
    private function emptyView($student = null)
    {
        return view('nav.subjects', [
            'subjects' => collect(),
            'totalUnits' => 0,
            'lectureUnits' => 0,
            'labUnits' => 0,
            'studentInfo' => $student
        ]);
    }
}
