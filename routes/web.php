<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\ClassController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;


Route::get('/', function () {
    return view('welcome');
});

// Dashboard per role
// Admin
Route::prefix('admin')->middleware(['auth','role:admin']) -> group(function(){
    // Dashboard admin
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('admin.dashboard');

    // Import PDF Students
    Route::get('/students/export-pdf', [StudentController::class,'exportPdf'])
        ->name('students.export-pdf');
    // Halaman Students
    Route::resource('students', StudentController::class);


    // Import PDF Classes
    Route::get('/classes/export-pdf', [ClassController::class,'exportPdf'])
        ->name('classes.export-pdf');
    // Halaman Classes
    Route::resource('classes', ClassController::class);


    // Import PDF Teachers
    Route::get('/teachers/export-pdf', [TeacherController::class,'exportPdf'])
        ->name('teachers.export-pdf');
    // Halaman Teachers
    Route::resource('teachers', TeacherController::class);


    // Import PDF Subjects
    Route::get('/subjects/export-pdf', [SubjectController::class,'exportPdf'])
        ->name('subjects.export-pdf');
    // Halaman Subjects
    Route::resource('subjects', SubjectController::class);
});



// Teachers
Route::prefix('teacher')->middleware(['auth','role:teacher']) -> group(function(){
    // Dashboard Teacher
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('teacher.dashboard');

    //Read Only 
    Route::get('/students', [StudentController::class, 'index'])
        ->name('teacher.students.index');
    Route::get('/classes', [ClassController::class, 'index'])
        ->name('teacher.classes.index');
    Route::get('/subjects', [SubjectController::class, 'index'])
        ->name('teacher.subjects.index');
    //Teacher Profile
    Route::get('/teacherprofile', [TeacherController::class, 'TeacherProfile'])
        ->name('teacher.profile');

});



//Students
Route::middleware(['auth','role:student']) -> group(function(){
    // Dashboard
    Route::get('/student/dashboard', [DashboardController::class, 'index'])
        ->name('student.dashboard');

    //Student Profile
    Route::get('/studentprofile', [StudentController::class, 'StudentProfile'])
        ->name('student.profile');

});



// Logout
Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->name('logout');




// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
