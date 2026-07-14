<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\CourseController as AdminCourseController;
use App\Http\Controllers\Admin\RegistrationController;
use App\Http\Controllers\Student\CourseController as StudentCourseController;

// ──────────────────────────────────────────────────────────
// ADMIN ROUTES
// ──────────────────────────────────────────────────────────
Route::prefix('admin')->name('admin.')->group(function () {

    // Guest-only: login
    Route::middleware('guest:admin')->group(function () {
        Route::get('login', [AuthController::class, 'showLoginForm'])->name('login');
        Route::post('login', [AuthController::class, 'login'])->name('login.submit');
    });

    // Protected admin routes
    Route::middleware('auth:admin')->group(function () {
        Route::post('logout', [AuthController::class, 'logout'])->name('logout');

        // Dashboard
        Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/', fn() => redirect()->route('admin.dashboard'));

        // Students CRUD
        Route::resource('students', StudentController::class);

        // Courses CRUD
        Route::resource('courses', AdminCourseController::class);

        // Registrations
        Route::get('registrations', [RegistrationController::class, 'index'])->name('registrations.index');
        Route::patch('registrations/{registration}', [RegistrationController::class, 'update'])->name('registrations.update');
        Route::get('registrations/export', [RegistrationController::class, 'export'])->name('registrations.export');
    });
});

// ──────────────────────────────────────────────────────────
// STUDENT ROUTES
// ──────────────────────────────────────────────────────────
Route::prefix('student')->name('student.')->middleware(['auth'])->group(function () {

    // Course browsing
    Route::get('courses', [StudentCourseController::class, 'index'])->name('courses.index');
    Route::get('courses/{course}', [StudentCourseController::class, 'show'])->name('courses.show');

    // Registration actions
    Route::post('courses/{course}/register', [StudentCourseController::class, 'register'])->name('courses.register');
    Route::patch('courses/{course}/drop', [StudentCourseController::class, 'drop'])->name('courses.drop');

    // My registrations & summary
    Route::get('registrations', [StudentCourseController::class, 'myRegistrations'])->name('registrations.index');
    Route::get('summary', [StudentCourseController::class, 'summary'])->name('summary');
});

// ──────────────────────────────────────────────────────────
// ROOT REDIRECT
// ──────────────────────────────────────────────────────────
Route::get('/', fn() => redirect()->route('admin.login'));
