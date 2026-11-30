<?php

use App\Http\Controllers\CourseController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::resource('courses', CourseController::class);

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


// --- JIREH ROUTES: ENROLLMENTS & AUDIT LOGS ---
Route::middleware('auth')->group(function () {
    Route::get('/enrollments', [\App\Http\Controllers\EnrollmentController::class, 'index'])->name('enrollments.index');
    Route::get('/enrollments/create', [\App\Http\Controllers\EnrollmentController::class, 'create'])->name('enrollments.create');
    Route::post('/enrollments/add-course', [\App\Http\Controllers\EnrollmentController::class, 'addCourse'])->name('enrollments.add-course');
    Route::delete('/enrollments/items/{item}', [\App\Http\Controllers\EnrollmentController::class, 'removeCourse'])->name('enrollments.remove-course');
    Route::post('/enrollments/{enrollment}/submit', [\App\Http\Controllers\EnrollmentController::class, 'submit'])->name('enrollments.submit');

    Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {
        Route::get('/enrollments', [\App\Http\Controllers\Admin\EnrollmentApprovalController::class, 'index'])->name('enrollments.index');
        Route::post('/enrollments/{enrollment}/approve', [\App\Http\Controllers\Admin\EnrollmentApprovalController::class, 'approve'])->name('enrollments.approve');
        Route::post('/enrollments/{enrollment}/cancel', [\App\Http\Controllers\Admin\EnrollmentApprovalController::class, 'cancel'])->name('enrollments.cancel');
        Route::get('/audit-logs', [\App\Http\Controllers\Admin\AuditLogController::class, 'index'])->name('audit-logs.index');
        Route::get('/reports', [\App\Http\Controllers\Admin\ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/cor/{enrollment}', [\App\Http\Controllers\Admin\ReportController::class, 'cor'])->name('reports.cor');
    });
});

// --- FAITH ROUTES: USER MANAGEMENT ---
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/users', [\App\Http\Controllers\Admin\UserController::class, 'index'])->name('users.index');

    Route::patch('/users/{user}/activate', [\App\Http\Controllers\Admin\UserController::class, 'activate'])->name('users.activate');

    Route::patch('/users/{user}/deactivate', [\App\Http\Controllers\Admin\UserController::class, 'deactivate'])->name('users.deactivate');

    Route::get('/users/{user}/edit', [\App\Http\Controllers\Admin\UserController::class, 'edit'])
    ->name('users.edit');

    Route::patch('/users/{user}', [\App\Http\Controllers\Admin\UserController::class, 'update'])
    ->name('users.update');

    });

require __DIR__.'/auth.php';

