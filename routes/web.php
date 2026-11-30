<?php

use App\Http\Controllers\Admin\AuditLogController;
use App\Http\Controllers\Admin\EnrollmentApprovalController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', DashboardController::class)
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::resource('courses', CourseController::class);

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// --- JIREH ROUTES: ENROLLMENTS & AUDIT LOGS ---
Route::middleware('auth')->group(function () {
    Route::get('/enrollments', [EnrollmentController::class, 'index'])->name('enrollments.index');
    Route::get('/enrollments/create', [EnrollmentController::class, 'create'])->name('enrollments.create');
    Route::post('/enrollments/add-course', [EnrollmentController::class, 'addCourse'])->name('enrollments.add-course');
    Route::delete('/enrollments/items/{item}', [EnrollmentController::class, 'removeCourse'])->name('enrollments.remove-course');
    Route::post('/enrollments/{enrollment}/submit', [EnrollmentController::class, 'submit'])->name('enrollments.submit');
    Route::get('/enrollments/{enrollment}/cor', [EnrollmentController::class, 'cor'])->name('enrollments.cor');

    Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {
        Route::get('/enrollments', [EnrollmentApprovalController::class, 'index'])->name('enrollments.index');
        Route::post('/enrollments/{enrollment}/approve', [EnrollmentApprovalController::class, 'approve'])->name('enrollments.approve');
        Route::post('/enrollments/{enrollment}/cancel', [EnrollmentApprovalController::class, 'cancel'])->name('enrollments.cancel');
        Route::get('/audit-logs', [AuditLogController::class, 'index'])->name('audit-logs.index');
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/cor/{enrollment}', [ReportController::class, 'cor'])->name('reports.cor');
        Route::get('/users/{user}/requirements', [UserController::class, 'requirements'])->name('users.requirements');
        Route::put('/users/{user}/requirements', [UserController::class, 'updateRequirements'])->name('users.requirements.update');
    });
});

// --- FAITH ROUTES: USER MANAGEMENT ---
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/users', [UserController::class, 'index'])->name('users.index');

    Route::patch('/users/{user}/activate', [UserController::class, 'activate'])->name('users.activate');

    Route::patch('/users/{user}/deactivate', [UserController::class, 'deactivate'])->name('users.deactivate');

    Route::get('/users/{user}/edit', [UserController::class, 'edit'])
        ->name('users.edit');

    Route::patch('/users/{user}', [UserController::class, 'update'])
        ->name('users.update');

});

require __DIR__.'/auth.php';
