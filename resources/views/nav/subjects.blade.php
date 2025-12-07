@extends('layout')

@section('page-title', 'Subjects')

@vite('resources/css/student-nav/subject.css')

@section('content')

<div class="content-wrapper">
    <!-- HEADER -->
    <div class="page-header">
        <h1>
            <i class="bi bi-journal-text"></i>
            My Subjects
        </h1>
        @if(isset($studentInfo))
        <div class="student-info-bar">
            <div class="info-item">
                <i class="bi bi-bookmark-fill"></i>
                <span>Section: {{ $studentInfo->section }}</span>
            </div>
            <div class="info-item">
                <i class="bi bi-mortarboard-fill"></i>
                <span>Year Level: {{ $studentInfo->year_level }}</span>
            </div>
            <div class="info-item">
                <i class="bi bi-calendar-check-fill"></i>
                <span>Academic Year: {{ $studentInfo->academic_year }}</span>
            </div>
            @if(isset($studentInfo->college))
            <div class="info-item">
                <i class="bi bi-building"></i>
                <span>{{ $studentInfo->college }}</span>
            </div>
            @endif
        </div>
        @endif
    </div>

    @if(isset($subjects) && $subjects->count() > 0)
        <!-- SUMMARY CARDS -->
        <div class="summary-cards">
            <div class="summary-card">
                <div class="summary-icon purple">
                    <i class="bi bi-book-fill"></i>
                </div>
                <div class="summary-content">
                    <h3>{{ $subjects->count() }}</h3>
                    <p>Total Subjects</p>
                </div>
            </div>

            <div class="summary-card">
                <div class="summary-icon blue">
                    <i class="bi bi-calculator-fill"></i>
                </div>
                <div class="summary-content">
                    <h3>{{ $totalUnits ?? 0 }}</h3>
                    <p>Total Units</p>
                </div>
            </div>

            <div class="summary-card">
                <div class="summary-icon green">
                    <i class="bi bi-pencil-fill"></i>
                </div>
                <div class="summary-content">
                    <h3>{{ $lectureUnits ?? 0 }}</h3>
                    <p>Lecture Units</p>
                </div>
            </div>

            <div class="summary-card">
                <div class="summary-icon orange">
                    <i class="bi bi-flask-fill"></i>
                </div>
                <div class="summary-content">
                    <h3>{{ $labUnits ?? 0 }}</h3>
                    <p>Laboratory Units</p>
                </div>
            </div>
        </div>

        <!-- SUBJECTS TABLE -->
        <div class="subjects-section">
            <div class="section-header">
                <h2 class="section-title">
                    <i class="bi bi-list-ul"></i>
                    Subject List
                </h2>
               
            </div>

            <table class="subjects-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Course Code</th>
                        <th>Subject Title</th>
                        <th>Type</th>
                        <th>Units</th>
                        <th>Instructor</th>
                    </tr>
                </thead>

                <tbody id="subjectsTableBody">
                    @foreach($subjects as $index => $subject)
                    <tr class="subject-row">
                        <td>{{ $index + 1 }}</td>

                        <td>
                            <span class="course-code-badge">{{ $subject->course_code }}</span>
                        </td>

                        <td>
                            <span class="subject-title-text">{{ $subject->descriptive_title }}</span>
                        </td>

                        <td>
                            <span class="type-badge 
                                @if($subject->lecture_unit > 0 && $subject->lab_unit > 0) type-both
                                @elseif($subject->lecture_unit > 0) type-lecture
                                @else type-lab
                                @endif">

                                @if($subject->lecture_unit > 0 && $subject->lab_unit > 0)
                                    Lec & Lab
                                @elseif($subject->lecture_unit > 0)
                                    Lecture
                                @else
                                    Laboratory
                                @endif
                            </span>
                        </td>

                        <td class="unit-cell">{{ $subject->unit }}</td>

                        <td>
                            <div class="instructor-info">
                                <i class="bi bi-person-fill"></i>
                                <span>{{ $subject->instructor }}</span>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    @else
        <!-- EMPTY STATE -->
        <div class="empty-state">
            <div class="empty-icon">📚</div>
            <h3 class="empty-title">No Subjects Found</h3>
            <p class="empty-text">You don't have any subjects in your schedule yet. Please contact your adviser or registrar.</p>
        </div>
    @endif
</div>

@endsection

@section('scripts')
<script>
    // Search functionality
    document.getElementById('searchInput')?.addEventListener('input', function(e) {
        const searchTerm = e.target.value.toLowerCase();
        const rows = document.querySelectorAll('.subject-row');
        
        rows.forEach(row => {
            const code = row.querySelector('.course-code-badge')?.textContent.toLowerCase() || '';
            const title = row.querySelector('.subject-title-text')?.textContent.toLowerCase() || '';
            const instructor = row.querySelector('.instructor-info span')?.textContent.toLowerCase() || '';
            
            if (code.includes(searchTerm) || title.includes(searchTerm) || instructor.includes(searchTerm)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });
</script>
@endsection
