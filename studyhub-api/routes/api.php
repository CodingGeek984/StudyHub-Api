<?php 

use App\Http\Controllers\SignupController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\LessonController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\ProgressController;
use App\Http\Controllers\StatsController;

// Signup
Route::post('/signup', [SignupController::class, 'store']);
Route::get('/signup', [SignupController::class, 'index']);
Route::post('/signup/{id}/approve', [SignupController::class, 'approve']);
Route::post('/signup/{id}/reject', [SignupController::class, 'reject']);

// Courses
Route::get('/courses', [CourseController::class, 'index']);
Route::post('/courses', [CourseController::class, 'store']);
Route::get('/courses/{id}', [CourseController::class, 'show']);

// Lessons
Route::get('/lessons', [LessonController::class, 'index']);
Route::post('/lessons', [LessonController::class, 'store']);
Route::get('/lessons/{id}', [LessonController::class, 'show']);

// Students
Route::get('/students', [StudentController::class, 'index']);
Route::post('/students', [StudentController::class, 'store']);

// Progress
Route::get('/progress', [ProgressController::class, 'index']);
Route::post('/progress', [ProgressController::class, 'store']);

// Stats
Route::get('/stats', [StatsController::class, 'index']);
