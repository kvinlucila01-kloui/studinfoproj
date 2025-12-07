@extends('admin.admin')

@section('page-title', 'Manage Courses')

@vite('resources/css/admin-nav/courses.css')

@section('content')
<div class="content-wrapper">
    
    
     <div class="page-header">
        <div class="header-content">
            <h2>
                <i class="bi bi-bank2"></i>
                Course Management
            </h2>
        </div>
    </div>




    <!-- SEARCH BAR -->
    <div class="search-container">
        <i class="bi bi-search search-icon"></i>
        <input type="text" class="search-input" id="searchInput" placeholder="Search for colleges...">
    </div>

    <!-- COLLEGES GRID -->
    <div class="colleges-grid">
        
        @forelse($colleges as $collegeName => $collegeData)
        <a href="{{ route('admin.courses.show', ['college' => $collegeName]) }}" class="college-card">
            @php
                $cleanName = strtolower(str_replace(['college of ', ' & ', ' '], ['', '-', '-'], $collegeName));
            @endphp
            <div class="college-card-header {{ $cleanName }}">
                <div class="college-icon">
                    <i class="bi bi-bank2"></i>
                </div>
                <div class="college-title">
                    <h3>{{ $collegeName }}</h3>
                    <p>{{ $collegeData['courses']->count() }} Program{{ $collegeData['courses']->count() != 1 ? 's' : '' }}</p>
                    @if($collegeData['total_students'] == 0)
                        <p><span class="empty-badge">No Students Yet</span></p>
                    @endif
                </div>
            </div>
            
            <div class="college-card-body">
                <div class="college-stats">
                    <div class="stat-item">
                        <span class="stat-number">{{ $collegeData['total_students'] }}</span>
                        <span class="stat-label">Students</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number">{{ $collegeData['courses']->count() }}</span>
                        <span class="stat-label">Courses</span>
                    </div>
                    <div class="stat-item">
                        @php
                            $totalSections = 0;
                            foreach($collegeData['courses'] as $course) {
                                $sections = collect($course['students'])
                                    ->groupBy(function($student) {
                                        return $student->year_level . '-' . $student->section;
                                    })
                                    ->count();
                                $totalSections += $sections;
                            }
                        @endphp
                        <span class="stat-number">{{ $totalSections }}</span>
                        <span class="stat-label">Sections</span>
                    </div>
                </div>
            </div>
            
            <div class="college-card-footer">
                <span class="view-details">
                    View Details <i class="bi bi-arrow-right"></i>
                </span>
            </div>
        </a>
        @empty
        <div class="empty-state">
            <i class="bi bi-inbox"></i>
            <h3>No Colleges Found</h3>
            <p>There are no colleges available in the system yet.</p>
        </div>
        @endforelse
        
    </div>

</div>

<script>
// Search Functionality
document.getElementById('searchInput').addEventListener('input', function(e) {
    const searchTerm = e.target.value.toLowerCase();
    const cards = document.querySelectorAll('.college-card');
    
    cards.forEach(card => {
        const collegeName = card.querySelector('.college-title h3').textContent.toLowerCase();
        if (collegeName.includes(searchTerm)) {
            card.style.display = 'block';
        } else {
            card.style.display = 'none';
        }
    });
});
</script>
@endsection