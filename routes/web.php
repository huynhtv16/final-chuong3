<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\LessonController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\DashboardController;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::resource('courses', CourseController::class);
Route::get('courses/{id}/restore', [CourseController::class, 'restore'])->name('courses.restore');

Route::resource('courses.lessons', LessonController::class);

Route::resource('enrollments', EnrollmentController::class);
Route::get('courses/{course}/enrollments', [EnrollmentController::class, 'index'])->name('courses.enrollments.index');
