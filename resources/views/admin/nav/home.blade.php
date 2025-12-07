@extends('admin.admin')

@section('page-title', 'Dashboard')

@vite('resources/css/admin-nav/home.css')

@section('content')
<div class="content-wrapper">

    <!-- PAGE HEADER -->
    <div class="page-header">
        <h2>
            <i class="bi bi-speedometer2"></i>
            Dashboard Overview
        </h2>
        <p>Welcome back! Here's what's happening with your student information system today.</p>
    </div>

    <!-- STATS GRID -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon blue">
                <i class="bi bi-people-fill"></i>
            </div>
            <div class="stat-info">
                <div class="stat-label">Total Students</div>
                <div class="stat-value">{{ number_format($totalStudents) }}</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon green">
                <i class="bi bi-person-check-fill"></i>
            </div>
            <div class="stat-info">
                <div class="stat-label">Active Students</div>
                <div class="stat-value">{{ number_format($activeStudents) }}</div>
                <div class="stat-trend up">
                    <i class="bi bi-arrow-up"></i> {{ $totalStudents > 0 ? round(($activeStudents / $totalStudents) * 100, 1) : 0 }}%
                </div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon red">
                <i class="bi bi-person-x-fill"></i>
            </div>
            <div class="stat-info">
                <div class="stat-label">Dropped Students</div>
                <div class="stat-value">{{ number_format($droppedStudents) }}</div>
                <div class="stat-trend down">
                    <i class="bi bi-arrow-down"></i> {{ $totalStudents > 0 ? round(($droppedStudents / $totalStudents) * 100, 1) : 0 }}%
                </div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon orange">
                <i class="bi bi-book-fill"></i>
            </div>
            <div class="stat-info">
                <div class="stat-label">Total Courses</div>
                <div class="stat-value">{{ number_format($totalCourses) }}</div>
            </div>
        </div>
    </div>

    <!-- MAIN CHARTS ROW - Full Width College Bar Chart -->
    <div class="chart-card" style="margin-bottom: 25px;">
        <div class="chart-header">
            <div>
                <div class="chart-title">
                    <i class="bi bi-building"></i>
                    Students by College
                </div>
                <div class="chart-subtitle">Distribution across all colleges</div>
            </div>
        </div>
        <div class="chart-container">
            <canvas id="collegeChart"></canvas>
        </div>
    </div>

    <!-- SECONDARY CHARTS ROW (2 columns) -->
    <div class="charts-row">
        <!-- COLLEGE STATISTICS - PROGRESS BARS -->
        <div class="chart-card">
            <div class="chart-header">
                <div>
                    <div class="chart-title">
                        <i class="bi bi-graph-up-arrow"></i>
                        College Statistics
                    </div>
                    <div class="chart-subtitle">Detailed breakdown by percentage</div>
                </div>
            </div>
            <div class="college-distribution">
                @foreach($collegeStats as $college)
                <div class="college-item">
                    <div class="college-item-header">
                        <span class="college-name">{{ $college['college'] }}</span>
                        <span class="college-count">{{ $college['total'] }} ({{ $college['percentage'] }}%)</span>
                    </div>
                    <div class="progress-bar-container">
                        <div class="progress-bar" style="width: {{ $college['percentage'] }}%"></div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- GENDER DISTRIBUTION - PIE CHART -->
        <div class="chart-card">
            <div class="chart-header">
                <div>
                    <div class="chart-title">
                        <i class="bi bi-gender-ambiguous"></i>
                        Gender Distribution
                    </div>
                    <div class="chart-subtitle">Male vs Female students</div>
                </div>
            </div>
            <div class="chart-container">
                <canvas id="genderChart"></canvas>
            </div>
        </div>
    </div>

    <!-- TERTIARY CHARTS ROW (2 columns) -->
    <div class="charts-row">
        <!-- STUDENTS BY YEAR LEVEL - PIE CHART -->
        <div class="chart-card">
            <div class="chart-header">
                <div>
                    <div class="chart-title">
                        <i class="bi bi-layers-fill"></i>
                        Students by Year Level
                    </div>
                    <div class="chart-subtitle">Current year level distribution</div>
                </div>
            </div>
            <div class="chart-container">
                <canvas id="yearLevelChart"></canvas>
            </div>
        </div>

        <!-- STUDENT STATUS - DOUGHNUT CHART -->
        <div class="chart-card">
            <div class="chart-header">
                <div>
                    <div class="chart-title">
                        <i class="bi bi-pie-chart-fill"></i>
                        Student Status
                    </div>
                    <div class="chart-subtitle">Active vs Dropped students</div>
                </div>
            </div>
            <div class="chart-container">
                <canvas id="statusChart"></canvas>
            </div>
        </div>
    </div>

    <!-- RECENT STUDENTS -->
    <div class="chart-card">
        <div class="chart-header">
            <div>
                <div class="chart-title">
                    <i class="bi bi-clock-history"></i>
                    Recently Added Students
                </div>
                <div class="chart-subtitle">Last 10 student enrollments</div>
            </div>
        </div>
        <table class="recent-students-table">
            <thead>
                <tr>
                    <th>Student</th>
                    <th>Student Number</th>
                    <th>College</th>
                    <th>Year Level</th>
                    <th>Status</th>
                    <th>Enrolled Date</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentStudents as $student)
                <tr>
                    <td>
                        <div class="student-name-cell">
                            <div class="student-mini-avatar">
                                {{ strtoupper(substr($student->first_name, 0, 1)) }}{{ strtoupper(substr($student->last_name, 0, 1)) }}
                            </div>
                            <span>{{ $student->first_name }} {{ $student->last_name }}</span>
                        </div>
                    </td>
                    <td>{{ $student->student_number }}</td>
                    <td>{{ $student->college }}</td>
                    <td>Year {{ $student->year_level }}</td>
                    <td>
                        <span class="status-badge {{ strtolower($student->status ?? 'active') }}">
                            {{ $student->status ?? 'Active' }}
                        </span>
                    </td>
                    <td>{{ $student->created_at->format('M d, Y') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="text-align: center; color: #999;">No recent students</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    let chartInstances = {
        college: null,
        gender: null,
        yearLevel: null,
        status: null
    };

    // Store chart data for recreation
    let chartData = {
        college: { labels: [], data: [] },
        gender: { male: {{ $maleStudents }}, female: {{ $femaleStudents }} },
        yearLevel: { labels: [], data: [] },
        status: { active: {{ $activeStudents }}, dropped: {{ $droppedStudents }} }
    };

    document.addEventListener('DOMContentLoaded', function() {
        const colors = {
            blue: 'rgba(102, 126, 234, 0.8)',
            purple: 'rgba(118, 75, 162, 0.8)',
            green: 'rgba(16, 185, 129, 0.8)',
            red: 'rgba(239, 68, 68, 0.8)',
            orange: 'rgba(245, 158, 11, 0.8)',
            cyan: 'rgba(6, 182, 212, 0.8)',
            pink: 'rgba(236, 72, 153, 0.8)',
            yellow: 'rgba(234, 179, 8, 0.8)',
            indigo: 'rgba(99, 102, 241, 0.8)',
            teal: 'rgba(20, 184, 166, 0.8)'
        };

        const defaultOptions = {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        padding: 15,
                        font: { size: 12 },
                        usePointStyle: true,
                        pointStyle: 'circle'
                    }
                },
                tooltip: {
                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                    padding: 12,
                    titleFont: { size: 14 },
                    bodyFont: { size: 13 }
                }
            }
        };

        // Prepare chart data
        @foreach($collegeStats as $college)
            chartData.college.labels.push('{{ $college["college"] }}');
            chartData.college.data.push({{ $college['total'] }});
        @endforeach

        @foreach($studentsByYear as $year)
            chartData.yearLevel.labels.push('Year {{ $year->year_level }}');
            chartData.yearLevel.data.push({{ $year->total }});
        @endforeach

        function destroyAllCharts() {
            Object.values(chartInstances).forEach(chart => {
                if (chart) {
                    chart.destroy();
                }
            });
        }

        function initializeCharts() {
            destroyAllCharts();

            // 1. COLLEGE CHART
            const collegeCtx = document.getElementById('collegeChart');
            if (collegeCtx) {
                chartInstances.college = new Chart(collegeCtx, {
                    type: 'bar',
                    data: {
                        labels: chartData.college.labels,
                        datasets: [{
                            label: 'Number of Students',
                            data: chartData.college.data,
                            backgroundColor: [colors.blue, colors.purple, colors.green, colors.orange, colors.cyan, colors.pink, colors.yellow, colors.indigo, colors.teal, colors.red],
                            borderColor: ['rgba(102, 126, 234, 1)', 'rgba(118, 75, 162, 1)', 'rgba(16, 185, 129, 1)', 'rgba(245, 158, 11, 1)', 'rgba(6, 182, 212, 1)', 'rgba(236, 72, 153, 1)', 'rgba(234, 179, 8, 1)', 'rgba(99, 102, 241, 1)', 'rgba(20, 184, 166, 1)', 'rgba(239, 68, 68, 1)'],
                            borderWidth: 2,
                            borderRadius: 8
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false },
                            tooltip: { backgroundColor: 'rgba(0, 0, 0, 0.8)', padding: 12, titleFont: { size: 14 }, bodyFont: { size: 13 } }
                        },
                        scales: {
                            y: { beginAtZero: true, ticks: { stepSize: 1, font: { size: 11 } }, grid: { color: 'rgba(0, 0, 0, 0.05)' } },
                            x: { grid: { display: false }, ticks: { font: { size: 11 } } }
                        }
                    }
                });
            }

            // 2. GENDER CHART
            const genderCtx = document.getElementById('genderChart');
            if (genderCtx) {
                chartInstances.gender = new Chart(genderCtx, {
                    type: 'pie',
                    data: {
                        labels: ['Male Students', 'Female Students'],
                        datasets: [{
                            data: [chartData.gender.male, chartData.gender.female],
                            backgroundColor: [colors.blue, colors.pink],
                            borderColor: '#ffffff',
                            borderWidth: 3
                        }]
                    },
                    options: {
                        ...defaultOptions,
                        plugins: {
                            ...defaultOptions.plugins,
                            tooltip: {
                                ...defaultOptions.plugins.tooltip,
                                callbacks: {
                                    label: function(context) {
                                        const label = context.label || '';
                                        const value = context.parsed || 0;
                                        const total = chartData.gender.male + chartData.gender.female;
                                        const percentage = total > 0 ? ((value / total) * 100).toFixed(1) : 0;
                                        return `${label}: ${value} (${percentage}%)`;
                                    }
                                }
                            }
                        }
                    }
                });
            }

            // 3. YEAR LEVEL CHART
            const yearCtx = document.getElementById('yearLevelChart');
            if (yearCtx) {
                chartInstances.yearLevel = new Chart(yearCtx, {
                    type: 'pie',
                    data: {
                        labels: chartData.yearLevel.labels,
                        datasets: [{
                            data: chartData.yearLevel.data,
                            backgroundColor: [colors.blue, colors.green, colors.orange, colors.purple, colors.cyan],
                            borderColor: '#ffffff',
                            borderWidth: 3
                        }]
                    },
                    options: {
                        ...defaultOptions,
                        plugins: {
                            ...defaultOptions.plugins,
                            tooltip: {
                                ...defaultOptions.plugins.tooltip,
                                callbacks: {
                                    label: function(context) {
                                        const label = context.label || '';
                                        const value = context.parsed || 0;
                                        const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                        const percentage = total > 0 ? ((value / total) * 100).toFixed(1) : 0;
                                        return `${label}: ${value} (${percentage}%)`;
                                    }
                                }
                            }
                        }
                    }
                });
            }

            // 4. STATUS CHART
            const statusCtx = document.getElementById('statusChart');
            if (statusCtx) {
                chartInstances.status = new Chart(statusCtx, {
                    type: 'doughnut',
                    data: {
                        labels: ['Active Students', 'Dropped Students'],
                        datasets: [{
                            data: [chartData.status.active, chartData.status.dropped],
                            backgroundColor: [colors.green, colors.red],
                            borderColor: '#ffffff',
                            borderWidth: 3
                        }]
                    },
                    options: {
                        ...defaultOptions,
                        plugins: {
                            ...defaultOptions.plugins,
                            tooltip: {
                                ...defaultOptions.plugins.tooltip,
                                callbacks: {
                                    label: function(context) {
                                        const label = context.label || '';
                                        const value = context.parsed || 0;
                                        const total = chartData.status.active + chartData.status.dropped;
                                        const percentage = total > 0 ? ((value / total) * 100).toFixed(1) : 0;
                                        return `${label}: ${value} (${percentage}%)`;
                                        }
                                }
                            }
                        }
                    }
                });
            }
        }

        initializeCharts();

        // Progress bars animation
        const progressBars = document.querySelectorAll('.progress-bar');
        progressBars.forEach(bar => {
            const width = bar.style.width;
            bar.style.width = '0%';
            setTimeout(() => { bar.style.width = width; }, 100);
        });

        // NUCLEAR OPTION: Completely recreate charts on layout change
        function recreateAllCharts() {
            console.log('🔥 RECREATING ALL CHARTS');
            
            // Force a complete DOM reflow
            document.querySelectorAll('.chart-container').forEach(container => {
                container.style.display = 'none';
            });
            
            // Wait for DOM to settle
            requestAnimationFrame(() => {
                document.querySelectorAll('.chart-container').forEach(container => {
                    container.style.display = '';
                });
                
                // Completely reinitialize all charts
                requestAnimationFrame(() => {
                    initializeCharts();
                });
            });
        }

        // Simple resize (try this first)
        function resizeAllCharts() {
            Object.values(chartInstances).forEach(chart => {
                if (chart) {
                    chart.resize();
                    chart.update('none');
                }
            });
        }

        // Track if we're in the middle of a layout change
        let layoutChanging = false;

        function handleLayoutChange() {
            if (layoutChanging) return;
            
            layoutChanging = true;
            console.log('📐 Layout change detected');
            
            // Try simple resize first
            setTimeout(() => resizeAllCharts(), 50);
            setTimeout(() => resizeAllCharts(), 200);
            setTimeout(() => resizeAllCharts(), 400);
            
            // If still not right, recreate
            setTimeout(() => {
                recreateAllCharts();
                layoutChanging = false;
            }, 600);
        }

        // ResizeObserver on content wrapper
        const contentWrapper = document.querySelector('.content-wrapper');
        if (contentWrapper && typeof ResizeObserver !== 'undefined') {
            new ResizeObserver(() => {
                handleLayoutChange();
            }).observe(contentWrapper);
        }

        // Listen to ALL clicks globally
        document.addEventListener('click', function(e) {
            handleLayoutChange();
        }, true);

        // Body class changes
        new MutationObserver(() => {
            handleLayoutChange();
        }).observe(document.body, { attributes: true, attributeFilter: ['class'] });

        // Window resize
        window.addEventListener('resize', handleLayoutChange);

        // Initial safety net
        setTimeout(resizeAllCharts, 500);
        setTimeout(recreateAllCharts, 1000);
    });
</script>
@endpush

@endsection