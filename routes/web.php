<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\FeeController;
use App\Http\Controllers\GradeController;
use App\Http\Controllers\AdminController;

/*
|--------------------------------------------------------------------------
| Web Routes — School Information System
|--------------------------------------------------------------------------
*/

// Dashboard
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// Students CRUD
Route::resource('students', StudentController::class);

// Enrollment
Route::resource('enrollment', EnrollmentController::class)->only(['index','show']);

// Fees & Payments
Route::resource('fees', FeeController::class)->only(['index','create','store']);

// Grades
Route::resource('grades', GradeController::class)->only(['index','edit','update']);

// Admin
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('index');
});
