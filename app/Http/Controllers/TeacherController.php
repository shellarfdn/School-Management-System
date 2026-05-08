<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class TeacherController extends Controller
{
    use ValidatesRequests;

    public function index()
    {
        $teachers = Teacher::with(['user','subject'])
            ->where('archived', 0)
            ->get();
        return view('teachers.index', compact('teachers'));
    }

    public function create()
    {
        if (auth()->user()->role !== 'admin') {
        abort(403);
        }

        $subjects = Subject::where('archived', 0)->get();
        return view('teachers.add', compact('subjects'));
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
            'subject_id'       => 'required|exists:tbl_subjects,id',
            'employee_number'  => 'required|string|unique:tbl_teachers,employee_number',
            'gender'           => 'required|in:male,female',
            'photo'            => 'nullable|image|mimes:jpeg,png,jpg|max:2048',  
        ], $message);

        //Upload gambar
       if ($request->hasFile('photo')) {
            $photo = $request->file('photo');
            $photoName = $photo->hashName();
            $photo->storeAs('photos/teachers', $photoName, 'public');
        } else {
             $photoName = null;
        }

        //Buat user
        $user = User::create([
            'name' => $request->name, 
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'teacher',
        ]);

        //Buat teacher
        Teacher::create([
            'user_id'       => $user->id,
            'subject_id'    => $request->subject_id,
            'name'          => $request->name, 
            'employee_number'=> $request->employee_number,
            'gender'        => $request->gender,
            'photo'         => $photoName,
            'archived'      => 0
        ]);


        return redirect()->route('teachers.index')
            ->with('success', 'Teacher created successfully.');
    }

    public function edit($id)
    {
        if (auth()->user()->role !== 'admin') {
        abort(403);
        }

        $teacher = Teacher::findOrFail($id);
        $subjects = Subject::where('archived', 0)->get();

        return view('teachers.edit', ['teacher' => $teacher, 'subjects' => $subjects]);
    }

 
    public function update(Request $request, $id)
    {
        if (auth()->user()->role !== 'admin') {
        abort(403);
        }

        //Mencari guru
        $teacher = Teacher::findOrFail($id);

        // Validasi
        $request->validate([
            'name'             => 'required|string|max:255',
            'email'            => 'required|email|unique:tbl_users,email,' . $teacher->user->id,
            'password'         => 'nullable|string|min:6',
            'subject_id'       => 'required|exists:tbl_subjects,id',
            'employee_number'  => 'required|string|unique:tbl_teachers,employee_number,' . $id,
            'gender'           => 'required|in:male,female',
            'photo'            => 'nullable|image|mimes:jpeg,png,jpg|max:2048',  
        ]);

        //Handle gambar
        if ($request->hasFile('photo')) {
            // hapus gambar lama
            if ($teacher->photo) {
                Storage::delete('public/photos/teachers/' . $teacher->photo);
            }
            // upload baru
            $photo = $request->file('photo');
            $photoName = $photo->hashName();
            $photo->storeAs('photos/teachers', $photoName, 'public');
        } else {
            $photoName = $teacher->photo;
        }

        //Update user
        $userData = [
            'name'  => $request->name,
            'email' => $request->email,
        ];
        if ($request->filled('password')) {
            $userData['password'] = Hash::make($request->password);
        }


        $teacher->user->update($userData);

        //Update teacher
        $teacher->update([
            'subject_id'     => $request->subject_id,
            'name'           => $request->name,
            'employee_number'=> $request->employee_number,
            'gender'         => $request->gender,
            'photo'          => $photoName,
        ]);

        return redirect()->route('teachers.index')
            ->with('success', 'Teacher updated successfully.');
    }

    public function destroy($id)
    {
        if (auth()->user()->role !== 'admin') {
        abort(403);
        }
        
        $teacher = Teacher::findOrFail($id);

        // Arsipkan 
        $teacher->update(['archived' => 1]);
        $teacher->user->update(['archived' => 1]);

        return redirect()->route('teachers.index')
            ->with('success', 'Teacher deleted successfully.');
    }

    public function show($id)
    {
        abort(404);
    }


    public function exportPdf()
    {
        $teachers = Teacher::with(['user','subject'])
            ->where('archived', 0)
            ->get();

        $pdf = Pdf::loadView('teachers.pdf', compact('teachers'));
        return $pdf->stream('data-guru.pdf');
    }

    public function TeacherProfile()
    {
        $teacher = Teacher::with(['user','subject'])
            ->where('user_id', auth()->id())
            ->first();

        return view('teachers.profile', compact('teacher'));
    }

}
