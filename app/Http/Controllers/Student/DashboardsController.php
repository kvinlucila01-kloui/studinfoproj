<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;

class DashboardsController extends Controller
{
    public function index()
    {
        try {
            if (!Auth::check()) {
                return redirect()->route('login');
            }
            
            $user = Auth::user();
            $student = DB::table('students')->where('user_id', $user->id)->first();
            
            if (!$student) {
                return view('nav.home', [
                    'error' => 'No student record found',
                    'student' => null,
                    'dashboardData' => $this->getEmptyDashboardData(),
                    'weatherData' => null,
                    'debugInfo' => ['error' => 'No student record found']
                ]);
            }

            Log::info('=== DASHBOARD LOADING ===', [
                'student_id' => $student->id,
                'section' => $student->section,
                'course' => $student->course,
                'year_level' => $student->year_level
            ]);

            $dashboardData = $this->getDashboardData($student);
            $weatherData = $this->getWeatherData();
            $debugInfo = $this->createDebugInfo($student, $dashboardData);
            
            return view('nav.home', [
                'student' => $student,
                'dashboardData' => $dashboardData,
                'weatherData' => $weatherData,
                'debugInfo' => $debugInfo
            ]);
            
        } catch (\Exception $e) {
            Log::error('Dashboard Error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            
            return view('nav.home', [
                'error' => 'Error: ' . $e->getMessage(),
                'student' => null,
                'dashboardData' => $this->getEmptyDashboardData(),
                'weatherData' => null,
                'debugInfo' => ['error' => $e->getMessage()]
            ]);
        }
    }


    private function getWeatherData()
    {
        try {
           
            $apiKey = env('OPENWEATHER_API_KEY');
            
            if (!$apiKey) {
                Log::warning('OpenWeatherMap API key not set');
                return null;
            }

           
            $city = env('WEATHER_CITY', 'Batangas');
            $country = env('WEATHER_COUNTRY', 'PH');
            
            
            $response = Http::timeout(5)->get('https://api.openweathermap.org/data/2.5/weather', [
                'q' => "{$city},{$country}",
                'appid' => $apiKey,
                'units' => 'metric' 
            ]);

            if (!$response->successful()) {
                Log::error('Weather API request failed', [
                    'status' => $response->status(),
                    'body' => $response->body()
                ]);
                return null;
            }

            $data = $response->json();
            
            return [
                'temperature' => round($data['main']['temp']),
                'feels_like' => round($data['main']['feels_like']),
                'temp_min' => round($data['main']['temp_min']),
                'temp_max' => round($data['main']['temp_max']),
                'humidity' => $data['main']['humidity'],
                'description' => ucfirst($data['weather'][0]['description']),
                'icon' => $data['weather'][0]['icon'],
                'wind_speed' => round($data['wind']['speed'] * 3.6, 1), // Convert m/s to km/h
                'city' => $data['name'],
                'country' => $data['sys']['country'],
                'sunrise' => Carbon::createFromTimestamp($data['sys']['sunrise'])->format('g:i A'),
                'sunset' => Carbon::createFromTimestamp($data['sys']['sunset'])->format('g:i A'),
            ];

        } catch (\Exception $e) {
            Log::error('Weather API error: ' . $e->getMessage());
            return null;
        }
    }

      /**
     * API endpoint to get current weather 
     */
    public function getWeather(Request $request)
    {
        try {
            $weatherData = $this->getWeatherData();
            
            if (!$weatherData) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unable to fetch weather data'
                ], 500);
            }

            return response()->json([
                'success' => true,
                'data' => $weatherData
            ]);

        } catch (\Exception $e) {
            Log::error('getWeather error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error fetching weather'
            ], 500);
        }
    }

    private function getDashboardData($student)
    {
        $data = [
            'schedule' => null,
            'section' => null,
            'course' => null,
            'stats' => [
                'total_subjects' => 0,
                'classes_today' => 0,
                'classes_this_week' => 0,
                'total_hours_week' => 0
            ],
            'schedule_by_day' => [],
            'upcoming_classes' => [],
            'recent_classes' => [],
            'debug_search_attempts' => []
        ];

        try {
            if (!$student->section || !$student->course || !$student->year_level) {
                Log::warning('Student missing required fields');
                $data['debug_search_attempts'][] = 'ERROR: Student missing section, course, or year_level';
                return $data;
            }

            $data['section'] = (object)[
                'name' => $student->section,
                'year_level' => $student->year_level
            ];
            
            $data['course'] = (object)[
                'name' => $student->course
            ];

            $schedule = $this->findSchedule($student, $data['debug_search_attempts']);
            
            if (!$schedule) {
                Log::error('❌ NO SCHEDULE FOUND');
                return $data;
            }

            Log::info('✅ SCHEDULE FOUND!', [
                'schedule_id' => $schedule->id,
                'section' => $schedule->section,
                'course' => $schedule->course
            ]);
            
            $data['schedule'] = $schedule;

            $allClasses = DB::table('schedule_classes')
                ->where('schedule_id', $schedule->id)
                ->orderBy(DB::raw("FIELD(day, 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday')"))
                ->orderBy('start_time')
                ->get();

            Log::info('Classes loaded', ['count' => $allClasses->count()]);

            if ($allClasses->isEmpty()) {
                Log::warning('No classes in schedule');
                return $data;
            }

            $data['stats']['total_subjects'] = $allClasses->unique('subject')->count();
            
            $today = Carbon::now()->format('l');
            $todayClasses = $allClasses->where('day', $today);
            $data['stats']['classes_today'] = $todayClasses->count();

            $weekDays = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
            $data['stats']['classes_this_week'] = $allClasses->whereIn('day', $weekDays)->count();

            $totalMinutes = 0;
            foreach ($allClasses as $class) {
                $start = Carbon::parse($class->start_time);
                $end = Carbon::parse($class->end_time);
                $totalMinutes += $start->diffInMinutes($end);
            }
            $data['stats']['total_hours_week'] = round($totalMinutes / 60, 1);

            foreach ($weekDays as $day) {
                $data['schedule_by_day'][$day] = $allClasses->where('day', $day)->values()->all();
            }

            $data['upcoming_classes'] = $this->getUpcomingClasses($allClasses);
            $data['recent_classes'] = $this->getRecentClasses($todayClasses);

        } catch (\Exception $e) {
            Log::error('getDashboardData error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            $data['debug_search_attempts'][] = 'EXCEPTION: ' . $e->getMessage();
        }

        return $data;
    }

    private function findSchedule($student, &$searchAttempts)
    {
        $schedule = null;

        Log::info('🔍 Searching for schedule', [
            'section' => "'{$student->section}' (len: " . strlen($student->section) . ")",
            'course' => "'{$student->course}' (len: " . strlen($student->course) . ")",
            'year_level' => "'{$student->year_level}' (len: " . strlen($student->year_level) . ")"
        ]);

        $searchAttempts[] = 'Method 1: Exact match';
        $schedule = DB::table('schedules')
            ->where('section', $student->section)
            ->where('course', $student->course)
            ->where('year_level', $student->year_level)
            ->first();
        
        if ($schedule) {
            $searchAttempts[] = '✅ Method 1 SUCCESS - Exact match';
            Log::info('Found via Method 1');
            return $schedule;
        }

        $searchAttempts[] = 'Method 2: Trimmed strings';
        $schedule = DB::table('schedules')
            ->whereRaw('TRIM(section) = ?', [trim($student->section)])
            ->whereRaw('TRIM(course) = ?', [trim($student->course)])
            ->whereRaw('TRIM(year_level) = ?', [trim($student->year_level)])
            ->first();
        
        if ($schedule) {
            $searchAttempts[] = '✅ Method 2 SUCCESS - Trimmed match';
            Log::info('Found via Method 2');
            return $schedule;
        }

        $searchAttempts[] = 'Method 3: Case-insensitive';
        $schedule = DB::table('schedules')
            ->whereRaw('LOWER(TRIM(section)) = ?', [strtolower(trim($student->section))])
            ->whereRaw('LOWER(TRIM(course)) = ?', [strtolower(trim($student->course))])
            ->whereRaw('LOWER(TRIM(year_level)) = ?', [strtolower(trim($student->year_level))])
            ->first();
        
        if ($schedule) {
            $searchAttempts[] = '✅ Method 3 SUCCESS - Case-insensitive';
            Log::info('Found via Method 3');
            return $schedule;
        }

        $searchAttempts[] = 'Method 4: Section + Year only';
        $schedule = DB::table('schedules')
            ->whereRaw('LOWER(TRIM(section)) = ?', [strtolower(trim($student->section))])
            ->whereRaw('LOWER(TRIM(year_level)) = ?', [strtolower(trim($student->year_level))])
            ->first();
        
        if ($schedule) {
            $searchAttempts[] = '⚠️ Method 4 PARTIAL - Section+Year (course may differ)';
            Log::info('Found via Method 4 (partial)');
            return $schedule;
        }

        if (isset($student->schedule_id) && !empty($student->schedule_id)) {
            $searchAttempts[] = 'Method 5: Direct schedule_id';
            $schedule = DB::table('schedules')->where('id', $student->schedule_id)->first();
            
            if ($schedule) {
                $searchAttempts[] = '✅ Method 5 SUCCESS - Direct ID';
                Log::info('Found via Method 5');
                return $schedule;
            }
        }

        $searchAttempts[] = 'Method 6: LIKE search (flexible)';
        $schedule = DB::table('schedules')
            ->where('section', 'LIKE', '%' . trim($student->section) . '%')
            ->where('year_level', 'LIKE', '%' . trim($student->year_level) . '%')
            ->first();
        
        if ($schedule) {
            $searchAttempts[] = '✅ Method 6 SUCCESS - LIKE search';
            Log::info('Found via Method 6');
            return $schedule;
        }

        $searchAttempts[] = '❌ ALL METHODS FAILED';
        
        $allSchedules = DB::table('schedules')->get();
        Log::error('Available schedules in DB:', [
            'schedules' => $allSchedules->map(function($s) {
                return [
                    'id' => $s->id,
                    'section' => "'{$s->section}'",
                    'course' => "'{$s->course}'",
                    'year_level' => "'{$s->year_level}'"
                ];
            })->toArray()
        ]);
        
        return null;
    }

    private function createDebugInfo($student, $dashboardData)
    {
        $allSchedules = DB::table('schedules')->get();
        
        return [
            'student_data' => [
                'id' => $student->id,
                'section' => "'{$student->section}' (length: " . strlen($student->section) . ")",
                'course' => "'{$student->course}' (length: " . strlen($student->course) . ")",
                'year_level' => "'{$student->year_level}' (length: " . strlen($student->year_level) . ")",
                'college' => isset($student->college) ? "'{$student->college}'" : 'NULL',
                'schedule_id' => $student->schedule_id ?? 'NULL'
            ],
            'all_schedules' => $allSchedules->map(function($s) {
                return [
                    'id' => $s->id,
                    'college' => "'{$s->college}'",
                    'course' => "'{$s->course}' (len: " . strlen($s->course) . ")",
                    'year_level' => "'{$s->year_level}' (len: " . strlen($s->year_level) . ")",
                    'section' => "'{$s->section}' (len: " . strlen($s->section) . ")"
                ];
            })->toArray(),
            'schedule_found' => $dashboardData['schedule'] ? 
                'YES - Schedule ID: ' . $dashboardData['schedule']->id : 
                'NO - No matching schedule',
            'classes_count' => $dashboardData['schedule'] ? 
                DB::table('schedule_classes')->where('schedule_id', $dashboardData['schedule']->id)->count() : 0,
            'search_attempts' => $dashboardData['debug_search_attempts'] ?? []
        ];
    }

    private function getUpcomingClasses($allClasses)
    {
        $now = Carbon::now();
        $currentDay = $now->format('l');
        $currentTime = $now->format('H:i:s');
        
        $upcoming = [];
        $weekDays = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
        $currentDayIndex = array_search($currentDay, $weekDays);

        // Today's remaining classes
        foreach ($allClasses as $class) {
            if ($class->day === $currentDay && $class->start_time > $currentTime) {
                $upcoming[] = ['class' => $class, 'day_offset' => 0];
            }
        }

        // Next days
        for ($i = 1; $i <= 7 && count($upcoming) < 5; $i++) {
            $nextDayIndex = ($currentDayIndex + $i) % 7;
            $nextDay = $weekDays[$nextDayIndex];
            
            foreach ($allClasses->where('day', $nextDay) as $class) {
                $upcoming[] = ['class' => $class, 'day_offset' => $i];
                if (count($upcoming) >= 5) break 2;
            }
        }

        return array_slice($upcoming, 0, 5);
    }

  private function getRecentClasses($todayClasses)
{
    $now = Carbon::now('Asia/Manila'); // Explicitly set timezone
    
    $recent = [];

    Log::info('🕐 Current Time Check', [
        'current_time' => $now->format('H:i:s'),
        'full_datetime' => $now->format('Y-m-d H:i:s'),
        'timezone' => $now->timezone->getName()
    ]);

    foreach ($todayClasses as $class) {
        // Create full datetime objects for today with the class times
        $today = $now->format('Y-m-d');
        
        $startDateTime = Carbon::parse($today . ' ' . $class->start_time, 'Asia/Manila');
        $endDateTime = Carbon::parse($today . ' ' . $class->end_time, 'Asia/Manila');
        
        // Determine status using Carbon comparison methods
        if ($now->lt($startDateTime)) {
            $status = 'upcoming';
        } elseif ($now->between($startDateTime, $endDateTime)) {
            $status = 'ongoing';
        } else {
            $status = 'completed';
        }

        Log::info('⏰ Class Status Check', [
            'subject' => $class->subject,
            'start_time' => $class->start_time,
            'end_time' => $class->end_time,
            'start_datetime' => $startDateTime->format('Y-m-d H:i:s'),
            'end_datetime' => $endDateTime->format('Y-m-d H:i:s'),
            'current_datetime' => $now->format('Y-m-d H:i:s'),
            'status' => $status,
            'checks' => [
                'is_before_start' => $now->lt($startDateTime),
                'is_between' => $now->between($startDateTime, $endDateTime),
                'is_after_end' => $now->gt($endDateTime)
            ]
        ]);

        $recent[] = [
            'class' => $class,
            'status' => $status,
            'start_time' => $startDateTime,
            'end_time' => $endDateTime
        ];
    }

    return $recent;
}
    private function getEmptyDashboardData()
    {
        return [
            'schedule' => null,
            'section' => null,
            'course' => null,
            'stats' => [
                'total_subjects' => 0,
                'classes_today' => 0,
                'classes_this_week' => 0,
                'total_hours_week' => 0
            ],
            'schedule_by_day' => [],
            'upcoming_classes' => [],
            'recent_classes' => [],
            'debug_search_attempts' => []
        ];
    }

    public function getTodaySchedule(Request $request)
    {
        try {
            if (!Auth::check()) {
                return response()->json(['success' => false, 'message' => 'Not authenticated'], 401);
            }
            
            $user = Auth::user();
            $student = DB::table('students')->where('user_id', $user->id)->first();
            
            if (!$student) {
                return response()->json(['success' => false, 'message' => 'Student not found'], 404);
            }
            
            $searchAttempts = [];
            $schedule = $this->findSchedule($student, $searchAttempts);
            
            if (!$schedule) {
                return response()->json(['success' => false, 'message' => 'No schedule found'], 404);
            }
            
            $today = Carbon::now()->format('l');
            $classes = DB::table('schedule_classes')
                ->where('schedule_id', $schedule->id)
                ->where('day', $today)
                ->orderBy('start_time')
                ->get();
            
            $currentTime = Carbon::now()->format('H:i:s');
            
            $schedules = $classes->map(function($class) use ($currentTime) {
                // Determine status
                if ($currentTime < $class->start_time) {
                    $status = 'upcoming';
                } elseif ($currentTime >= $class->start_time && $currentTime <= $class->end_time) {
                    $status = 'ongoing';
                } else {
                    $status = 'completed';
                }
                
                return [
                    'id' => $class->id,
                    'start_time' => Carbon::parse($class->start_time)->format('g:i A'),
                    'end_time' => Carbon::parse($class->end_time)->format('g:i A'),
                    'subject_name' => $class->subject,
                    'teacher_name' => $class->instructor,
                    'room_name' => $class->room,
                    'day' => $class->day,
                    'status' => $status
                ];
            })->values()->toArray();
            
            return response()->json([
                'success' => true,
                'message' => count($schedules) > 0 ? 'Schedule loaded' : 'No classes today',
                'schedules' => $schedules,
                'day' => $today,
                'current_time' => $currentTime
            ]);
            
        } catch (\Exception $e) {
            Log::error('getTodaySchedule error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Error'], 500);
        }
    }

    public function getWeekSchedule(Request $request)
    {
        try {
            if (!Auth::check()) {
                return response()->json(['success' => false, 'message' => 'Not authenticated'], 401);
            }
            
            $user = Auth::user();
            $student = DB::table('students')->where('user_id', $user->id)->first();
            
            if (!$student) {
                return response()->json(['success' => false, 'message' => 'Student not found'], 404);
            }
            
            $searchAttempts = [];
            $schedule = $this->findSchedule($student, $searchAttempts);
            
            if (!$schedule) {
                return response()->json(['success' => false, 'message' => 'No schedule found'], 404);
            }
            
            $classes = DB::table('schedule_classes')
                ->where('schedule_id', $schedule->id)
                ->orderBy(DB::raw("FIELD(day, 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday')"))
                ->orderBy('start_time')
                ->get();
            
            $weekDays = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
            $scheduleByDay = [];
            
            foreach ($weekDays as $day) {
                $dayClasses = $classes->where('day', $day)->map(function($class) {
                    return [
                        'id' => $class->id,
                        'start_time' => Carbon::parse($class->start_time)->format('g:i A'),
                        'end_time' => Carbon::parse($class->end_time)->format('g:i A'),
                        'subject' => $class->subject,
                        'instructor' => $class->instructor,
                        'room' => $class->room
                    ];
                })->values()->toArray();
                
                $scheduleByDay[$day] = $dayClasses;
            }
            
            return response()->json(['success' => true, 'schedule' => $scheduleByDay]);
            
        } catch (\Exception $e) {
            Log::error('getWeekSchedule error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Error'], 500);
        }
    }
}