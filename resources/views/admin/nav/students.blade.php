@extends('admin.admin')

@section('page-title', 'Students')

@vite('resources/css/admin-nav/students.css')

@section('content')
<div class="content-wrapper">


    <!-- PAGE HEADER -->
    <div class="page-header">
        <div class="header-content">
            <h2>
                <i class="bi bi-people-fill"></i>
                Students Management
            </h2>
        </div>
        <a href="{{ route('admin.students.create') }}" class="add-btn">
            <i class="bi bi-plus-circle"></i>
            Add Student
        </a>
    </div>

    <!-- STATS BAR -->
    <div class="stats-bar">
        <div class="stat-card">
            <div class="stat-label">Total Students</div>
            <div class="stat-number">{{ $students->count() }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Active Students</div>
            <div class="stat-number">{{ $students->where('status', 'active')->count() ?? $students->count() }}</div>
        </div>
        <div class="stat-card warning">
            <div class="stat-label">Dropped Students</div>
            <div class="stat-number">{{ $students->where('status', 'dropped')->count() ?? 0 }}</div>
        </div>
    </div>

    <!-- CONTROLS -->
    <div class="controls-container">
        <div class="search-container">
            <i class="bi bi-search search-icon"></i>
            <input type="text" class="search-input" id="searchInput" placeholder="Search students by name, email, or ID...">
        </div>
        <div class="filter-group">
            <label>College</label>
            <select class="filter-select" id="collegeFilter">
                <option value="">All Colleges</option>
                <option value="Engineering">College of Engineering</option>
                <option value="CCS">College of Computer Studies</option>
                <option value="CBA">College of Business Administration</option>
                <option value="CAS">College of Arts & Sciences</option>
                <option value="Education">College of Education</option>
                <option value="Agriculture">College of Agriculture</option>
            </select>
        </div>
        <div class="filter-group">
            <label>Status</label>
            <select class="filter-select" id="statusFilter">
                <option value="">All Status</option>
                <option value="active">Active</option>
                <option value="dropped">Dropped</option>
            </select>
        </div>
    </div>

    <!-- STUDENT TABLE -->
    <div class="student-table-container">
        <table class="student-table">
            <thead>
                <tr>
                    <th>Student Name</th>
                    <th>Student Number</th>
                    <th>Email</th>
                    <th>College</th>
                    <th>Status</th>
                    <th style="text-align: center; width: 220px;">Actions</th>
                </tr>
            </thead>
            <tbody id="studentTableBody">
                @forelse($students as $student)
                <tr class="student-row" 
                    data-search="{{ strtolower($student->first_name . ' ' . $student->last_name . ' ' . $student->student_number . ' ' . $student->user->email) }}"
                    data-college="{{ $student->college }}"
                    data-status="{{ $student->status ?? 'active' }}">
                    <td>
                        <div class="student-name-cell">
                            <div class="student-avatar">
                                {{ strtoupper(substr($student->first_name, 0, 1)) }}{{ strtoupper(substr($student->last_name, 0, 1)) }}
                            </div>
                            <div class="student-info-text">
                                <span class="student-full-name">
                                    {{ $student->first_name }} {{ $student->middle_name ? $student->middle_name[0] . '. ' : '' }}{{ $student->last_name }}
                                </span>
                            </div>
                        </div>
                    </td>
                    <td>
                        <span class="student-number">{{ $student->student_number }}</span>
                    </td>
                    <td>{{ $student->user->email }}</td>
                    <td>
                        <span class="college-badge">{{ $student->college ?? 'N/A' }}</span>
                    </td>
                    <td>
                        <span class="status-badge {{ strtolower($student->status ?? 'active') }}">
                            {{ $student->status ?? 'Active' }}
                        </span>
                    </td>
                    <td style="text-align: center;">
                        <div class="table-actions">
                            <button class="action-btn view" onclick="openViewModal({{ $student->id }}, '{{ $student->first_name }} {{ $student->last_name }}', '{{ $student->student_number }}', '{{ $student->user->email }}', '{{ $student->phone }}', '{{ $student->street }} {{ $student->barangay }}', '{{ $student->city }}', '{{ $student->college }}', '{{ $student->course }}', '{{ $student->year_level }}', '{{ $student->section }}', '{{ $student->status ?? 'active' }}')">
                                <i class="bi bi-eye"></i> View
                            </button>
                            <a href="{{ route('admin.students.edit', $student->id) }}" class="action-btn edit">
                                <i class="bi bi-pencil"></i> Edit
                            </a>
                            <form action="{{ route('admin.students.destroy', $student->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="action-btn delete" onclick="return confirm('Are you sure you want to delete this student?')">
                                    <i class="bi bi-trash"></i> Delete
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6">
                        <div class="empty-state">
                            <i class="bi bi-inbox"></i>
                            <p>No students found</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- PAGINATION -->
    @if($students->hasPages())
    <div class="pagination">
        {{ $students->links() }}
    </div>
    @endif

</div>

<!-- VIEW STUDENT MODAL -->
<div id="viewModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3><i class="bi bi-person-circle"></i> Student Details</h3>
            <button class="close-modal" onclick="closeViewModal()">&times;</button>
        </div>
        <div class="modal-body">
            <div class="student-details">
                <div class="detail-item">
                    <div class="detail-label">Full Name</div>
                    <div class="detail-value" id="detailName"></div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Student Number</div>
                    <div class="detail-value" id="detailStudentNo"></div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Email</div>
                    <div class="detail-value" id="detailEmail"></div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Phone</div>
                    <div class="detail-value" id="detailPhone"></div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Address</div>
                    <div class="detail-value" id="detailAddress"></div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">City</div>
                    <div class="detail-value" id="detailCity"></div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">College</div>
                    <div class="detail-value" id="detailCollege"></div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Course</div>
                    <div class="detail-value" id="detailCourse"></div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Year Level</div>
                    <div class="detail-value" id="detailYear"></div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Section</div>
                    <div class="detail-value" id="detailSection"></div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Status</div>
                    <div class="detail-value" id="detailStatus"></div>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn btn-secondary" onclick="closeViewModal()">Close</button>
        </div>
    </div>
</div>

<script>
// Filter and Search Functionality
const searchInput = document.getElementById('searchInput');
const collegeFilter = document.getElementById('collegeFilter');
const statusFilter = document.getElementById('statusFilter');
const studentRows = document.querySelectorAll('.student-row');

function filterStudents() {
    const searchTerm = searchInput.value.toLowerCase();
    const collegeValue = collegeFilter.value.toLowerCase();
    const statusValue = statusFilter.value.toLowerCase();

    studentRows.forEach(row => {
        const searchData = row.getAttribute('data-search');
        const collegeData = row.getAttribute('data-college').toLowerCase();
        const statusData = row.getAttribute('data-status').toLowerCase();

        const matchesSearch = searchData.includes(searchTerm);
        const matchesCollege = !collegeValue || collegeData === collegeValue;
        const matchesStatus = !statusValue || statusData === statusValue;

        if (matchesSearch && matchesCollege && matchesStatus) {
            row.style.display = 'table-row';
        } else {
            row.style.display = 'none';
        }
    });
}

searchInput.addEventListener('input', filterStudents);
collegeFilter.addEventListener('change', filterStudents);
statusFilter.addEventListener('change', filterStudents);

// View Student Modal
function openViewModal(id, name, studentNo, email, phone, address, city, college, course, year, section, status) {
    document.getElementById('detailName').textContent = name;
    document.getElementById('detailStudentNo').textContent = studentNo;
    document.getElementById('detailEmail').textContent = email;
    document.getElementById('detailPhone').textContent = phone;
    document.getElementById('detailAddress').textContent = address;
    document.getElementById('detailCity').textContent = city;
    document.getElementById('detailCollege').textContent = college;
    document.getElementById('detailCourse').textContent = course;
    document.getElementById('detailYear').textContent = year;
    document.getElementById('detailSection').textContent = section;
    document.getElementById('detailStatus').innerHTML = `<span class="status-badge ${status.toLowerCase()}">${status.charAt(0).toUpperCase() + status.slice(1)}</span>`;
    
    document.getElementById('viewModal').classList.add('show');
}

function closeViewModal() {
    document.getElementById('viewModal').classList.remove('show');
}

// Close modal when clicking outside
document.getElementById('viewModal')?.addEventListener('click', function(e) {
    if (e.target === this) {
        closeViewModal();
    }
});
</script>
@endsection