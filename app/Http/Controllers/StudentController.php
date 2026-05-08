<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Classes;
use App\Models\User;
use App\Models\Subject;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class StudentController extends Controller
{
    use ValidatesRequests;

    public function index()
    {
        $students = Student::with(['user','classRoom','subjects'])
            ->where('archived', 0)
            ->get();
        return view('students.index', compact('students'));
    }

    public function create()
    {
        if (auth()->user()->role !== 'admin') {
        abort(403);
        }

        $subjects = Subject::where('archived', 0)->get();
        $classes = Classes::where('archived', 0)->get();
        return view('students.add', compact('classes', 'subjects'));
    }


    public function store(Request $request)
    {

        if (auth()->user()->role !== 'admin') {
        abort(403);
        }

        $message = [
            'required' => ':attribute wajib diisi',
        ];

        //Validasi form input
        $request->validate([
            'name'             => 'required|string|max:255',
            'email'            => 'required|email|unique:tbl_users,email',
            'password'         => 'required|string|min:6',
            'class_id'         => 'required|exists:tbl_classes,id',
            'student_number'   => 'required|string|unique:tbl_students,student_number',
            'gender'           => 'required|in:male,female',
            'date_of_birth'    => 'nullable|date',
            'photo'            => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'subjects'         => 'nullable|array',
            'subjects.*'       => 'exists:tbl_subjects,id' 
        ], $message);

        //Upload gambar
       if ($request->hasFile('photo')) {
            $photo = $request->file('photo');
            $photoName = $photo->hashName();
            $photo->storeAs('photos/students', $photoName, 'public');
        } else {
             $photoName = null;
        }

        //Buat user
        $user = User::create([
            'name' => $request->name, 
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'student',
        ]);

        //Buat student
        $student = Student::create([
            'user_id'       => $user->id,
            'class_id'      => $request->class_id,
            'name'          => $request->name, 
            'student_number'=> $request->student_number,
            'gender'        => $request->gender,
            'date_of_birth' => $request->date_of_birth,
            'photo'         => $photoName,
            'archived'      => 0
        ]);

        // Menyimpan subject
        if ($request->has('subjects')) {
            $student->subjects()->sync($request->subjects);
        }


        return redirect()->route('students.index')
            ->with('success', 'Student created successfully.');
    }

    public function edit($id)
    {
        if (auth()->user()->role !== 'admin') {
        abort(403);
        }

        $student = Student::with('subjects')->findOrFail($id);
        $classes = Classes::where('archived', 0)->get();
        $subjects = Subject::where('archived', 0)->get();

        return view('students.edit', compact('student', 'classes', 'subjects'));
    }

 
    public function update(Request $request, $id)
    {
        if (auth()->user()->role !== 'admin') {
        abort(403);
        }

        //Mencari siswa
        $student = Student::findOrFail($id);

        // Validasi
        $request->validate([
            'name'             => 'required|string|max:255',
            'email'            => 'required|email|unique:tbl_users,email,' . $student->user->id,
            'password'         => 'nullable|string|min:6',
            'class_id'         => 'required|exists:tbl_classes,id',
            'student_number'   => 'required|string|unique:tbl_students,student_number,' . $id,
            'gender'           => 'required|in:male,female',
            'date_of_birth'    => 'nullable|date',
            'photo'            => 'nullable|image|mimes:jpeg,png,jpg|max:2048', 
            'subjects'         => 'nullable|array',
            'subjects.*'       => 'exists:tbl_subjects,id',
        ]);

        //Handle gambar
        if ($request->hasFile('photo')) {
            // hapus gambar lama
            if ($student->photo) {
                Storage::delete('public/photos/students/' . $student->photo);
            }
            // upload baru
            $photo = $request->file('photo');
            $photoName = $photo->hashName();
            $photo->storeAs('photos/students', $photoName, 'public');
        } else {
            $photoName = $student->photo;
        }

        //Update user
        $userData = [
            'name'  => $request->name,
            'email' => $request->email,
        ];
        if ($request->filled('password')) {
            $userData['password'] = Hash::make($request->password);
        }
        $student->user->update($userData);

        //Update student
        $student->update([
            'class_id'       => $request->class_id,
            'name'           => $request->name,
            'student_number' => $request->student_number,
            'gender'         => $request->gender,
            'date_of_birth'  => $request->date_of_birth,
            'photo'          => $photoName,
        ]);

        // update subject
        if ($request->has('subjects')) {
            $student->subjects()->sync($request->subjects);
        } else {
            $student->subjects()->sync([]);
        }


        return redirect()->route('students.index')
            ->with('success', 'Student updated successfully.');
    }

    public function destroy($id)
    {
        if (auth()->user()->role !== 'admin') {
        abort(403);
        }

        $student = Student::findOrFail($id);

        // Arsipkan 
        $student->update(['archived' => 1]);
        $student->user->update(['archived' => 1]);

        return redirect()->route('students.index')
            ->with('success', 'student deleted successfully.');
    }

    public function show($id)
    {
        abort(404);
    }


    public function exportPdf()
    {
        $students = Student::with(['user','classRoom', 'subjects'])
            ->where('archived', 0)
            ->get();

        $pdf = Pdf::loadView('students.pdf', compact('students'));
        return $pdf->stream('data-siswa.pdf');
    }

    public function StudentProfile()
    {
        $student = Student::with(['user','classRoom', 'subjects'])
            ->where('user_id', auth()->id())
            ->first();

        return view('students.profile', compact('student'));
    }
}
