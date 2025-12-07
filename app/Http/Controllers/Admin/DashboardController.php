<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Define all colleges with full names
        $allColleges = [
            'Engineering' => 'College of Engineering',
            'CCS' => 'College of Computer Studies',
            'CBA' => 'College of Business Administration',
            'Education' => 'College of Education',
            'CAS' => 'College of Arts and Sciences',
            'Agriculture' => 'College of Agriculture',
            // Add more colleges as needed
        ];

        // Total counts
        $totalStudents = Student::count();
        $activeStudents = Student::where('status', 'active')->count();
        $droppedStudents = Student::where('status', 'dropped')->count();
        
        // Count unique courses from students
        $totalCourses = Student::distinct('course')->count('course');

        // Gender counts
        $maleStudents = Student::where('gender', 'Male')->count();
        $femaleStudents = Student::where('gender', 'Female')->count();

        // Students by college - get actual data
        $studentsByCollegeRaw = Student::select('college', DB::raw('count(*) as total'))
            ->groupBy('college')
            ->pluck('total', 'college')
            ->toArray();

        // Build college stats with full names and include colleges with 0 students
        $collegeStats = [];
        foreach ($allColleges as $abbr => $fullName) {
            $count = $studentsByCollegeRaw[$abbr] ?? 0;
            $collegeStats[] = [
                'college' => $fullName,
                'abbreviation' => $abbr,
                'total' => $count,
                'percentage' => $totalStudents > 0 ? round(($count / $totalStudents) * 100, 1) : 0
            ];
        }

        // Sort by total (descending) to show colleges with most students first
        usort($collegeStats, function($a, $b) {
            return $b['total'] - $a['total'];
        });

        // Students by year level
        $studentsByYear = Student::select('year_level', DB::raw('count(*) as total'))
            ->groupBy('year_level')
            ->orderBy('year_level')
            ->get();

        // Students by status
        $studentsByStatus = Student::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->get();

        // Recent students (last 10)
        $recentStudents = Student::orderBy('created_at', 'desc')
            ->take(10)
            ->get()
            ->map(function($student) use ($allColleges) {
                // Replace college abbreviation with full name in display
                $student->college_full = $allColleges[$student->college] ?? $student->college;
                return $student;
            });

        // Students enrolled per month (current year)
        $enrollmentTrend = Student::select(
                DB::raw('MONTH(created_at) as month'),
                DB::raw('count(*) as total')
            )
            ->whereYear('created_at', date('Y'))
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        return view('admin.nav.home', compact(
            'totalStudents',
            'activeStudents',
            'droppedStudents',
            'totalCourses',
            'maleStudents',
            'femaleStudents',
            'studentsByYear',
            'studentsByStatus',
            'recentStudents',
            'enrollmentTrend',
            'collegeStats'
        ));
    }
}