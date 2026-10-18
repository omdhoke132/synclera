<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminAccountManagementController;
use App\Http\Controllers\AttendanceCorrectionController;
use App\Http\Controllers\CorrectionReviewController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FacultyDashboardController;
use App\Http\Controllers\FacultyManagementController;
use App\Http\Controllers\ReportsController;
use App\Http\Controllers\SessionsController;
use App\Http\Controllers\SubjectManagementController;
use App\Http\Controllers\StudentDashboardController;
use App\Http\Controllers\StudentsController;
use App\Http\Controllers\StudentManagementController;
use App\Http\Middleware\EnsureUserHasRole;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check() ? redirect()->route('dashboard') : redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])->middleware('throttle:6,1')->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');

    // Admin accounts can only be managed by an authenticated administrator.
    Route::middleware(EnsureUserHasRole::class . ':admin')->prefix('admin/administrators')->name('admin.administrators.')->group(function () {
        Route::get('/', [AdminAccountManagementController::class, 'index'])->name('index');
        Route::get('/create', [AdminAccountManagementController::class, 'create'])->name('create');
        Route::post('/', [AdminAccountManagementController::class, 'store'])->name('store');
        Route::get('/{administrator}/edit', [AdminAccountManagementController::class, 'edit'])->whereNumber('administrator')->name('edit');
        Route::put('/{administrator}', [AdminAccountManagementController::class, 'update'])->whereNumber('administrator')->name('update');
        Route::patch('/{administrator}/status', [AdminAccountManagementController::class, 'toggleStatus'])->whereNumber('administrator')->name('status');
    });


    Route::get('/dashboard', function () {
        return match (auth()->user()->role) {
            'admin' => redirect()->route('admin.dashboard'),
            'faculty' => redirect()->route('faculty.dashboard'),
            'student' => redirect()->route('student.dashboard'),
            default => abort(403, 'Your account has no valid role assigned.'),
        };
    })->name('dashboard');

    Route::get('/admin/dashboard', [DashboardController::class, 'index'])
        ->middleware(EnsureUserHasRole::class . ':admin')->name('admin.dashboard');

    Route::get('/faculty/dashboard', [FacultyDashboardController::class, 'index'])
        ->middleware(EnsureUserHasRole::class . ':faculty,admin')->name('faculty.dashboard');

    Route::get('/student/dashboard', [StudentDashboardController::class, 'index'])
        ->middleware(EnsureUserHasRole::class . ':student')->name('student.dashboard');

    Route::middleware(EnsureUserHasRole::class . ':student')->prefix('student/corrections')->name('student.corrections.')->group(function () {
        Route::get('/', [AttendanceCorrectionController::class, 'index'])->name('index');
        Route::get('/{attendanceRecord}/create', [AttendanceCorrectionController::class, 'create'])->whereNumber('attendanceRecord')->name('create');
        Route::post('/{attendanceRecord}', [AttendanceCorrectionController::class, 'store'])->whereNumber('attendanceRecord')->name('store');
    });
    Route::middleware(EnsureUserHasRole::class . ':admin,faculty')->prefix('correction-requests')->name('corrections.')->group(function () {
        Route::get('/', [CorrectionReviewController::class, 'index'])->name('index');
        Route::patch('/{correctionRequest}', [CorrectionReviewController::class, 'update'])->whereNumber('correctionRequest')->name('update');
    });

    Route::middleware(EnsureUserHasRole::class . ':admin,faculty')->group(function () {
        Route::get('/sessions/create', [SessionsController::class, 'create'])->middleware(EnsureUserHasRole::class . ':admin,faculty')->name('sessions.create');
        Route::post('/sessions', [SessionsController::class, 'store'])->middleware(EnsureUserHasRole::class . ':admin,faculty')->name('sessions.store');
        Route::get('/sessions', [SessionsController::class, 'index'])->name('sessions.index');
        Route::get('/sessions/{classSession}/attendance', [SessionsController::class, 'attendance'])->name('sessions.attendance');
        Route::put('/sessions/{classSession}/attendance', [SessionsController::class, 'updateAttendance'])->name('sessions.attendance.update');
        Route::get('/students', [StudentsController::class, 'index'])->name('students.index');
        Route::get('/reports/export', [ReportsController::class, 'export'])->name('reports.export');
        Route::get('/reports', [ReportsController::class, 'index'])->name('reports.index');

        Route::middleware(EnsureUserHasRole::class . ':admin,faculty')->group(function () {
            Route::get('/subjects', [SubjectManagementController::class, 'index'])->name('subjects.manage.index');
            Route::get('/subjects/create', [SubjectManagementController::class, 'create'])->name('subjects.manage.create');
            Route::post('/subjects', [SubjectManagementController::class, 'store'])->name('subjects.manage.store');
            Route::get('/subjects/{subject}/edit', [SubjectManagementController::class, 'edit'])->whereNumber('subject')->name('subjects.manage.edit');
            Route::put('/subjects/{subject}', [SubjectManagementController::class, 'update'])->whereNumber('subject')->name('subjects.manage.update');
            Route::patch('/subjects/{subject}/status', [SubjectManagementController::class, 'toggleStatus'])->whereNumber('subject')->middleware(EnsureUserHasRole::class . ':admin')->name('subjects.manage.status');
        });

        Route::middleware(EnsureUserHasRole::class . ':admin')->prefix('admin/faculty')->name('admin.faculty.')->group(function () {
            Route::get('/', [FacultyManagementController::class, 'index'])->name('index');
            Route::get('/create', [FacultyManagementController::class, 'create'])->name('create');
            Route::post('/', [FacultyManagementController::class, 'store'])->name('store');
            Route::get('/{faculty}/edit', [FacultyManagementController::class, 'edit'])->whereNumber('faculty')->name('edit');
            Route::put('/{faculty}', [FacultyManagementController::class, 'update'])->whereNumber('faculty')->name('update');
            Route::patch('/{faculty}/status', [FacultyManagementController::class, 'toggleStatus'])->whereNumber('faculty')->name('status');
        });

        Route::middleware(EnsureUserHasRole::class . ':admin')->prefix('admin/faculty')->name('admin.faculty.')->group(function () {
            Route::get('/', [FacultyManagementController::class, 'index'])->name('index');
            Route::get('/create', [FacultyManagementController::class, 'create'])->name('create');
            Route::post('/', [FacultyManagementController::class, 'store'])->name('store');
            Route::get('/{faculty}/edit', [FacultyManagementController::class, 'edit'])->whereNumber('faculty')->name('edit');
            Route::put('/{faculty}', [FacultyManagementController::class, 'update'])->whereNumber('faculty')->name('update');
            Route::patch('/{faculty}/status', [FacultyManagementController::class, 'toggleStatus'])->whereNumber('faculty')->name('status');
        });

        Route::middleware(EnsureUserHasRole::class . ':admin')->prefix('admin/students')->name('admin.students.')->group(function () {
            Route::get('/{student}', [StudentManagementController::class, 'show'])->whereNumber('student')->name('show');
            Route::get('/', [StudentManagementController::class, 'index'])->name('index');
            Route::get('/create', [StudentManagementController::class, 'create'])->name('create');
            Route::post('/', [StudentManagementController::class, 'store'])->name('store');
            Route::get('/{student}/edit', [StudentManagementController::class, 'edit'])->whereNumber('student')->name('edit');
            Route::put('/{student}', [StudentManagementController::class, 'update'])->whereNumber('student')->name('update');
            Route::patch('/{student}/status', [StudentManagementController::class, 'toggleStatus'])->whereNumber('student')->name('status');
        });
    });
});
