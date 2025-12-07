<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    /**
     * Map abbreviated college names to full names
     */
    private function getFullCollegeName($abbreviation)
    {
        $collegeMap = [
            'Engineering' => 'College of Engineering',
            'CCS' => 'College of Computer Studies',
            'CBA' => 'College of Business Administration',
            'CAS' => 'College of Arts & Sciences',
            'Education' => 'College of Education',
            'Agriculture' => 'College of Agriculture',
            // Add variations
            'College of Engineering' => 'College of Engineering',
            'College of Computer Studies' => 'College of Computer Studies',
            'College of Business Administration' => 'College of Business Administration',
            'College of Arts & Sciences' => 'College of Arts & Sciences',
            'College of Education' => 'College of Education',
            'College of Agriculture' => 'College of Agriculture',
        ];

        return $collegeMap[$abbreviation] ?? $abbreviation;
    }

    /**
     * Get predefined courses for each college - UPDATED WITH YOUR ACTUAL COURSES
     */
    private function getPredefinedCourses()
    {
        return [
            'College of Engineering' => [
                'BS Civil Engineering',
                'BS Mechanical Engineering',
                'BS Electrical Engineering',
                'BS Electronics Engineering',
                'BS Industrial Engineering',
            ],
            'College of Computer Studies' => [
                'BS Information Technology',
                'BS Computer Science',
                'BS Information Systems',
                'BS Data Science',
                'BS Cybersecurity',
            ],
            'College of Business Administration' => [
                'BS Accountancy',
                'BSBA',
                'BS Marketing Management',
                'BS Financial Management',
                'BS Human Resource Management',
                'BS Operations Management',
                'BS Entrepreneurship',
            ],
            'College of Arts & Sciences' => [
                'BPA Communication',
                'BS Psychology',
                'BA Political Science',
                'BA Sociology',
            ],
            'College of Education' => [
                'BSE English',
                'BSE Math',
                'BSE Science',
                'BEED',
                'BSE Social Studies',
                'BSE Filipino',
                'BSE MAPEH',
                'BSE Technology and Livelihood Education',
            ],
            'College of Agriculture' => [
                'BS Agriculture',
                'BS Agricultural Engineering',
                'BS Agribusiness Management',
                'BS Food Technology',
            ],
        ];
    }

    /**
     * Display all colleges as cards (Main View)
     */
    public function index()
    {
        // Define all colleges - these will always show
        $allColleges = [
            'College of Engineering',
            'College of Computer Studies',
            'College of Business Administration',
            'College of Arts & Sciences',
            'College of Education',
            'College of Agriculture'
        ];

        $predefinedCourses = $this->getPredefinedCourses();

        // Initialize colleges array with all colleges and their predefined courses
        $collegesArray = [];
        foreach ($allColleges as $collegeName) {
            $collegesArray[$collegeName] = [
                'courses' => [],
                'total_students' => 0
            ];

            // Initialize all predefined courses for this college
            foreach ($predefinedCourses[$collegeName] as $courseName) {
                $collegesArray[$collegeName]['courses'][$courseName] = [
                    'students' => [],
                    'total_students' => 0
                ];
            }
        }

        // Get all students with their college and course information
        $students = Student::select(
            'id',
            'first_name',
            'middle_name',
            'last_name',
            'college',
            'course',
            'year_level',
            'section',
            'student_number',
            'status'
        )
        ->orderBy('college')
        ->orderBy('course')
        ->orderBy('year_level')
        ->orderBy('section')
        ->orderBy('last_name')
        ->get();

        // Organize data by college -> course -> students
        foreach ($students as $student) {
            // Convert abbreviated college name to full name
            $originalCollege = $student->college ?? 'Unassigned';
            $collegeName = $this->getFullCollegeName($originalCollege);
            $courseName = $student->course ?? 'No Course';

            // Initialize college if not exists (for colleges not in our predefined list)
            if (!isset($collegesArray[$collegeName])) {
                $collegesArray[$collegeName] = [
                    'courses' => [],
                    'total_students' => 0
                ];
            }

            // Initialize course if not exists
            if (!isset($collegesArray[$collegeName]['courses'][$courseName])) {
                $collegesArray[$collegeName]['courses'][$courseName] = [
                    'students' => [],
                    'total_students' => 0
                ];
            }

            // Add student to course
            $collegesArray[$collegeName]['courses'][$courseName]['students'][] = $student;
            $collegesArray[$collegeName]['courses'][$courseName]['total_students']++;
            $collegesArray[$collegeName]['total_students']++;
        }

        // Sort colleges alphabetically
        ksort($collegesArray);

        // Convert to the format needed for the view
        $colleges = [];
        foreach ($collegesArray as $collegeName => $collegeData) {
            $colleges[$collegeName] = [
                'courses' => collect($collegeData['courses']),
                'total_students' => $collegeData['total_students']
            ];
        }

        return view('admin.nav.courses', compact('colleges'));
    }

    /**
     * Display specific college details with all courses, year levels, and sections
     */
    public function show($college)
    {
        $collegeName = urldecode($college);
        
        // Get predefined courses for this college
        $predefinedCourses = $this->getPredefinedCourses();
        $collegeCoursesArray = $predefinedCourses[$collegeName] ?? [];

        // Initialize all courses
        $courses = [];
        foreach ($collegeCoursesArray as $courseName) {
            $courses[$courseName] = [
                'students' => [],
                'total_students' => 0
            ];
        }

        // Create reverse mapping to find abbreviated names
        $reverseMap = [
            'College of Engineering' => ['Engineering', 'College of Engineering'],
            'College of Computer Studies' => ['CCS', 'College of Computer Studies'],
            'College of Business Administration' => ['CBA', 'College of Business Administration'],
            'College of Arts & Sciences' => ['CAS', 'College of Arts & Sciences'],
            'College of Education' => ['Education', 'College of Education'],
            'College of Agriculture' => ['Agriculture', 'College of Agriculture'],
        ];

        // Get possible variations of college name
        $possibleNames = $reverseMap[$collegeName] ?? [$collegeName];
        
        // Get all students for this specific college
        $students = Student::where(function($query) use ($possibleNames) {
            foreach ($possibleNames as $name) {
                $query->orWhere('college', $name);
            }
        })
        ->select(
            'id',
            'first_name',
            'middle_name',
            'last_name',
            'college',
            'course',
            'year_level',
            'section',
            'student_number',
            'status'
        )
        ->orderBy('course')
        ->orderBy('year_level')
        ->orderBy('section')
        ->orderBy('last_name')
        ->get();

        // Organize students by course
        foreach ($students as $student) {
            $courseName = $student->course ?? 'No Course';

            // Initialize course if not exists (for courses not in predefined list)
            if (!isset($courses[$courseName])) {
                $courses[$courseName] = [
                    'students' => [],
                    'total_students' => 0
                ];
            }

            // Add student to course
            $courses[$courseName]['students'][] = $student;
            $courses[$courseName]['total_students']++;
        }

        // Convert to collection
        $courses = collect($courses);

        // Calculate total students
        $totalStudents = $students->count();

        // Calculate total sections (unique year_level + section combinations)
        $totalSections = $students->groupBy(function($student) {
            return $student->year_level . '-' . $student->section;
        })->count();

        return view('admin.nav.college-details', compact('collegeName', 'courses', 'totalStudents', 'totalSections'));
    }

    /**
     * Update student section
     */
    public function updateSection(Request $request, $id)
    {
        $request->validate([
            'year_level' => 'required|string',
            'section' => 'required|string',
        ]);

        $student = Student::findOrFail($id);
        $student->year_level = $request->year_level;
        $student->section = $request->section;
        $student->save();

        return response()->json([
            'success' => true,
            'message' => 'Student section updated successfully'
        ]);
    }

    /**
     * Update student status
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:active,dropped',
        ]);

        $student = Student::findOrFail($id);
        $student->status = $request->status;
        $student->save();

        return response()->json([
            'success' => true,
            'message' => 'Student status updated successfully'
        ]);
    }

    /**
     * Get statistics for dashboard or analytics
     */
    public function getStatistics()
    {
        $stats = [
            'total_students' => Student::count(),
            'by_college' => Student::selectRaw('college, COUNT(*) as count')
                ->groupBy('college')
                ->get(),
            'by_year_level' => Student::selectRaw('year_level, COUNT(*) as count')
                ->groupBy('year_level')
                ->get(),
            'by_section' => Student::selectRaw('section, COUNT(*) as count')
                ->groupBy('section')
                ->get()
        ];

        return response()->json($stats);
    }

    /**
     * Search for students by name, course, or college
     */
    public function search(Request $request)
    {
        $query = $request->input('q');

        $students = Student::where(function($q) use ($query) {
            $q->where('first_name', 'LIKE', "%{$query}%")
              ->orWhere('last_name', 'LIKE', "%{$query}%")
              ->orWhere('middle_name', 'LIKE', "%{$query}%")
              ->orWhere('course', 'LIKE', "%{$query}%")
              ->orWhere('college', 'LIKE', "%{$query}%")
              ->orWhere('student_number', 'LIKE', "%{$query}%");
        })
        ->select('id', 'first_name', 'middle_name', 'last_name', 'college', 'course', 'year_level', 'section', 'status')
        ->limit(50)
        ->get();

        return response()->json($students);
    }
}