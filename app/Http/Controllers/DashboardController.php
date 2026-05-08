<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\Classes;
use App\Models\Subject;
use ArielMejiaDev\LarapexCharts\LarapexChart;

class DashboardController extends Controller
{
    public function index(){
    $totalStudents = Student::where('archived', 0)->count();
    $totalTeachers = Teacher::where('archived', 0)->count();
    $totalClasses  = Classes::where('archived', 0)->count();
    $totalSubjects = Subject::where('archived', 0)->count();

    // Jumlah Siswa per Kelas
    $classes = Classes::withCount(['students' => function($q){
            $q->where('archived', 0);
    }])
    ->where('archived', 0) 
    ->get();

    $classNames = $classes->pluck('class_name');
    $studentCounts = $classes->pluck('students_count');

    $chartSiswa = (new LarapexChart)->barChart()
        ->setTitle('Jumlah Siswa per Kelas')
        ->addData($studentCounts->toArray(), 'Siswa')
        ->setXAxis($classNames->toArray())
        ->setColors(['#612D53']);

    // Jumlah Guru per Subject

    $subjects = Subject::withCount(['teachers' => function($q){
            $q->where('archived', 0);
    }])
    ->where('archived', 0) 
    ->get();

    $subjectNames = $subjects->pluck('subject_name');
    $teacherCounts = $subjects->pluck('teachers_count');

    $chartGuru = (new LarapexChart)->barChart()
        ->setTitle('Jumlah Guru per Subject')
        ->addData($teacherCounts->toArray(), 'Guru')
        ->setXAxis($subjectNames->toArray())
        ->setColors(['#007E6E']);


    return view('admin.dashboard', compact(
        'totalStudents',
        'totalTeachers',
        'totalClasses',
        'totalSubjects',
        'chartSiswa',
        'chartGuru'
    ));
    }
}
