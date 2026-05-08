<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Student\StoreStudentRequest;
use App\Http\Requests\Student\UpdateStudentRequest;
use App\Http\Resources\StudentResource;
use App\Models\Student;
use App\Models\Classes;
use App\Models\User;
use App\Models\Subject;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    // GET /api/students
    public function index(): JsonResponse
    {
        $students = Student::with(['user','classRoom','subjects'])
            ->where('archived', 0)
            ->paginate(10);
        
        return response()->json([
            'success' => true,
            'message' => 'Student retrieved successfully',
            'data'    => StudentResource::collection($students),
            'meta'    => [
                'current_page' => $students->currentPage(),
                'last_page'    => $students->lastPage(),
                'per_page'     => $students->perPage(),
                'total'        => $students->total(),
            ],
        ]);
    }

    // POST /api/students
    public function store(StoreStudentRequest $request): JsonResponse
    {
        $auth = Auth::guard('api')->user();

        if (!$auth || $auth->role !== 'admin') {
            return response()->json([
                'success' => false,
                'message' => 'Forbidden'
            ], 403);
        }

        // photo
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
            'archived' => 0,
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

        $student->load(['user', 'classRoom', 'subjects']);

        return response()->json([
            'success' => true,
            'message' => 'Student created successfully',
            'data' => new StudentResource($student)
        ], 201);
    }

   
    public function show(string $id): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => 'Not Found'
        ], 404);
    }

    // PUT/PATCH /api/students/{id}
    public function update(UpdateStudentRequest $request, Student $student): JsonResponse
    {
        $auth = Auth::guard('api')->user();

        if (!$auth || $auth->role !== 'admin') {
            return response()->json([
                'success' => false,
                'message' => 'Forbidden'
            ], 403);
        }

        if ($request->hasFile('photo')) {
            // hapus gambar lama
            if ($student->photo) {
                Storage::disk('public')->delete('photos/students/' . $student->photo);
            }
            
            // upload baru
            $photo = $request->file('photo');
            $photoName = $photo->hashName();
            $photo->storeAs('photos/students', $photoName, 'public');
        } else {
            $photoName = $student->photo;
        }

        // update user
        $student->user->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        if ($request->filled('password')) {
            $student->user->update([
            'password' => Hash::make($request->password)
            ]);
        }

        // update student
        $student->update([
            'class_id'       => $request->class_id,
            'name'           => $request->name,
            'student_number' => $request->student_number,
            'gender'         => $request->gender,
            'date_of_birth'  => $request->date_of_birth,
            'photo'          => $photoName,
        ]);

        // sync subjects
        if ($request->has('subjects')) {
            $student->subjects()->sync($request->subjects);
        } 

        $student->load(['user', 'classRoom', 'subjects']);

        return response()->json([
            'success' => true,
            'message' => 'Student updated successfully',
            'data' => new StudentResource($student)
        ]);
    }

    
    public function destroy(Student $student): JsonResponse
    {
        $auth = Auth::guard('api')->user();

        if (!$auth || $auth->role !== 'admin') {
            return response()->json([
                'success' => false,
                'message' => 'Forbidden'
            ], 403);
        }

        $student->update(['archived' => 1]);
        $student->user->update(['archived' => 1]);

        return response()->json([
            'success' => true,
            'message' => 'Student deleted successfully'
        ]);
    }

    public function StudentProfile(): JsonResponse
    {
        $student = Student::with(['user','classRoom','subjects'])
            ->where('user_id', Auth::guard('api')->id())
            ->first();

        if (!$student) {
        return response()->json([
            'success' => false,
            'message' => 'Student not found'
        ], 404);
    }
        return response()->json([
            'success' => true,
            'data' => new StudentResource($student)
        ]);
    }
}
