<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\StudentController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\ClassController;
use App\Http\Controllers\Api\SubjectController;
use App\Http\Controllers\Api\TeacherController;
use Illuminate\Support\Facades\Route;

// Public Routes (Tidak Perlu Token)
Route::prefix('auth')->group (function() {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login',    [AuthController::class, 'login']);
});

// Protected Routes (Butuh JWT Token)
Route::middleware('auth:api')->group(function () {

    // Auth Routes
    Route::prefix('auth')->group(function () {
        Route::post('/logout',  [AuthController::class, 'logout']);
        Route::post('/refresh', [AuthController::class, 'refresh']);
        Route::get('/me',       [AuthController::class, 'me']);
    });


    // Routes admin
    Route::prefix('admin')->middleware('role.api:admin')->group(function () {
        Route::get('/users', [UserController::class, 'index']);
        Route::patch('/users/{id}/role', [UserController::class, 'updateRole']);

        Route::apiResource('students', StudentController::class)->except(['show']);
        Route::apiResource('classes', ClassController::class)->except(['show']);
        Route::apiResource('subjects', SubjectController::class)->except(['show']);
        Route::apiResource('teachers', TeacherController::class)->except(['show']);
    });

    // Routes teacher
    Route::prefix('teacher')->middleware('role.api:teacher')->group(function () {
        Route::get('/students', [StudentController::class, 'index']);
        Route::get('/classes',  [ClassController::class, 'index']);
        Route::get('/subjects', [SubjectController::class, 'index']);
        Route::get('/profile',  [TeacherController::class, 'TeacherProfile']);
    });

    // Routes student
    Route::prefix('student')->middleware('role.api:student')->group(function () {
        Route::get('/profile',  [StudentController::class, 'StudentProfile']);
    });

});

