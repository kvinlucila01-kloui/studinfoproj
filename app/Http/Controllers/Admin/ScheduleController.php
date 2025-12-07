<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Schedule;
use App\Models\ScheduleClass;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ScheduleController extends Controller
{
    public function index(Request $request)
    {
        $query = Schedule::with('classes');

        if ($request->has('college') && $request->college) {
            $query->where('college', $request->college);
        }

        if ($request->has('course') && $request->course) {
            $query->where('course', $request->course);
        }

        if ($request->has('year_level') && $request->year_level) {
            $query->where('year_level', $request->year_level);
        }

        if ($request->has('section') && $request->section) {
            $query->where('section', $request->section);
        }

        $schedules = $query->orderBy('college')
                          ->orderBy('course')
                          ->orderBy('year_level')
                          ->orderBy('section')
                          ->get();

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'data' => $schedules
            ]);
        }

        return view('admin.schedules.index', compact('schedules'));
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'college' => 'required|string|max:255',
                'course' => 'required|string|max:255',
                'year_level' => 'required|string|max:255',
                'section' => 'required|string|max:255'
            ]);

            // Check if schedule already exists
            $exists = Schedule::where([
                'college'    => $validated['college'],
                'course'     => $validated['course'],
                'year_level' => $validated['year_level'],
                'section'    => $validated['section'],
            ])->exists();

            if ($exists) {
                return response()->json([
                    'success' => false,
                    'message' => 'A schedule for this section already exists.'
                ], 422);
            }

            // Create the schedule
            $schedule = Schedule::create($validated);

            // Load relationships
            $schedule->load('classes');

            return response()->json([
                'success' => true,
                'message' => 'Schedule created successfully!',
                'data' => $schedule
            ], 201);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Schedule creation error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Error creating schedule. Please try again.'
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $schedule = Schedule::findOrFail($id);
            $schedule->delete();

            return response()->json([
                'success' => true,
                'message' => 'Schedule deleted successfully'
            ]);
        } catch (\Exception $e) {
            Log::error('Schedule deletion error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Error deleting schedule'
            ], 500);
        }
    }

    public function storeClass(Request $request, $scheduleId)
    {
        try {
            $validated = $request->validate([
                'subject' => 'required|string|max:255',
                'instructor' => 'required|string|max:255',
                'day' => 'required|string|in:Monday,Tuesday,Wednesday,Thursday,Friday,Saturday,Sunday',
                'room' => 'nullable|string|max:255',
                'start_time' => 'required|date_format:H:i',
                'end_time' => 'required|date_format:H:i|after:start_time'
            ]);

            $schedule = Schedule::findOrFail($scheduleId);

            // Check time conflict
            $conflict = $schedule->classes()
                ->where('day', $validated['day'])
                ->where(function ($query) use ($validated) {
                    $query->whereBetween('start_time', [$validated['start_time'], $validated['end_time']])
                          ->orWhereBetween('end_time', [$validated['start_time'], $validated['end_time']])
                          ->orWhere(function ($q) use ($validated) {
                              $q->where('start_time', '<=', $validated['start_time'])
                                ->where('end_time', '>=', $validated['end_time']);
                          });
                })
                ->exists();

            if ($conflict) {
                return response()->json([
                    'success' => false,
                    'message' => 'Time conflict detected with existing class on ' . $validated['day']
                ], 422);
            }

            $class = $schedule->classes()->create($validated);

            return response()->json([
                'success' => true,
                'message' => 'Class added successfully',
                'data' => $class
            ], 201);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Class creation error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Error adding class'
            ], 500);
        }
    }

    public function updateClass(Request $request, $scheduleId, $classId)
    {
        try {
            $validated = $request->validate([
                'subject' => 'required|string|max:255',
                'instructor' => 'required|string|max:255',
                'day' => 'required|string|in:Monday,Tuesday,Wednesday,Thursday,Friday,Saturday,Sunday',
                'room' => 'nullable|string|max:255',
                'start_time' => 'required|date_format:H:i',
                'end_time' => 'required|date_format:H:i|after:start_time'
            ]);

            $schedule = Schedule::findOrFail($scheduleId);
            $class = ScheduleClass::findOrFail($classId);

            // Time conflict check (exclude current class)
            $conflict = $schedule->classes()
                ->where('id', '!=', $classId)
                ->where('day', $validated['day'])
                ->where(function ($query) use ($validated) {
                    $query->whereBetween('start_time', [$validated['start_time'], $validated['end_time']])
                          ->orWhereBetween('end_time', [$validated['start_time'], $validated['end_time']])
                          ->orWhere(function ($q) use ($validated) {
                              $q->where('start_time', '<=', $validated['start_time'])
                                ->where('end_time', '>=', $validated['end_time']);
                          });
                })
                ->exists();

            if ($conflict) {
                return response()->json([
                    'success' => false,
                    'message' => 'Time conflict detected with existing class on ' . $validated['day']
                ], 422);
            }

            $class->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Class updated successfully',
                'data' => $class
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Class update error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Error updating class'
            ], 500);
        }
    }

    public function destroyClass($scheduleId, $classId)
    {
        try {
            $class = ScheduleClass::findOrFail($classId);
            $class->delete();

            return response()->json([
                'success' => true,
                'message' => 'Class deleted successfully'
            ]);
        } catch (\Exception $e) {
            Log::error('Class deletion error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Error deleting class'
            ], 500);
        }
    }

    /**
     * Returns subjects for a given course and year level
     * Request params: course, year_level
     */
    public function getSubjects(Request $request)
    {
        $course = $request->input('course');
        $yearLevel = $request->input('year_level');

        $subjects = $this->getSubjectsByCourseAndYear($course, $yearLevel);

        return response()->json([
            'success' => true,
            'subjects' => $subjects
        ]);
    }

    /**
     * Auto-generated subject map. Merges GEC, NSTP and PE with major subjects.
     */
    private function getSubjectsByCourseAndYear($course, $yearLevel)
    {
        // COMMON subjects applied to all courses (GEC + NSTP + PE distribution)
        $COMMON = [
            '1st Year' => [
                // CHED GEC + NSTP + PE (both sems for convenience)
                'Understanding the Self',
                'Readings in Philippine History',
                'Mathematics in the Modern World',
                'Purposive Communication',
                'NSTP 1',
                'PE 1',
                'NSTP 2',
                'PE 2'
            ],
            '2nd Year' => [
                'Art Appreciation',
                'Science, Technology, and Society',
                'Rizal\'s Life and Works',
                // PE continuation
                'PE 3',
                'PE 4'
            ],
            '3rd Year' => [
                'The Contemporary World',
                'Ethics'
            ],
            '4th Year' => [
                // often Rizal is earlier; keep capstone-friendly GEC
                'Rizal\'s Life and Works'
            ],
        ];

        // SUBJECT MAP: auto-generated major subjects per course & year (realistic examples)
        // NOTE: each entry merges the major-specific subjects with $COMMON[year]
        $subjectMap = [

            // -----------------------
            // ENGINEERING
            // -----------------------
            'BS Civil Engineering' => [
                '1st Year' => array_merge([
                    'Calculus 1', 'Engineering Physics', 'Engineering Chemistry',
                    'Engineering Drawing', 'Computer-Aided Drafting', 'Intro to Engineering'
                ], $COMMON['1st Year']),

                '2nd Year' => array_merge([
                    'Calculus 2', 'Calculus 3', 'Differential Equations',
                    'Engineering Economics', 'Strength of Materials', 'Fluid Mechanics'
                ], $COMMON['2nd Year']),

                '3rd Year' => array_merge([
                    'Structural Analysis 1', 'Soil Mechanics & Foundation Engineering',
                    'Hydraulics', 'Water Resources Engineering'
                ], $COMMON['3rd Year']),

                '4th Year' => array_merge([
                    'Reinforced Concrete Design', 'Steel Design', 'Transportation Engineering',
                    'Construction Management', 'Environmental Engineering', 'CE Laws & Ethics'
                ], $COMMON['4th Year']),
            ],

            'BS Mechanical Engineering' => [
                '1st Year' => array_merge([
                    'Calculus 1', 'Engineering Physics', 'Engineering Materials',
                    'Statics & Dynamics', 'Engineering Drawing'
                ], $COMMON['1st Year']),

                '2nd Year' => array_merge([
                    'Calculus 2', 'Thermodynamics 1', 'Fluid Mechanics',
                    'Mechanics of Materials', 'Heat Transfer'
                ], $COMMON['2nd Year']),

                '3rd Year' => array_merge([
                    'Machine Design 1', 'Manufacturing Processes', 'Dynamics of Machines',
                    'Refrigeration & Air Conditioning'
                ], $COMMON['3rd Year']),

                '4th Year' => array_merge([
                    'Power Plant Engineering', 'Mechatronics', 'Mechanical Systems',
                    'Instrumentation & Control', 'ME Laws & Ethics'
                ], $COMMON['4th Year']),
            ],

            'BS Electrical Engineering' => [
                '1st Year' => array_merge([
                    'Engineering Mathematics', 'DC/AC Circuits (Intro)',
                    'Basic Electronics', 'Circuit Analysis 1'
                ], $COMMON['1st Year']),

                '2nd Year' => array_merge([
                    'Circuit Analysis 2', 'Electromagnetics', 'Electrical Machines 1',
                    'Power Systems Fundamentals'
                ], $COMMON['2nd Year']),

                '3rd Year' => array_merge([
                    'Power System Analysis', 'Transmission & Distribution',
                    'Control Systems', 'Electrical Machines 2'
                ], $COMMON['3rd Year']),

                '4th Year' => array_merge([
                    'Power Plant Engineering', 'Renewable Energy Systems',
                    'EE Protection & Control', 'Industrial Automation', 'EE Codes & Standards'
                ], $COMMON['4th Year']),
            ],

            'BS Electronics Engineering' => [
                '1st Year' => array_merge([
                    'Basic Electronics', 'Digital Logic', 'Circuits 1'
                ], $COMMON['1st Year']),

                '2nd Year' => array_merge([
                    'Electronic Devices & Circuits', 'Signals & Systems', 'Communication Systems'
                ], $COMMON['2nd Year']),

                '3rd Year' => array_merge([
                    'Microprocessors & Microcontrollers', 'Digital Signal Processing',
                    'Feedback & Control Systems'
                ], $COMMON['3rd Year']),

                '4th Year' => array_merge([
                    'RF & Microwave Engineering', 'Embedded Systems', 'VLSI Basics', 'ECE Laws & Ethics'
                ], $COMMON['4th Year']),
            ],

            'BS Industrial Engineering' => [
                '1st Year' => array_merge([
                    'Engineering Economics', 'Intro to Industrial Engineering', 'Statistics'
                ], $COMMON['1st Year']),

                '2nd Year' => array_merge([
                    'Operations Research 1', 'Work Study & Ergonomics', 'Quality Management'
                ], $COMMON['2nd Year']),

                '3rd Year' => array_merge([
                    'Production and Operations Management', 'Facilities Planning',
                    'Supply Chain Management', 'Systems Engineering'
                ], $COMMON['3rd Year']),

                '4th Year' => array_merge([
                    'Project Management', 'Simulation Modeling', 'Industrial Systems Design'
                ], $COMMON['4th Year']),
            ],

            // -----------------------
            // CCS / COMPUTING
            // -----------------------
            'BS Information Technology' => [
                '1st Year' => array_merge([
                    'Introduction to Computing', 'Programming 1', 'Discrete Mathematics',
                    'Computer Organization'
                ], $COMMON['1st Year']),

                '2nd Year' => array_merge([
                    'Programming 2', 'Data Structures & Algorithms', 'Database Systems',
                    'Web Systems & Technologies'
                ], $COMMON['2nd Year']),

                '3rd Year' => array_merge([
                    'Operating Systems', 'IT Infrastructure', 'Systems Analysis & Design',
                    'Human-Computer Interaction'
                ], $COMMON['3rd Year']),

                '4th Year' => array_merge([
                    'Information Security', 'Capstone Project', 'Cloud Computing'
                ], $COMMON['4th Year']),
            ],

            'BS Computer Science' => [
                '1st Year' => array_merge([
                    'CS Mathematics', 'Programming 1', 'Discrete Structures'
                ], $COMMON['1st Year']),

                '2nd Year' => array_merge([
                    'Programming 2', 'Data Structures', 'Theory of Computing', 'Algorithms'
                ], $COMMON['2nd Year']),

                '3rd Year' => array_merge([
                    'Operating Systems', 'Database Systems', 'Computer Architecture'
                ], $COMMON['3rd Year']),

                '4th Year' => array_merge([
                    'Machine Learning', 'Compiler Design', 'AI'
                ], $COMMON['4th Year']),
            ],

            'BS Information Systems' => [
                '1st Year' => array_merge([
                    'IS Fundamentals', 'Business Process Management', 'Intro to Databases'
                ], $COMMON['1st Year']),

                '2nd Year' => array_merge([
                    'Systems Analysis & Design', 'Enterprise Architecture', 'Web Applications'
                ], $COMMON['2nd Year']),

                '3rd Year' => array_merge([
                    'IT Project Management', 'E-Business Systems', 'Data Management for IS'
                ], $COMMON['3rd Year']),

                '4th Year' => array_merge([
                    'IS Strategy & Governance', 'Capstone for IS'
                ], $COMMON['4th Year']),
            ],

            'BS Data Science' => [
                '1st Year' => array_merge([
                    'Probability & Statistics', 'Linear Algebra', 'Intro to Programming'
                ], $COMMON['1st Year']),

                '2nd Year' => array_merge([
                    'Data Structures', 'Data Visualization', 'Python for Data Science'
                ], $COMMON['2nd Year']),

                '3rd Year' => array_merge([
                    'Machine Learning', 'Data Mining', 'Big Data Technologies'
                ], $COMMON['3rd Year']),

                '4th Year' => array_merge([
                    'AI & Ethics', 'Capstone Analytics Project'
                ], $COMMON['4th Year']),
            ],

            'BS Cybersecurity' => [
                '1st Year' => array_merge([
                    'Fundamentals of Cybersecurity', 'Networking Fundamentals', 'Intro to Programming'
                ], $COMMON['1st Year']),

                '2nd Year' => array_merge([
                    'Ethical Hacking', 'Cryptography', 'Network Security'
                ], $COMMON['2nd Year']),

                '3rd Year' => array_merge([
                    'Digital Forensics', 'Incident Response', 'Secure Systems Design'
                ], $COMMON['3rd Year']),

                '4th Year' => array_merge([
                    'Cybersecurity Governance', 'Secure Software Development'
                ], $COMMON['4th Year']),
            ],

            // -----------------------
            // CBA / BUSINESS
            // -----------------------
            'BS Accountancy' => [
                '1st Year' => array_merge([
                    'Financial Accounting 1', 'Business Mathematics', 'Intro to Accounting'
                ], $COMMON['1st Year']),

                '2nd Year' => array_merge([
                    'Financial Accounting 2', 'Cost Accounting', 'Business Law'
                ], $COMMON['2nd Year']),

                '3rd Year' => array_merge([
                    'Auditing Theory & Practice', 'Taxation', 'Management Advisory Services'
                ], $COMMON['3rd Year']),

                '4th Year' => array_merge([
                    'Accounting Information Systems', 'Accounting Research', 'Professional Practice'
                ], $COMMON['4th Year']),
            ],

            'BSBA' => [
                '1st Year' => array_merge([
                    'Business Statistics', 'Principles of Management', 'Microeconomics'
                ], $COMMON['1st Year']),

                '2nd Year' => array_merge([
                    'Financial Management', 'Marketing Principles', 'Managerial Accounting'
                ], $COMMON['2nd Year']),

                '3rd Year' => array_merge([
                    'Human Resource Management', 'Operations Management', 'Business Ethics'
                ], $COMMON['3rd Year']),

                '4th Year' => array_merge([
                    'Strategic Management', 'Entrepreneurship', 'Capstone Business Project'
                ], $COMMON['4th Year']),
            ],

            'BS Marketing Management' => [
                '1st Year' => array_merge([
                    'Marketing Fundamentals', 'Business Communication'
                ], $COMMON['1st Year']),

                '2nd Year' => array_merge([
                    'Consumer Behavior', 'Marketing Research'
                ], $COMMON['2nd Year']),

                '3rd Year' => array_merge([
                    'Digital Marketing', 'Sales & Advertising'
                ], $COMMON['3rd Year']),

                '4th Year' => array_merge([
                    'Product & Brand Management', 'Marketing Strategy'
                ], $COMMON['4th Year']),
            ],

            'BS Financial Management' => [
                '1st Year' => array_merge([
                    'Financial Markets & Institutions', 'Business Math'
                ], $COMMON['1st Year']),

                '2nd Year' => array_merge([
                    'Corporate Finance', 'Investment & Portfolio Management'
                ], $COMMON['2nd Year']),

                '3rd Year' => array_merge([
                    'Banking Operations', 'Risk Management'
                ], $COMMON['3rd Year']),

                '4th Year' => array_merge([
                    'Financial Modeling', 'Capstone Finance'
                ], $COMMON['4th Year']),
            ],

            'BS Human Resource Management' => [
                '1st Year' => array_merge([
                    'Organizational Behavior', 'Business Communication'
                ], $COMMON['1st Year']),

                '2nd Year' => array_merge([
                    'Recruitment & Staffing', 'Training & Development'
                ], $COMMON['2nd Year']),

                '3rd Year' => array_merge([
                    'Labor Relations', 'Performance Management'
                ], $COMMON['3rd Year']),

                '4th Year' => array_merge([
                    'Compensation Management', 'Strategic HR'
                ], $COMMON['4th Year']),
            ],

            'BS Operations Management' => [
                '1st Year' => array_merge([
                    'Production & Operations Management', 'Intro to Logistics'
                ], $COMMON['1st Year']),

                '2nd Year' => array_merge([
                    'Quality Management', 'Supply Chain Management'
                ], $COMMON['2nd Year']),

                '3rd Year' => array_merge([
                    'Logistics & Distribution', 'Inventory Management'
                ], $COMMON['3rd Year']),

                '4th Year' => array_merge([
                    'Systems Implementation', 'Operations Strategy'
                ], $COMMON['4th Year']),
            ],

            'BS Entrepreneurship' => [
                '1st Year' => array_merge([
                    'Innovation & Creativity', 'Intro to Entrepreneurship'
                ], $COMMON['1st Year']),

                '2nd Year' => array_merge([
                    'Small Business Management', 'Market Feasibility'
                ], $COMMON['2nd Year']),

                '3rd Year' => array_merge([
                    'Business Plan Development', 'Entrepreneurial Finance'
                ], $COMMON['3rd Year']),

                '4th Year' => array_merge([
                    'Startup Creation', 'Entrepreneurship Capstone'
                ], $COMMON['4th Year']),
            ],

            // -----------------------
            // CAS / ARTS & SCIENCES
            // -----------------------
            'BPA Communication' => [
                '1st Year' => array_merge([
                    'Introduction to Communication', 'Media Writing'
                ], $COMMON['1st Year']),

                '2nd Year' => array_merge([
                    'Broadcasting', 'Public Relations'
                ], $COMMON['2nd Year']),

                '3rd Year' => array_merge([
                    'Digital Media Production', 'Media Ethics'
                ], $COMMON['3rd Year']),

                '4th Year' => array_merge([
                    'Communication Research', 'Capstone Communication'
                ], $COMMON['4th Year']),
            ],

            'BS Psychology' => [
                '1st Year' => array_merge([
                    'Theories of Personality', 'Intro to Psychology'
                ], $COMMON['1st Year']),

                '2nd Year' => array_merge([
                    'Abnormal Psychology', 'Psychological Testing'
                ], $COMMON['2nd Year']),

                '3rd Year' => array_merge([
                    'Cognitive Psychology', 'Industrial/Organizational Psychology'
                ], $COMMON['3rd Year']),

                '4th Year' => array_merge([
                    'Clinical Psychology', 'Psychological Statistics'
                ], $COMMON['4th Year']),
            ],

            'BA Political Science' => [
                '1st Year' => array_merge([
                    'Philippine Politics & Governance', 'Political Theory'
                ], $COMMON['1st Year']),

                '2nd Year' => array_merge([
                    'Comparative Politics', 'International Relations'
                ], $COMMON['2nd Year']),

                '3rd Year' => array_merge([
                    'Public Administration', 'Policy Analysis'
                ], $COMMON['3rd Year']),

                '4th Year' => array_merge([
                    'Political Analysis', 'Capstone PoliSci'
                ], $COMMON['4th Year']),
            ],

            'BA Sociology' => [
                '1st Year' => array_merge([
                    'Classical Sociological Theory', 'Intro to Sociology'
                ], $COMMON['1st Year']),

                '2nd Year' => array_merge([
                    'Modern Sociology', 'Social Inequality'
                ], $COMMON['2nd Year']),

                '3rd Year' => array_merge([
                    'Sociology of the Family', 'Urban Sociology'
                ], $COMMON['3rd Year']),

                '4th Year' => array_merge([
                    'Sociological Research'
                ], $COMMON['4th Year']),
            ],

            // -----------------------
            // EDUCATION
            // -----------------------
            'BSE English' => [
                '1st Year' => array_merge([
                    'English Grammar & Linguistics', 'Intro to Literature'
                ], $COMMON['1st Year']),

                '2nd Year' => array_merge([
                    'Literature Studies', 'Language Acquisition'
                ], $COMMON['2nd Year']),

                '3rd Year' => array_merge([
                    'Teaching English', 'Speech & Oral Communication'
                ], $COMMON['3rd Year']),

                '4th Year' => array_merge([
                    'Campus Journalism', 'Teaching Practicum'
                ], $COMMON['4th Year']),
            ],

            'BSE Math' => [
                '1st Year' => array_merge([
                    'College Algebra', 'Trigonometry', 'Pre-Calculus'
                ], $COMMON['1st Year']),

                '2nd Year' => array_merge([
                    'Calculus', 'Abstract Algebra', 'Linear Algebra'
                ], $COMMON['2nd Year']),

                '3rd Year' => array_merge([
                    'Teaching Mathematics in Secondary School', 'Statistics for Teachers'
                ], $COMMON['3rd Year']),

                '4th Year' => array_merge([
                    'Math Teaching Practicum'
                ], $COMMON['4th Year']),
            ],

            'BSE Science' => [
                '1st Year' => array_merge([
                    'Biology', 'Chemistry'
                ], $COMMON['1st Year']),

                '2nd Year' => array_merge([
                    'Physics', 'Earth Science'
                ], $COMMON['2nd Year']),

                '3rd Year' => array_merge([
                    'Science Teaching Methods', 'Laboratory Methods'
                ], $COMMON['3rd Year']),

                '4th Year' => array_merge([
                    'Science Teaching Practicum'
                ], $COMMON['4th Year']),
            ],

            'BEED' => [
                '1st Year' => array_merge([
                    'Child Development', 'Foundations of Education'
                ], $COMMON['1st Year']),

                '2nd Year' => array_merge([
                    'Curriculum Development', 'Assessment of Learning'
                ], $COMMON['2nd Year']),

                '3rd Year' => array_merge([
                    'Classroom Management', 'Educational Psychology'
                ], $COMMON['3rd Year']),

                '4th Year' => array_merge([
                    'Teaching Practicum', 'Classroom Supervision'
                ], $COMMON['4th Year']),
            ],

            // -----------------------
            // AGRICULTURE & FOOD
            // -----------------------
            'BS Agriculture' => [
                '1st Year' => array_merge([
                    'Crop Science', 'Soil Science', 'Basic Agronomy'
                ], $COMMON['1st Year']),

                '2nd Year' => array_merge([
                    'Animal Science', 'Plant Breeding'
                ], $COMMON['2nd Year']),

                '3rd Year' => array_merge([
                    'Irrigation & Water Management', 'Farm Management'
                ], $COMMON['3rd Year']),

                '4th Year' => array_merge([
                    'Agricultural Extension', 'Agribusiness Management'
                ], $COMMON['4th Year']),
            ],

            'BS Agricultural Engineering' => [
                '1st Year' => array_merge([
                    'Intro to Agricultural Engineering', 'Farm Machinery'
                ], $COMMON['1st Year']),

                '2nd Year' => array_merge([
                    'Soil & Water Engineering', 'Agricultural Structures'
                ], $COMMON['2nd Year']),

                '3rd Year' => array_merge([
                    'Post-Harvest Technology', 'Irrigation Systems'
                ], $COMMON['3rd Year']),

                '4th Year' => array_merge([
                    'Mechanization', 'Agricultural Systems Design'
                ], $COMMON['4th Year']),
            ],

            'BS Agribusiness Management' => [
                '1st Year' => array_merge([
                    'Agribusiness Marketing', 'Farm Management'
                ], $COMMON['1st Year']),

                '2nd Year' => array_merge([
                    'Agricultural Economics', 'Supply Chain in Agribusiness'
                ], $COMMON['2nd Year']),

                '3rd Year' => array_merge([
                    'Agribusiness Finance', 'Food Supply Chain'
                ], $COMMON['3rd Year']),

                '4th Year' => array_merge([
                    'Agribusiness Capstone'
                ], $COMMON['4th Year']),
            ],

            'BS Food Technology' => [
                '1st Year' => array_merge([
                    'Food Chemistry', 'Food Microbiology'
                ], $COMMON['1st Year']),

                '2nd Year' => array_merge([
                    'Food Processing', 'Food Engineering'
                ], $COMMON['2nd Year']),

                '3rd Year' => array_merge([
                    'Food Quality & Safety', 'Food Analysis'
                ], $COMMON['3rd Year']),

                '4th Year' => array_merge([
                    'Product Development', 'Food Industry Internship'
                ], $COMMON['4th Year']),
            ],

            // -----------------------
            // HEALTH / NURSING / HOSPITALITY / CRIMINOLOGY (examples)
            // -----------------------
            'BS Nursing' => [
                '1st Year' => array_merge([
                    'Anatomy & Physiology 1', 'Fundamentals of Nursing'
                ], $COMMON['1st Year']),

                '2nd Year' => array_merge([
                    'Microbiology', 'Pharmacology Basics'
                ], $COMMON['2nd Year']),

                '3rd Year' => array_merge([
                    'Medical-Surgical Nursing', 'Maternal & Child Health'
                ], $COMMON['3rd Year']),

                '4th Year' => array_merge([
                    'Community Health Nursing', 'Nursing Practicum'
                ], $COMMON['4th Year']),
            ],

            'BS Hospitality Management' => [
                '1st Year' => array_merge([
                    'Introduction to Hospitality', 'Food & Beverage Service'
                ], $COMMON['1st Year']),

                '2nd Year' => array_merge([
                    'Front Office Operations', 'Housekeeping Management'
                ], $COMMON['2nd Year']),

                '3rd Year' => array_merge([
                    'Hospitality Marketing', 'Event Management'
                ], $COMMON['3rd Year']),

                '4th Year' => array_merge([
                    'Hospitality Internship', 'Hospitality Capstone'
                ], $COMMON['4th Year']),
            ],

            'BS Criminology' => [
                '1st Year' => array_merge([
                    'Introduction to Criminology', 'Criminal Law 1'
                ], $COMMON['1st Year']),

                '2nd Year' => array_merge([
                    'Investigation Procedures', 'Police Administration'
                ], $COMMON['2nd Year']),

                '3rd Year' => array_merge([
                    'Forensic Science', 'Criminalistics'
                ], $COMMON['3rd Year']),

                '4th Year' => array_merge([
                    'Criminal Justice Practicum', 'Capstone Criminology'
                ], $COMMON['4th Year']),
            ],
        ];

        // Return the subjects for the requested course/year, or fallback to COMMON year subjects
        if (!empty($course) && isset($subjectMap[$course]) && isset($subjectMap[$course][$yearLevel])) {
            return $subjectMap[$course][$yearLevel];
        }

        // If course not found but yearLevel exists in COMMON, return COMMON
        if (isset($COMMON[$yearLevel])) {
            return $COMMON[$yearLevel];
        }

        // final fallback: empty array
        return [];
    }
}
