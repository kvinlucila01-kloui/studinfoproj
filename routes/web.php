<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\StudentsController;
use App\Http\Controllers\Admin\CourseController;
use App\Http\Controllers\Admin\ScheduleController;
use App\Http\Controllers\StudentScheduleController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Api\AddressController;
use App\Http\Controllers\Student\DashboardsController;
use App\Http\Controllers\Student\SubjectController;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES
|--------------------------------------------------------------------------
*/

Route::get('/', [LoginController::class, 'showLoginForm']);
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.submit');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/api/address/zip-code', [AddressController::class, 'getZipCode'])->name('api.zip-code');

/*
|--------------------------------------------------------------------------
| ADMIN ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/home', [DashboardController::class, 'index'])->name('home');

    // Course Management Routes
    Route::get('/courses', [CourseController::class, 'index'])->name('courses');
    Route::get('/courses/statistics', [CourseController::class, 'getStatistics'])->name('courses.statistics');
    Route::get('/courses/search', [CourseController::class, 'search'])->name('courses.search');
    
    // Student Management within Courses
    Route::post('/courses/students/{id}/update-section', [CourseController::class, 'updateSection'])->name('courses.students.update-section');
    Route::post('/courses/students/{id}/update-status', [CourseController::class, 'updateStatus'])->name('courses.students.update-status');
    
    Route::get('/courses/{college}', [CourseController::class, 'show'])->name('courses.show');

    // Students CRUD
    Route::get('/students', [StudentsController::class, 'index'])->name('students');
    Route::get('/students/create', [StudentsController::class, 'create'])->name('students.create');
    Route::post('/students/store', [StudentsController::class, 'store'])->name('students.store');
    Route::get('/students/{id}/edit', [StudentsController::class, 'edit'])->name('students.edit');
    Route::put('/students/{id}', [StudentsController::class, 'update'])->name('students.update');
    Route::delete('/students/{id}', [StudentsController::class, 'destroy'])->name('students.destroy');

    // Schedule Routes
    Route::prefix('schedules')->name('schedules.')->group(function () {
        Route::get('/', [ScheduleController::class, 'index'])->name('index');
        Route::post('/', [ScheduleController::class, 'store'])->name('store');
        Route::delete('/{id}', [ScheduleController::class, 'destroy'])->name('destroy');
        
        Route::get('/subjects', [ScheduleController::class, 'getSubjects'])->name('subjects');
        
        Route::post('/{scheduleId}/classes', [ScheduleController::class, 'storeClass'])->name('classes.store');
        Route::put('/{scheduleId}/classes/{classId}', [ScheduleController::class, 'updateClass'])->name('classes.update');
        Route::delete('/{scheduleId}/classes/{classId}', [ScheduleController::class, 'destroyClass'])->name('classes.destroy');
        
        Route::resource('students', StudentsController::class);
    });

    // Admin pages
    Route::view('/schedule', 'admin.nav.schedule')->name('schedule');
});

/*
|--------------------------------------------------------------------------
| STUDENT ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->prefix('student')->name('student.')->group(function () {
    // Main Pages
    Route::get('/home', [DashboardsController::class, 'index'])->name('home');
    Route::get('/subjects', [SubjectController::class, 'index'])->name('subjects');
    Route::get('/schedule', [StudentScheduleController::class, 'index'])->name('schedule');
    Route::view('/courses', 'nav.courses')->name('courses');

    // Student Profile
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::put('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
});

/*
|--------------------------------------------------------------------------
| STUDENT API ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->prefix('api/student')->name('api.student.')->group(function () {
    Route::get('/schedule/today', [DashboardsController::class, 'getTodaySchedule'])->name('schedule.today');
    Route::get('/events/upcoming', [DashboardsController::class, 'getUpcomingEvents'])->name('events.upcoming');
    Route::get('/weather', [DashboardsController::class, 'getWeather'])->name('weather');
});