@extends('layout')

@section('title', 'Student Dashboard')

@vite('resources/css/student-nav/home.css')

@section('content')
<div class="dashboard-wrapper">
    {{-- Error Alert --}}
    @if(isset($error))
    <div class="alert-error">
        <i class="bi bi-exclamation-triangle-fill"></i>
        <div class="alert-error-content">
            <h4>Error Loading Dashboard</h4>
            <p>{{ $error }}</p>
        </div>
    </div>
    @endif

    {{-- Header Section --}}
    <div class="dashboard-header">
        <div class="header-content">
            <div class="header-greeting">
                <div class="greeting-text">
                    <h1>Welcome back, {{ Auth::user()->student->first_name ?? 'Student' }}! 👋</h1>
                    <p>Here's what's happening with your classes today</p>
                </div>
                <div class="header-actions">
                    <button class="btn-icon" onclick="location.reload()" title="Refresh">
                        <i class="bi bi-arrow-clockwise"></i>
                    </button>
                    <button class="btn-icon" onclick="window.print()" title="Print">
                        <i class="bi bi-printer"></i>
                    </button>
                </div>
            </div>

            @if($student && isset($dashboardData))
            <div class="student-meta">
                <div class="meta-item">
                    <div class="meta-icon">
                        <i class="bi bi-person-badge"></i>
                    </div>
                    <div class="meta-text">
                        <h4>Student ID</h4>
                        <p>{{ $student->student_number ?? 'N/A' }}</p>
                    </div>
                </div>

                @if($dashboardData['section'])
                <div class="meta-item">
                    <div class="meta-icon">
                        <i class="bi bi-collection"></i>
                    </div>
                    <div class="meta-text">
                        <h4>Section</h4>
                        <p>{{ $dashboardData['section']->name }}</p>
                    </div>
                </div>
                @endif

                @if($dashboardData['course'])
                <div class="meta-item">
                    <div class="meta-icon">
                        <i class="bi bi-book"></i>
                    </div>
                    <div class="meta-text">
                        <h4>Program</h4>
                        <p>{{ $dashboardData['course']->name }}</p>
                    </div>
                </div>
                @endif

                @if($dashboardData['section'])
                <div class="meta-item">
                    <div class="meta-icon">
                        <i class="bi bi-diagram-3"></i>
                    </div>
                    <div class="meta-text">
                        <h4>Year Level</h4>
                        <p>{{ $dashboardData['section']->year_level }}</p>
                    </div>
                </div>
                @endif
            </div>
            @endif
        </div>
    </div>

    {{-- Compact Weather Widget --}}
    @if(isset($weatherData) && $weatherData)
    <div class="weather-compact card">
        <div class="weather-compact-content">
            <div class="weather-compact-left">
                <img src="https://openweathermap.org/img/wn/{{ $weatherData['icon'] }}@2x.png" 
                     alt="{{ $weatherData['description'] }}" 
                     class="weather-compact-icon">
                <div class="weather-compact-main">
                    <div class="weather-compact-temp">{{ $weatherData['temperature'] }}°C</div>
                    <div class="weather-compact-desc">{{ $weatherData['description'] }}</div>
                    <div class="weather-compact-location">
                        <i class="bi bi-geo-alt-fill"></i> {{ $weatherData['city'] }}, {{ $weatherData['country'] }}
                    </div>
                </div>
            </div>
            <div class="weather-compact-details">
                <div class="weather-compact-item">
                    <i class="bi bi-droplet-fill"></i>
                    <span>{{ $weatherData['humidity'] }}%</span>
                </div>
                <div class="weather-compact-item">
                    <i class="bi bi-wind"></i>
                    <span>{{ $weatherData['wind_speed'] }} km/h</span>
                </div>
                <div class="weather-compact-item">
                    <i class="bi bi-thermometer-half"></i>
                    <span>Feels {{ $weatherData['feels_like'] }}°C</span>
                </div>
                <div class="weather-compact-item">
                    <i class="bi bi-thermometer-sun"></i>
                    <span>{{ $weatherData['temp_max'] }}° / {{ $weatherData['temp_min'] }}°</span>
                </div>
            </div>
            <button onclick="refreshWeather()" class="weather-compact-refresh" title="Refresh Weather">
                <i class="bi bi-arrow-clockwise"></i>
            </button>
        </div>
    </div>
    @endif

    {{-- Statistics Cards --}}
    @if(isset($dashboardData['stats']))
    <div class="stats-grid">
        <div class="stat-card purple">
            <div class="stat-header">
                <div>
                    <div class="stat-value">{{ $dashboardData['stats']['total_subjects'] }}</div>
                    <div class="stat-label">Total Subjects</div>
                    <div class="stat-trend up">
                        <i class="bi bi-arrow-up"></i>
                        Active
                    </div>
                </div>
                <div class="stat-icon">
                    <i class="bi bi-journal-bookmark"></i>
                </div>
            </div>
        </div>

        <div class="stat-card blue">
            <div class="stat-header">
                <div>
                    <div class="stat-value">{{ $dashboardData['stats']['classes_today'] }}</div>
                    <div class="stat-label">Classes Today</div>
                    <div class="stat-trend up">
                        <i class="bi bi-calendar-check"></i>
                        {{ \Carbon\Carbon::now()->format('l') }}
                    </div>
                </div>
                <div class="stat-icon">
                    <i class="bi bi-calendar-event"></i>
                </div>
            </div>
        </div>

        <div class="stat-card green">
            <div class="stat-header">
                <div>
                    <div class="stat-value">{{ $dashboardData['stats']['classes_this_week'] }}</div>
                    <div class="stat-label">Weekly Classes</div>
                    <div class="stat-trend up">
                        <i class="bi bi-clock"></i>
                        {{ $dashboardData['stats']['total_hours_week'] }}h
                    </div>
                </div>
                <div class="stat-icon">
                    <i class="bi bi-calendar-week"></i>
                </div>
            </div>
        </div>

        <div class="stat-card orange">
            <div class="stat-header">
                <div>
                    <div class="stat-value">{{ $dashboardData['stats']['total_hours_week'] }}</div>
                    <div class="stat-label">Hours Per Week</div>
                    <div class="stat-trend up">
                        <i class="bi bi-hourglass-split"></i>
                        Average
                    </div>
                </div>
                <div class="stat-icon">
                    <i class="bi bi-alarm"></i>
                </div>
            </div>
        </div>
    </div>
    @endif

    {{-- Main Content Grid --}}
    <div class="content-grid">
        {{-- Today's Schedule --}}
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="bi bi-clock-history"></i>
                    Today's Schedule
                </h3>
                <div class="card-badge">{{ \Carbon\Carbon::now()->format('l, M d') }}</div>
            </div>
            <div class="card-body">
                @if(isset($dashboardData['recent_classes']) && count($dashboardData['recent_classes']) > 0)
                    @foreach($dashboardData['recent_classes'] as $item)
                    @php
                        // Use status from controller
                        $status = $item['status'];
                        $statusLabel = strtoupper($status);
                    @endphp
                    <div class="schedule-item {{ $status }}">
                        <span class="status-badge {{ $status }}">{{ $statusLabel }}</span>
                        <div class="schedule-time">
                            <i class="bi bi-clock-fill"></i>
                            {{ $item['start_time']->format('g:i A') }} - {{ $item['end_time']->format('g:i A') }}
                        </div>
                        <div class="schedule-subject">{{ $item['class']->subject }}</div>
                        <div class="schedule-meta">
                            <span><i class="bi bi-person-fill"></i>{{ $item['class']->instructor }}</span>
                            <span><i class="bi bi-door-open-fill"></i>{{ $item['class']->room }}</span>
                        </div>
                    </div>
                    @endforeach
                @else
                    <div class="empty-state">
                        <i class="bi bi-calendar-x"></i>
                        <h3>No Classes Today</h3>
                        <p>Enjoy your free day! 🎉</p>
                    </div>
                @endif
            </div>
        </div>

        {{-- Upcoming Classes --}}
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="bi bi-calendar-plus"></i>
                    Coming Up Next
                </h3>
            </div>
            <div class="card-body">
                @if(isset($dashboardData['upcoming_classes']) && count($dashboardData['upcoming_classes']) > 0)
                    @foreach($dashboardData['upcoming_classes'] as $item)
                    @php
                        $class = $item['class'];
                        $dayOffset = $item['day_offset'];
                        $classDate = \Carbon\Carbon::now()->addDays($dayOffset);
                    @endphp
                    <div class="upcoming-item">
                        <div class="upcoming-time">
                            <div class="upcoming-day">{{ $classDate->format('D') }}</div>
                            <div class="upcoming-hour">{{ \Carbon\Carbon::parse($class->start_time)->format('g:i A') }}</div>
                        </div>
                        <div class="upcoming-content">
                            <h4>{{ $class->subject }}</h4>
                            <p><i class="bi bi-person"></i> {{ $class->instructor }}</p>
                            <p><i class="bi bi-door-open"></i> {{ $class->room }}</p>
                        </div>
                    </div>
                    @endforeach
                @else
                    <div class="empty-state">
                        <i class="bi bi-calendar-check"></i>
                        <h3>All Caught Up</h3>
                        <p>No upcoming classes</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Weekly Overview --}}
    @if(isset($dashboardData['schedule_by_day']) && count($dashboardData['schedule_by_day']) > 0)
    <div class="card" style="margin-bottom: 2rem;">
        <div class="card-header">
            <h3 class="card-title">
                <i class="bi bi-calendar3"></i>
                Weekly Schedule Overview
            </h3>
        </div>
        <div class="card-body">
            <div class="week-schedule">
                @foreach(['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'] as $day)
                @php
                    $isToday = \Carbon\Carbon::now()->format('l') === $day;
                    $dayClasses = $dashboardData['schedule_by_day'][$day] ?? [];
                @endphp
                <div class="day-schedule {{ $isToday ? 'today' : '' }}">
                    <div class="day-header">
                        <span>{{ $day }}</span>
                        <span>{{ count($dayClasses) }} {{ count($dayClasses) === 1 ? 'class' : 'classes' }}</span>
                    </div>
                    @if(count($dayClasses) > 0)
                    <div class="day-classes">
                        @foreach($dayClasses as $class)
                        <div class="mini-class">
                            <div class="mini-class-info">
                                <div class="mini-class-subject">{{ $class->subject }}</div>
                                <div class="mini-class-time">
                                    {{ \Carbon\Carbon::parse($class->start_time)->format('g:i A') }} - 
                                    {{ \Carbon\Carbon::parse($class->end_time)->format('g:i A') }}
                                </div>
                            </div>
                            <div style="color: var(--gray-600); font-size: 0.875rem;">
                                <i class="bi bi-door-open"></i> {{ $class->room }}
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <div style="padding: 2rem; text-align: center; color: var(--gray-600); font-size: 0.875rem;">
                        No classes scheduled
                    </div>
                    @endif
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    {{-- Quick Actions --}}
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">
                <i class="bi bi-lightning-fill"></i>
                Quick Actions
            </h3>
        </div>
        <div class="card-body">
            <div class="quick-actions">
                <a href="{{ route('student.subjects') }}" class="action-card">
                    <div class="action-icon">
                        <i class="bi bi-journal-text"></i>
                    </div>
                    <div class="action-label">My Subjects</div>
                </a>
                <a href="{{ route('student.schedule') }}" class="action-card">
                    <div class="action-icon">
                        <i class="bi bi-calendar-range"></i>
                    </div>
                    <div class="action-label">Full Schedule</div>
                </a>
                <a href="{{ route('student.profile') }}" class="action-card">
                    <div class="action-icon">
                        <i class="bi bi-person-circle"></i>
                    </div>
                    <div class="action-label">My Profile</div>
                </a>
                <a href="#" onclick="location.reload(); return false;" class="action-card">
                    <div class="action-icon">
                        <i class="bi bi-arrow-repeat"></i>
                    </div>
                    <div class="action-label">Refresh Data</div>
                </a>
            </div>
        </div>
    </div>
</div>

<style>
/* Compact Weather Widget Styles */
.weather-compact {
    margin-bottom: 2rem;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
    color: white !important;
    border: none !important;
    overflow: visible !important;
}

.weather-compact-content {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 1.5rem;
    gap: 1.5rem;
    position: relative;
}

.weather-compact-left {
    display: flex;
    align-items: center;
    gap: 1.25rem;
    flex: 0 0 auto;
}

.weather-compact-icon {
    width: 80px !important;
    height: 80px !important;
    filter: drop-shadow(0 4px 12px rgba(0,0,0,0.15));
}

.weather-compact-main {
    display: flex;
    flex-direction: column;
    gap: 0.35rem;
}

.weather-compact-temp {
    font-size: 2.5rem !important;
    font-weight: 700 !important;
    line-height: 1 !important;
    color: white !important;
}

.weather-compact-desc {
    font-size: 1rem !important;
    opacity: 0.95 !important;
    text-transform: capitalize !important;
    color: white !important;
}

.weather-compact-location {
    font-size: 0.9rem !important;
    opacity: 0.85 !important;
    display: flex !important;
    align-items: center !important;
    gap: 0.35rem !important;
    color: white !important;
}

.weather-compact-details {
    display: flex;
    gap: 2rem;
    flex-wrap: wrap;
    align-items: center;
    flex: 1;
    justify-content: center;
}

.weather-compact-item {
    display: flex !important;
    align-items: center !important;
    gap: 0.6rem !important;
    font-size: 0.95rem !important;
    white-space: nowrap !important;
    color: white !important;
}

.weather-compact-item i {
    font-size: 1.25rem !important;
    opacity: 0.9 !important;
    color: white !important;
}

.weather-compact-item span {
    color: white !important;
    font-weight: 500 !important;
}

.weather-compact-refresh {
    background: rgba(255, 255, 255, 0.25) !important;
    border: 2px solid rgba(255, 255, 255, 0.4) !important;
    color: white !important;
    width: 44px !important;
    height: 44px !important;
    border-radius: 50% !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    cursor: pointer !important;
    transition: all 0.3s ease !important;
    flex-shrink: 0 !important;
    font-size: 1.1rem !important;
}

.weather-compact-refresh:hover {
    background: rgba(255, 255, 255, 0.35) !important;
    transform: rotate(180deg) !important;
    border-color: rgba(255, 255, 255, 0.6) !important;
}

.weather-compact-refresh:disabled {
    opacity: 0.5 !important;
    cursor: not-allowed !important;
}

.weather-compact-refresh i {
    color: white !important;
}

.spinning {
    animation: spin 1s linear infinite !important;
}

@keyframes spin {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}

/* Enhanced Schedule Status Badges */
.status-badge.ongoing {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%) !important;
    color: white !important;
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0%, 100% {
        opacity: 1;
        box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7);
    }
    50% {
        opacity: 0.9;
        box-shadow: 0 0 0 8px rgba(16, 185, 129, 0);
    }
}

.status-badge.upcoming {
    background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%) !important;
    color: white !important;
}

.status-badge.completed {
    background: linear-gradient(135deg, #6b7280 0%, #4b5563 100%) !important;
    color: white !important;
}

.schedule-item.ongoing {
    border-left: 5px solid #10b981 !important;
    background: linear-gradient(90deg, rgba(16, 185, 129, 0.08) 0%, transparent 100%) !important;
}

.schedule-item.upcoming {
    border-left: 5px solid #3b82f6 !important;
    background: linear-gradient(90deg, rgba(59, 130, 246, 0.08) 0%, transparent 100%) !important;
}

.schedule-item.completed {
    border-left: 5px solid #6b7280 !important;
    opacity: 0.65 !important;
}

/* Responsive adjustments */
@media (max-width: 1024px) {
    .weather-compact-content {
        flex-wrap: wrap;
    }
    
    .weather-compact-details {
        width: 100%;
        justify-content: flex-start;
        gap: 1.5rem;
    }
}

@media (max-width: 768px) {
    .weather-compact-content {
        flex-direction: column;
        align-items: flex-start;
        gap: 1.25rem;
        padding: 1.25rem;
    }
    
    .weather-compact-left {
        width: 100%;
    }
    
    .weather-compact-details {
        width: 100%;
        gap: 1rem;
        justify-content: space-between;
    }
    
    .weather-compact-item {
        font-size: 0.875rem !important;
    }
    
    .weather-compact-refresh {
        position: absolute !important;
        top: 1.25rem !important;
        right: 1.25rem !important;
    }

    .weather-compact-temp {
        font-size: 2rem !important;
    }
}
</style>

<script>
// Refresh weather data
function refreshWeather() {
    const button = document.querySelector('.weather-compact-refresh');
    const icon = button.querySelector('i');
    
    // Add spinning animation
    icon.classList.add('spinning');
    button.disabled = true;
    
    fetch('{{ route("api.student.weather") }}')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Unable to refresh weather data');
            }
        })
        .catch(error => {
            console.error('Weather refresh error:', error);
            alert('Error refreshing weather');
        })
        .finally(() => {
            icon.classList.remove('spinning');
            button.disabled = false;
        });
}
</script>
@endsection