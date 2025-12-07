@extends('layout')

@section('page-title', 'My Schedule')



@vite('resources/css/student-nav/schedule.css')

@section('content')
<div class="content-wrapper">

    <div class="page-header">
        <h2>
            <i class="bi bi-calendar-week"></i>
            Class Schedule
        </h2>
    </div>

    @if($section)
        <div class="section-info">
            <div class="section-info-content">
                <div class="section-info-item">
                    <i class="bi bi-bookmark-fill"></i>
                    <strong>Section:</strong>
                    <span>{{ $section->name ?? $section->section_name }}</span>
                </div>
                @if($section->grade_level)
                <div class="section-info-item">
                    <i class="bi bi-mortarboard-fill"></i>
                    <strong>Year Level:</strong>
                    <span>{{ $section->grade_level }}</span>
                </div>
                @endif
                @if($section->school_year)
                <div class="section-info-item">
                    <i class="bi bi-calendar-check-fill"></i>
                    <strong>Academic Year:</strong>
                    <span>{{ $section->school_year }}</span>
                </div>
                @endif
            </div>
        </div>
    @else
        <div class="no-schedule-alert">
            <i class="bi bi-exclamation-triangle-fill"></i>
            <h3>No Section Assigned</h3>
            <p>You are not assigned to any section yet. Please contact your administrator.</p>
        </div>
    @endif

    @if($section && $schedules->count() > 0)
        <div class="schedule-container">
            <div class="schedule-grid">
                <!-- Header Row -->
                <div class="schedule-header">TIME</div>
                <div class="schedule-header">MONDAY</div>
                <div class="schedule-header">TUESDAY</div>
                <div class="schedule-header">WEDNESDAY</div>
                <div class="schedule-header">THURSDAY</div>
                <div class="schedule-header">FRIDAY</div>
                <div class="schedule-header">SATURDAY</div>
                <div class="schedule-header">SUNDAY</div>

                @php
                    $start = strtotime('07:00');
                    $end = strtotime('18:00');
                    $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
                    $timeSlots = [];
                    
                    // Generate 30-minute time slots
                    for ($time = $start; $time <= $end; $time += 1800) {
                        $timeSlots[] = $time;
                    }
                    
                    $renderedCells = [];
                    $colorIndex = 1;
                @endphp

                @foreach($timeSlots as $timeIndex => $time)
                    @php
                        $formattedTime = date('g:i A', $time);
                        $timeKey = date('H:i', $time);
                        $isHourMark = date('i', $time) == '00';
                    @endphp

                    <!-- Time Column -->
                    @if($isHourMark)
                        <div class="time-slot">{{ $formattedTime }}</div>
                    @else
                        <div class="time-slot" style="background: #fcfcfd; font-size: 11px; color: #6c757d;">{{ $formattedTime }}</div>
                    @endif

                    <!-- Day Columns -->
                    @foreach($days as $day)
                        @php
                            $cellKey = $day . '_' . $timeKey;
                            
                            // Skip if already rendered (part of a multi-row schedule)
                            if (isset($renderedCells[$cellKey])) {
                                continue;
                            }
                            
                            $scheduleData = $scheduleGrid[$day][$timeKey] ?? null;
                        @endphp

                        @if($scheduleData)
                            @php
                                $schedule = $scheduleData['schedule'];
                                $rowspan = $scheduleData['rowspan'];
                                
                                // Mark all cells this schedule occupies
                                for ($i = 0; $i < $rowspan; $i++) {
                                    $skipTime = $time + ($i * 1800);
                                    $skipTimeKey = date('H:i', $skipTime);
                                    $renderedCells[$day . '_' . $skipTimeKey] = true;
                                }
                                
                                $colorClass = 'color-' . (($colorIndex % 7) + 1);
                                $colorIndex++;
                            @endphp

                            <div class="schedule-day-cell" style="grid-row: span {{ $rowspan }};">
                                <div class="schedule-item {{ $colorClass }}">
                                    <div class="subject-name">
                                        {{ $schedule->subject->subject_name ?? $schedule->subject->name ?? 'N/A' }}
                                    </div>
                                    <div class="schedule-info">
                                        <i class="bi bi-person-fill"></i>
                                        <span>{{ $schedule->teacher->name ?? 'TBA' }}</span>
                                    </div>
                                    <div class="schedule-info">
                                        <i class="bi bi-door-open-fill"></i>
                                        <span>{{ $schedule->room->room_name ?? $schedule->room->name ?? 'TBA' }}</span>
                                    </div>
                                    <div class="time-range">
                                        <i class="bi bi-clock-fill"></i>
                                        {{ date('g:i A', strtotime($schedule->start_time)) }} - 
                                        {{ date('g:i A', strtotime($schedule->end_time)) }}
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="schedule-day-cell"></div>
                        @endif
                    @endforeach
                @endforeach
            </div>
        </div>
    @elseif($section && $schedules->count() == 0)
        <div class="no-schedule-alert">
            <i class="bi bi-calendar-x-fill"></i>
            <h3>No Schedule Available</h3>
            <p>No schedule has been created for your section yet.</p>
        </div>
    @endif
</div>
@endsection