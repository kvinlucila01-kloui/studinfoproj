@extends('admin.admin')

@section('page-title', 'Class Schedule')

@vite('resources/css/admin-nav/schedule.css')

@section('content')
<div class="content-wrapper">

    <!-- PAGE HEADER -->
    <div class="page-header">
        <h2>
            <i class="bi bi-calendar-event"></i>
            Class Schedule Management
        </h2>
        <button class="add-btn" onclick="openCreateSectionModal()">
            <i class="bi bi-plus-circle"></i>
            Create Section Schedule 
        </button>
    </div>

    <!-- FILTERS -->
    <div class="controls-container">
        <div class="filter-group">
            <label>College</label>
            <select class="filter-select" id="collegeFilter" onchange="onCollegeChange()">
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
            <label>Course</label>
            <select class="filter-select" id="courseFilter" onchange="filterSchedules()">
                <option value="">All Courses</option>
            </select>
        </div>

        <div class="filter-group">
            <label>Year Level</label>
            <select class="filter-select" id="yearLevelFilter" onchange="filterSchedules()">
                <option value="">All Year Levels</option>
                <option value="1st Year">1st Year</option>
                <option value="2nd Year">2nd Year</option>
                <option value="3rd Year">3rd Year</option>
                <option value="4th Year">4th Year</option>
            </select>
        </div>

        <div class="filter-group">
            <label>Section</label>
            <select class="filter-select" id="sectionFilter" onchange="filterSchedules()">
                <option value="">All Sections</option>
                <option value="A">Section A</option>
                <option value="B">Section B</option>
                <option value="C">Section C</option>
                <option value="D">Section D</option>
            </select>
        </div>
    </div>

    <!-- SCHEDULES LIST -->
    <div id="schedulesList">
        <div class="empty-state">
            <i class="bi bi-inbox"></i>
            <p>No schedules found. Create a section schedule to get started!</p>
        </div>
    </div>

</div>

<!-- CREATE SECTION SCHEDULE MODAL -->
<div id="sectionModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3><i class="bi bi-calendar-plus"></i> Create Section Schedule</h3>
            <button class="close-modal" onclick="closeSectionModal()">&times;</button>
        </div>

        <form id="sectionForm">
            <div class="form-group">
                <label>College *</label>
                <select class="form-control" id="sectionCollege" required onchange="loadCoursesForSection()">
                    <option value="">Select College</option>
                    <option value="Engineering">College of Engineering</option>
                    <option value="CCS">College of Computer Studies</option>
                    <option value="CBA">College of Business Administration</option>
                    <option value="CAS">College of Arts & Sciences</option>
                    <option value="Education">College of Education</option>
                    <option value="Agriculture">College of Agriculture</option>
                </select>
            </div>

            <div class="form-group">
                <label>Course *</label>
                <select class="form-control" id="sectionCourse" required>
                    <option value="">Select Course</option>
                </select>
            </div>

            <div class="form-group">
                <label>Year Level *</label>
                <select class="form-control" id="sectionYearLevel" required>
                    <option value="">Select Year Level</option>
                    <option value="1st Year">1st Year</option>
                    <option value="2nd Year">2nd Year</option>
                    <option value="3rd Year">3rd Year</option>
                    <option value="4th Year">4th Year</option>
                </select>
            </div>

            <div class="form-group">
                <label>Section *</label>
                <select class="form-control" id="sectionSection" required>
                    <option value="">Select Section</option>
                    <option value="A">Section A</option>
                    <option value="B">Section B</option>
                    <option value="C">Section C</option>
                    <option value="D">Section D</option>
                </select>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeSectionModal()">Cancel</button>
                <button type="submit" class="btn btn-primary">Create Schedule</button>
            </div>
        </form>
    </div>
</div>

<!-- ADD/EDIT CLASS MODAL -->
<div id="classModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 id="classModalTitle"><i class="bi bi-plus-circle"></i> Add Class</h3>
            <button class="close-modal" onclick="closeClassModal()">&times;</button>
        </div>

        <div class="error-message" id="errorMessage"></div>

        <form id="classForm">
            <input type="hidden" id="editClassId">

            <div class="form-group">
                <label>Subject *</label>
                <select class="form-control" id="classSubject" required>
                    <option value="">Select Subject</option>
                </select>
            </div>

            <div class="form-group">
                <label>Instructor Name *</label>
                <input type="text" class="form-control" id="classInstructor" placeholder="e.g., Dr. John Smith" required>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Day of Week *</label>
                    <select class="form-control" id="classDay" required>
                        <option value="">Select Day</option>
                        <option value="Monday">Monday</option>
                        <option value="Tuesday">Tuesday</option>
                        <option value="Wednesday">Wednesday</option>
                        <option value="Thursday">Thursday</option>
                        <option value="Friday">Friday</option>
                        <option value="Saturday">Saturday</option>
                        <option value="Sunday">Sunday</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Room *</label>
                    <select class="form-control" id="classRoom" required>
                       <option value="">Select Room</option>
                        <option value="Lec 1">Lec 1</option>
                        <option value="Lec 2">Lec 2</option>
                        <option value="Lec 3">Lec 3</option>
                        <option value="Lec 4">Lec 4</option>
                        <option value="Lab 1">Lab 1</option>
                        <option value="Lab 2">Lab 2</option>
                        <option value="Lab 3">Lab 3</option>
                    </select>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Start Time *</label>
                    <input type="time" class="form-control" id="classStartTime" required>
                </div>

                <div class="form-group">
                    <label>End Time *</label>
                    <input type="time" class="form-control" id="classEndTime" required>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeClassModal()">Cancel</button>
                <button type="submit" class="btn btn-primary">Save Class</button>
            </div>
        </form>
    </div>
</div>

<script>

const courseOptions = {
    Engineering: [
        "BS Civil Engineering",
        "BS Mechanical Engineering",
        "BS Electrical Engineering",
        "BS Electronics Engineering",
        "BS Industrial Engineering"
    ],
    CCS: [
        "BS Information Technology",
        "BS Computer Science",
        "BS Information Systems",
        "BS Data Science",
        "BS Cybersecurity"
    ],
    CBA: [
        "BS Accountancy",
        "BSBA",
        "BS Marketing Management",
        "BS Financial Management",
        "BS Human Resource Management",
        "BS Operations Management",
        "BS Entrepreneurship"
    ],
    CAS: [
        "BPA Communication",
        "BS Psychology",
        "BA Political Science",
        "BA Sociology"
    ],
    Education: [
        "BSE English",
        "BSE Math",
        "BSE Science",
        "BEED",
        "BSE Social Studies",
        "BSE Filipino",
        "BSE MAPEH",
        "BSE Technology and Livelihood Education"
    ],
    Agriculture: [
        "BS Agriculture",
        "BS Agricultural Engineering",
        "BS Agribusiness Management",
        "BS Food Technology"
    ]
};

let schedules = [];
let currentScheduleId = null;
let currentScheduleCourse = null;

// Load schedules from server
function loadSchedules() {
    const params = new URLSearchParams({
        college: document.getElementById('collegeFilter').value || '',
        course: document.getElementById('courseFilter').value || '',
        year_level: document.getElementById('yearLevelFilter').value || '',
        section: document.getElementById('sectionFilter').value || ''
    });

    console.log('🔍 Loading schedules...', params.toString());

    fetch(`{{ route('admin.schedules.index') }}?${params}`, {
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        }
    })
    .then(response => {
        console.log('📡 Response status:', response.status);
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        console.log('✅ Received data:', data);
        
        if (data.success) {
            schedules = data.data;
            console.log('📚 Schedules count:', schedules.length);
            console.log('📋 Schedules:', schedules);
            displaySchedules(schedules);
        } else {
            console.error('❌ Success was false');
            displaySchedules([]);
        }
    })
    .catch(error => {
        console.error('❌ Error loading schedules:', error);
        document.getElementById('schedulesList').innerHTML = `
            <div class="empty-state">
                <i class="bi bi-exclamation-triangle"></i>
                <p>Error loading schedules: ${error.message}</p>
                <button class="btn btn-primary" onclick="loadSchedules()">Retry</button>
            </div>
        `;
    });
}

// CREATE SECTION SCHEDULE
function openCreateSectionModal() {
    document.getElementById('sectionForm').reset();
    document.getElementById('sectionCourse').innerHTML = '<option value="">Select Course</option>';
    document.getElementById('sectionModal').classList.add('show');
}

function closeSectionModal() {
    document.getElementById('sectionModal').classList.remove('show');
}

function loadCoursesForSection() {
    const college = document.getElementById('sectionCollege').value;
    const courseSelect = document.getElementById('sectionCourse');
    courseSelect.innerHTML = '<option value="">Select Course</option>';
    
    if (courseOptions[college]) {
        courseOptions[college].forEach(c => {
            const option = document.createElement('option');
            option.value = c;
            option.text = c;
            courseSelect.appendChild(option);
        });
    }
}

document.getElementById('sectionForm').addEventListener('submit', function(e) {
    e.preventDefault();

    const submitBtn = this.querySelector('button[type="submit"]');
    const originalText = submitBtn.textContent;
    submitBtn.disabled = true;
    submitBtn.textContent = 'Creating...';

    const formData = {
        college: document.getElementById('sectionCollege').value,
        course: document.getElementById('sectionCourse').value,
        year_level: document.getElementById('sectionYearLevel').value,
        section: document.getElementById('sectionSection').value
    };

    console.log('📝 Creating schedule:', formData);

    fetch('{{ route("admin.schedules.store") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        },
        body: JSON.stringify(formData)
    })
    .then(response => {
        console.log('Response status:', response.status);
        return response.json();
    })
    .then(data => {
        console.log('Response data:', data);
        
        if (data.success) {
            closeSectionModal();
            alert(data.message);
            
            // Reload schedules after a short delay
            setTimeout(() => {
                loadSchedules();
            }, 300);
        } else {
            alert(data.message || 'Error creating schedule');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error creating schedule. Please try again.');
    })
    .finally(() => {
        submitBtn.disabled = false;
        submitBtn.textContent = originalText;
    });
});

// ADD/EDIT CLASS
function openAddClassModal(scheduleId) {
    currentScheduleId = scheduleId;
    const schedule = schedules.find(s => s.id === scheduleId);
    
    if (!schedule) {
        alert('Schedule not found!');
        return;
    }
    
    currentScheduleCourse = schedule.course;

    document.getElementById('classModalTitle').innerHTML = '<i class="bi bi-plus-circle"></i> Add Class';
    document.getElementById('classForm').reset();
    document.getElementById('editClassId').value = '';
    
    // UPDATED: Pass year_level to load subjects
    loadSubjectsForCourse(schedule.course, schedule.year_level);
    
    hideError();
    document.getElementById('classModal').classList.add('show');
}

function openEditClassModal(scheduleId, classId) {
    currentScheduleId = scheduleId;
    const schedule = schedules.find(s => s.id === scheduleId);
    
    if (!schedule) {
        alert('Schedule not found!');
        return;
    }
    
    const classData = schedule.classes.find(c => c.id === classId);
    
    if (!classData) {
        alert('Class not found!');
        return;
    }
    
    currentScheduleCourse = schedule.course;

    document.getElementById('classModalTitle').innerHTML = '<i class="bi bi-pencil"></i> Edit Class';
    document.getElementById('editClassId').value = classId;
    
    // UPDATED: Pass year_level to load subjects
    loadSubjectsForCourse(schedule.course, schedule.year_level, classData.subject);
    
    document.getElementById('classInstructor').value = classData.instructor;
    document.getElementById('classDay').value = classData.day;
    document.getElementById('classRoom').value = classData.room || '';
    
    // Fix: Extract only HH:MM from HH:MM:SS format
    document.getElementById('classStartTime').value = classData.start_time.substring(0, 5);
    document.getElementById('classEndTime').value = classData.end_time.substring(0, 5);
    
    hideError();
    document.getElementById('classModal').classList.add('show');
}

// UPDATED: Load subjects filtered by course AND year level
function loadSubjectsForCourse(course, yearLevel, selectedSubject = '') {
    const subjectSelect = document.getElementById('classSubject');
    subjectSelect.innerHTML = '<option value="">Loading subjects...</option>';

    fetch(`{{ route('admin.schedules.subjects') }}?course=${encodeURIComponent(course)}&year_level=${encodeURIComponent(yearLevel)}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                subjectSelect.innerHTML = '<option value="">Select Subject</option>';
                
                if (data.subjects.length === 0) {
                    subjectSelect.innerHTML = '<option value="">No subjects available for this year level</option>';
                } else {
                    data.subjects.forEach(subject => {
                        const option = document.createElement('option');
                        option.value = subject;
                        option.text = subject;
                        if (subject === selectedSubject) {
                            option.selected = true;
                        }
                        subjectSelect.appendChild(option);
                    });
                }
            }
        })
        .catch(error => {
            console.error('Error loading subjects:', error);
            subjectSelect.innerHTML = '<option value="">Error loading subjects</option>';
        });
}

function closeClassModal() {
    document.getElementById('classModal').classList.remove('show');
    currentScheduleId = null;
    currentScheduleCourse = null;
}

function showError(message) {
    const errorEl = document.getElementById('errorMessage');
    errorEl.textContent = message;
    errorEl.classList.add('show');
}

function hideError() {
    const errorEl = document.getElementById('errorMessage');
    errorEl.classList.remove('show');
}

document.getElementById('classForm').addEventListener('submit', function(e) {
    e.preventDefault();
    hideError();

    const editClassId = document.getElementById('editClassId').value;
    
    const formData = {
        subject: document.getElementById('classSubject').value,
        instructor: document.getElementById('classInstructor').value,
        day: document.getElementById('classDay').value,
        room: document.getElementById('classRoom').value,
        start_time: document.getElementById('classStartTime').value,
        end_time: document.getElementById('classEndTime').value
    };

    let url, method;
    if (editClassId) {
        url = `{{ url('admin/schedules') }}/${currentScheduleId}/classes/${editClassId}`;
        method = 'PUT';
    } else {
        url = `{{ url('admin/schedules') }}/${currentScheduleId}/classes`;
        method = 'POST';
    }

    console.log('Saving class:', method, url, formData);

    fetch(url, {
        method: method,
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        },
        body: JSON.stringify(formData)
    })
    .then(response => response.json())
    .then(data => {
        console.log('Class save response:', data);
        
        if (data.success) {
            closeClassModal();
            loadSchedules();
            alert(data.message);
        } else {
            showError(data.message || 'Error saving class');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showError('Error saving class. Please try again.');
    });
});

// DELETE FUNCTIONS
function deleteSchedule(id) {
    if (confirm('Are you sure you want to delete this entire schedule? All classes will be removed.')) {
        fetch(`{{ url('admin/schedules') }}/${id}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                loadSchedules();
                alert(data.message);
            } else {
                alert('Error deleting schedule');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error deleting schedule. Please try again.');
        });
    }
}

function deleteClass(scheduleId, classId) {
    if (confirm('Are you sure you want to delete this class?')) {
        fetch(`{{ url('admin/schedules') }}/${scheduleId}/classes/${classId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                loadSchedules();
                alert(data.message);
            } else {
                alert('Error deleting class');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error deleting class. Please try again.');
        });
    }
}

// DISPLAY & FILTER
function onCollegeChange() {
    const college = document.getElementById('collegeFilter').value;
    const courseFilter = document.getElementById('courseFilter');
    courseFilter.innerHTML = '<option value="">All Courses</option>';
    
    if (courseOptions[college]) {
        courseOptions[college].forEach(c => {
            const option = document.createElement('option');
            option.value = c;
            option.text = c;
            courseFilter.appendChild(option);
        });
    }
    
    filterSchedules();
}

function filterSchedules() {
    loadSchedules();
}

function displaySchedules(list) {
    const container = document.getElementById('schedulesList');

    console.log('📊 Displaying schedules:', list.length);

    if (!list || list.length === 0) {
        container.innerHTML = `
            <div class="empty-state">
                <i class="bi bi-inbox"></i>
                <p>No schedules found. Create a section schedule to get started!</p>
            </div>
        `;
        return;
    }

    container.innerHTML = list.map(schedule => {
        console.log('Rendering schedule:', schedule);
        const weeklyView = generateWeeklyCalendar(schedule);
        
        return `
            <div style="margin-bottom: 40px;">
                <div class="schedule-info-card">
                    <div>
                        <h3>${schedule.course} - ${schedule.year_level} - Section ${schedule.section}</h3>
                        <div class="info-details">
                            <span><i class="bi bi-bank"></i> ${schedule.college}</span>
                        </div>
                    </div>
                    <div class="schedule-actions">
                        <button class="btn-small btn-add-class" onclick="openAddClassModal(${schedule.id})">
                            <i class="bi bi-plus-circle"></i> Add Class
                        </button>
                        <button class="btn-small btn-delete" onclick="deleteSchedule(${schedule.id})">
                            <i class="bi bi-trash"></i> Delete
                        </button>
                    </div>
                </div>
                ${weeklyView}
            </div>
        `;
    }).join('');
}

function generateWeeklyCalendar(schedule) {
    const days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
    const timeSlots = generateTimeSlots();
    
    if (!schedule.classes || schedule.classes.length === 0) {
        return `
            <div class="weekly-calendar">
                <div class="empty-state">
                    <i class="bi bi-calendar-x"></i>
                    <p>No classes added yet. Click "Add Class" to start building the schedule.</p>
                </div>
            </div>
        `;
    }

    // Track which classes have been rendered to avoid duplicates
    const renderedClasses = new Set();

    let calendarHTML = `
        <div class="weekly-calendar">
            <div class="calendar-header">
                <div class="calendar-header-cell time-col">TIME</div>
                ${days.map(day => `<div class="calendar-header-cell">${day}</div>`).join('')}
            </div>
            <div class="calendar-body" style="position: relative;">
    `;

    timeSlots.forEach((slot, slotIndex) => {
        calendarHTML += `
            <div class="time-row" data-slot-index="${slotIndex}">
                <div class="time-cell">${slot.display}</div>
        `;

        days.forEach((day, dayIndex) => {
            const classesInSlot = schedule.classes.filter(cls => {
                if (cls.day !== day) return false;
                
                const classStart = timeToMinutes(cls.start_time);
                const classEnd = timeToMinutes(cls.end_time);
                const slotStart = slot.startMinutes;
                const slotEnd = slot.endMinutes;
                
                return (classStart < slotEnd && classEnd > slotStart);
            });

            calendarHTML += `<div class="day-cell" data-day="${day}" data-slot="${slotIndex}">`;
            
            classesInSlot.forEach(cls => {
                const classKey = `${day}-${cls.id}`;
                
                // Only render the class block in the slot where it starts
                if (timeToMinutes(cls.start_time) >= slot.startMinutes && 
                    timeToMinutes(cls.start_time) < slot.endMinutes &&
                    !renderedClasses.has(classKey)) {
                    
                    renderedClasses.add(classKey);
                    
                    // Calculate positioning
                    const classStart = timeToMinutes(cls.start_time);
                    const classEnd = timeToMinutes(cls.end_time);
                    const durationMinutes = classEnd - classStart;
                    
                    // Calculate offset within the starting slot
                    const slotStartMinutes = slot.startMinutes;
                    const minutesFromSlotStart = classStart - slotStartMinutes;
                    const topOffset = (minutesFromSlotStart / 30) * 40; // 40px per 30 minutes
                    
                    // Calculate total height
                    const heightInPixels = (durationMinutes / 30) * 40; // 40px per 30 minutes
                    
                    calendarHTML += `
                        <div class="class-block" style="height: ${heightInPixels}px; top: ${topOffset}px;">
                            <div class="class-block-title">${cls.subject}</div>
                            <div class="class-block-info">
                                <span><i class="bi bi-person"></i> ${cls.instructor}</span>
                                <span><i class="bi bi-door-open"></i> ${cls.room || 'TBA'}</span>
                            </div>
                            <div class="class-block-actions">
                                <button class="btn-icon" onclick="openEditClassModal(${schedule.id}, ${cls.id})" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <button class="btn-icon" onclick="deleteClass(${schedule.id}, ${cls.id})" title="Delete">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </div>
                    `;
                }
            });
            
            calendarHTML += `</div>`;
        });

        calendarHTML += `</div>`;
    });

    calendarHTML += `
            </div>
        </div>
    `;

    return calendarHTML;
}

// UPDATED: Fixed time slot generation to include 6:00 PM and adjusted height calculations
function generateTimeSlots() {
    const slots = [];
    const startHour = 7; // 7:00 AM
    const endHour = 18; // 6:00 PM
    
    for (let hour = startHour; hour <= endHour; hour++) {  // Changed < to <= to include 6:00 PM
        // Add :00 slot
        slots.push({
            display: formatTime12Hour(hour, 0),
            startMinutes: hour * 60,
            endMinutes: hour * 60 + 30
        });
        
        // Don't add :30 slot after 6:00 PM
        if (hour < endHour) {
            slots.push({
                display: formatTime12Hour(hour, 30),
                startMinutes: hour * 60 + 30,
                endMinutes: (hour + 1) * 60 
            });
        }
    }
    
    return slots;
}

function formatTime12Hour(hour, minutes = 0) {
    const timeStr = minutes === 0 ? ':00' : ':30';
    if (hour === 0) return '12' + timeStr + ' AM';
    if (hour === 12) return '12' + timeStr + ' PM';
    if (hour < 12) return `${hour}${timeStr} AM`;
    return `${hour - 12}${timeStr} PM`;
}

function timeToMinutes(timeStr) {
    const [hours, minutes] = timeStr.split(':').map(Number);
    return hours * 60 + minutes;
}

// UPDATED: Fixed height calculation to use 30px per slot instead of 40px
function generateWeeklyCalendar(schedule) {
    const days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
    const timeSlots = generateTimeSlots();
    
    if (!schedule.classes || schedule.classes.length === 0) {
        return `
            <div class="weekly-calendar">
                <div class="empty-state">
                    <i class="bi bi-calendar-x"></i>
                    <p>No classes added yet. Click "Add Class" to start building the schedule.</p>
                </div>
            </div>
        `;
    }

    const renderedClasses = new Set();

    let calendarHTML = `
        <div class="weekly-calendar">
            <div class="calendar-header">
                <div class="calendar-header-cell time-col">TIME</div>
                ${days.map(day => `<div class="calendar-header-cell">${day}</div>`).join('')}
            </div>
            <div class="calendar-body" style="position: relative;">
    `;

    timeSlots.forEach((slot, slotIndex) => {
        calendarHTML += `
            <div class="time-row" data-slot-index="${slotIndex}">
                <div class="time-cell">${slot.display}</div>
        `;

        days.forEach((day, dayIndex) => {
            const classesInSlot = schedule.classes.filter(cls => {
                if (cls.day !== day) return false;
                
                const classStart = timeToMinutes(cls.start_time);
                const classEnd = timeToMinutes(cls.end_time);
                const slotStart = slot.startMinutes;
                const slotEnd = slot.endMinutes;
                
                return (classStart < slotEnd && classEnd > slotStart);
            });

            calendarHTML += `<div class="day-cell" data-day="${day}" data-slot="${slotIndex}">`;
            
            classesInSlot.forEach(cls => {
                const classKey = `${day}-${cls.id}`;
                
                if (timeToMinutes(cls.start_time) >= slot.startMinutes && 
                    timeToMinutes(cls.start_time) < slot.endMinutes &&
                    !renderedClasses.has(classKey)) {
                    
                    renderedClasses.add(classKey);
                    
                    const classStart = timeToMinutes(cls.start_time);
                    const classEnd = timeToMinutes(cls.end_time);
                    const durationMinutes = classEnd - classStart;
                    
                    const slotStartMinutes = slot.startMinutes;
                    const minutesFromSlotStart = classStart - slotStartMinutes;
                    
                    // Calculate top position relative to the starting slot
                    const topOffset = (minutesFromSlotStart / 30) * 30;
                    
                    // Calculate height: each 30-minute block = 30px (slot height) + 1px (border)
                    // Subtract top offset and padding to align perfectly
                    const numSlots = Math.ceil(durationMinutes / 30);
                    const heightInPixels = (numSlots * 31) - 8; // 31px per slot (30+1 border), minus 8px for padding
                    
                    calendarHTML += `
                        <div class="class-block" style="height: ${heightInPixels}px; top: ${topOffset}px;">
                            <div class="class-block-title">${cls.subject}</div>
                            <div class="class-block-info">
                                <span><i class="bi bi-person"></i> ${cls.instructor}</span>
                                <span><i class="bi bi-clock"></i> ${cls.start_time.substring(0, 5)} - ${cls.end_time.substring(0, 5)}</span>
                                <span><i class="bi bi-door-open"></i> ${cls.room || 'TBA'}</span>
                            </div>
                            <div class="class-block-actions">
                                <button class="btn-icon" onclick="openEditClassModal(${schedule.id}, ${cls.id})" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <button class="btn-icon" onclick="deleteClass(${schedule.id}, ${cls.id})" title="Delete">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </div>
                    `;
                }
            });
            
            calendarHTML += `</div>`;
        });

        calendarHTML += `</div>`;
    });

    calendarHTML += `
            </div>
        </div>
    `;

    return calendarHTML;
}


// Initialize
document.addEventListener('DOMContentLoaded', function() {
    console.log('🚀 Page loaded, loading schedules...');
    loadSchedules();
});

</script>

@endsection