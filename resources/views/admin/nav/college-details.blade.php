@extends('admin.admin')

@section('page-title', $collegeName . ' - Courses')

@vite('resources/css/admin-nav/details.css')

@section('content')
<div class="content-wrapper">
    
   

    <!-- PAGE HEADER -->
    <div class="page-header">
        <h2>
            <i class="bi bi-bank2"></i>
            {{ $collegeName }}
        </h2>
        <p>View all courses, year levels, sections, and enrolled students</p>
        
        <div class="header-stats">
            <div class="header-stat">
                <i class="bi bi-people-fill"></i>
                <div class="header-stat-info">
                    <span class="header-stat-number">{{ $totalStudents }}</span>
                    <span class="header-stat-label">Total Students</span>
                </div>
            </div>
            <div class="header-stat">
                <i class="bi bi-book"></i>
                <div class="header-stat-info">
                    <span class="header-stat-number">{{ $courses->count() }}</span>
                    <span class="header-stat-label">Total Courses</span>
                </div>
            </div>
            <div class="header-stat">
                <i class="bi bi-bookmark-fill"></i>
                <div class="header-stat-info">
                    <span class="header-stat-number">{{ $totalSections }}</span>
                    <span class="header-stat-label">Total Sections</span>
                </div>
            </div>
        </div>
    </div>

    <!-- SEARCH BAR -->
    <div class="search-container">
        <i class="bi bi-search search-icon"></i>
        <input type="text" class="search-input" id="searchInput" placeholder="Search for students, courses...">
    </div>

    <!-- COURSES LIST -->
    @forelse($courses as $courseName => $courseData)
    @php
        $courseId = str_replace(' ', '-', $collegeName) . '-' . str_replace(' ', '-', $courseName);
    @endphp
    <div class="course-container">
        <div class="course-header" onclick="toggleCourse(this)">
            <div class="course-header-left">
                <i class="bi bi-book icon"></i>
                <span>{{ $courseName }}</span>
                <span class="stats-badge">
                    <i class="bi bi-people"></i>
                    {{ $courseData['total_students'] }} Students
                </span>
            </div>
            <i class="bi bi-chevron-down chevron"></i>
        </div>
        
        <div class="course-body">
            
            <!-- FILTER CONTROLS -->
            <div class="filter-controls">
                <div class="filter-group">
                    <label>Year Level</label>
                    <select class="filter-select year-filter" data-course-id="{{ $courseId }}" onchange="filterStudents('{{ $courseId }}')">
                        <option value="1st Year">1st Year</option>
                        <option value="2nd Year">2nd Year</option>
                        <option value="3rd Year">3rd Year</option>
                        <option value="4th Year">4th Year</option>
                    </select>
                </div>

                <div class="filter-group">
                    <label>Section</label>
                    <select class="filter-select section-filter" data-course-id="{{ $courseId }}" onchange="filterStudents('{{ $courseId }}')">
                        <option value="A">Section A</option>
                        <option value="B">Section B</option>
                        <option value="C">Section C</option>
                        <option value="D">Section D</option>
                    </select>
                </div>

                <div class="filter-info">
                    <i class="bi bi-info-circle"></i>
                    <span class="student-count-info" data-course-id="{{ $courseId }}">Showing all students</span>
                </div>
            </div>

            <!-- STUDENT TABLE -->
            <div class="student-table-container">
                <table class="student-table">
                    <thead>
                        <tr>
                            <th>Student Name</th>
                            <th>Student Number</th>
                            <th>Status</th>
                            <th style="text-align: center; width: 180px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="course-table-body" data-course-id="{{ $courseId }}">
                        @php
                            $allStudents = collect($courseData['students']);
                        @endphp
                        @forelse($allStudents as $student)
                        <tr class="student-row" data-student-id="{{ $student->id }}" data-year="{{ $student->year_level }}" data-section="{{ $student->section }}">
                            <td>
                                <div class="student-name-cell">
                                    <div class="student-avatar">
                                        {{ strtoupper(substr($student->first_name, 0, 1)) }}{{ strtoupper(substr($student->last_name, 0, 1)) }}
                                    </div>
                                    <div class="student-info-text">
                                        <span class="student-full-name">
                                            {{ $student->last_name }}, {{ $student->first_name }} {{ $student->middle_name ? $student->middle_name[0] . '.' : '' }}
                                        </span>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="student-number">{{ $student->student_number }}</span>
                            </td>
                            <td>
                                <span class="status-badge {{ strtolower($student->status ?? 'active') }}">
                                    {{ $student->status ?? 'Active' }}
                                </span>
                            </td>
                            <td style="text-align: center;">
                                <div class="table-actions">
                                    <button class="action-btn move" onclick="openMoveModal({{ $student->id }}, '{{ $student->first_name }} {{ $student->last_name }}', '{{ $student->year_level }}', '{{ $student->section }}')">
                                        <i class="bi bi-arrow-left-right"></i> Move
                                    </button>
                                    <button class="action-btn status" onclick="toggleStatus({{ $student->id }}, '{{ strtolower($student->status ?? 'active') }}')">
                                        <i class="bi bi-toggle-on"></i> Status
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" style="text-align: center; padding: 40px;">
                                <i class="bi bi-inbox" style="font-size: 48px; opacity: 0.3; display: block; margin-bottom: 15px;"></i>
                                <p>No students enrolled</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
    @empty
    <div class="empty-section" style="background: white; padding: 60px; border-radius: 12px;">
        <i class="bi bi-inbox"></i>
        <h3>No Courses Found</h3>
        <p>There are no courses available in this college yet.</p>
    </div>
    @endforelse

</div>

<!-- MOVE STUDENT MODAL -->
<div id="moveModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3><i class="bi bi-arrow-left-right"></i> Move Student</h3>
            <button class="close-modal" onclick="closeMoveModal()">&times;</button>
        </div>
        <div class="modal-body">
            <p id="studentNameDisplay" style="margin-bottom: 20px; color: #666;"></p>
            <div class="form-group">
                <label>Year Level</label>
                <select id="newYearLevel" class="form-control">
                    <option value="1st Year">1st Year</option>
                    <option value="2nd Year">2nd Year</option>
                    <option value="3rd Year">3rd Year</option>
                    <option value="4th Year">4th Year</option>
                </select>
            </div>
            <div class="form-group">
                <label>Section</label>
                <select id="newSection" class="form-control">
                    <option value="A">Section A</option>
                    <option value="B">Section B</option>
                    <option value="C">Section C</option>
                    <option value="D">Section D</option>
                </select>
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn btn-secondary" onclick="closeMoveModal()">Cancel</button>
            <button class="btn btn-primary" onclick="moveStudent()">Move Student</button>
        </div>
    </div>
</div>

<script>
let currentStudentId = null;

// Toggle Course Accordion
function toggleCourse(element) {
    element.classList.toggle('active');
    const body = element.nextElementSibling;
    body.classList.toggle('show');
}

// Filter Students
function filterStudents(courseId) {
    const yearFilter = document.querySelector(`.year-filter[data-course-id="${courseId}"]`).value;
    const sectionFilter = document.querySelector(`.section-filter[data-course-id="${courseId}"]`).value;
    const tableBody = document.querySelector(`.course-table-body[data-course-id="${courseId}"]`);
    const rows = tableBody.querySelectorAll('.student-row');
    
    let visibleCount = 0;
    let totalCount = rows.length;

    rows.forEach(row => {
        const studentYear = row.getAttribute('data-year');
        const studentSection = row.getAttribute('data-section');
        
        if (studentYear === yearFilter && studentSection === sectionFilter) {
            row.style.display = 'table-row';
            visibleCount++;
        } else {
            row.style.display = 'none';
        }
    });

    const infoElement = document.querySelector(`.student-count-info[data-course-id="${courseId}"]`);
    if (infoElement) {
        infoElement.textContent = `Showing ${visibleCount} of ${totalCount} students`;
    }
}

// Open Move Modal
function openMoveModal(studentId, studentName, currentYear, currentSection) {
    currentStudentId = studentId;
    document.getElementById('studentNameDisplay').textContent = `Moving: ${studentName}`;
    document.getElementById('newYearLevel').value = currentYear;
    document.getElementById('newSection').value = currentSection;
    document.getElementById('moveModal').classList.add('show');
}

// Close Move Modal
function closeMoveModal() {
    document.getElementById('moveModal').classList.remove('show');
    currentStudentId = null;
}

// Move Student
function moveStudent() {
    const yearLevel = document.getElementById('newYearLevel').value;
    const section = document.getElementById('newSection').value;

    fetch(`/admin/courses/students/${currentStudentId}/update-section`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({ year_level: yearLevel, section: section })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Student moved successfully!');
            location.reload();
        } else {
            alert('Failed to move student: ' + (data.message || 'Unknown error'));
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred: ' + error.message);
    });

    closeMoveModal();
}

// Toggle Student Status
function toggleStatus(studentId, currentStatus) {
    const newStatus = currentStatus === 'active' ? 'dropped' : 'active';
    const confirmMsg = `Are you sure you want to mark this student as ${newStatus}?`;
    
    if (confirm(confirmMsg)) {
        fetch(`/admin/courses/students/${studentId}/update-status`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ status: newStatus })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Student status updated successfully!');
                location.reload();
            } else {
                alert('Failed to update status: ' + (data.message || 'Unknown error'));
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred: ' + error.message);
        });
    }
}

// Search Functionality
document.getElementById('searchInput').addEventListener('input', function(e) {
    const searchTerm = e.target.value.toLowerCase();
    
    if (searchTerm === '') {
        document.querySelectorAll('.course-container').forEach(c => c.style.display = 'block');
        document.querySelectorAll('.student-row').forEach(s => s.style.display = 'table-row');
        return;
    }

    document.querySelectorAll('.student-row').forEach(student => {
        const studentName = student.querySelector('.student-full-name').textContent.toLowerCase();
        const studentNumber = student.querySelector('.student-number').textContent.toLowerCase();
        
        if (studentName.includes(searchTerm) || studentNumber.includes(searchTerm)) {
            student.style.display = 'table-row';
            
            let courseParent = student.closest('.course-container');
            if (courseParent) {
                courseParent.style.display = 'block';
                courseParent.querySelector('.course-body').classList.add('show');
                courseParent.querySelector('.course-header').classList.add('active');
            }
        } else {
            student.style.display = 'none';
        }
    });
});

// Open first course by default
document.addEventListener('DOMContentLoaded', function() {
    const firstCourse = document.querySelector('.course-header');
    if (firstCourse) {
        toggleCourse(firstCourse);
    }
    
    // Initialize filters for each course
    document.querySelectorAll('.year-filter').forEach(filter => {
        const courseId = filter.getAttribute('data-course-id');
        filterStudents(courseId);
    });
});
</script>
@endsection