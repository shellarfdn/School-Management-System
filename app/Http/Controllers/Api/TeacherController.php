<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Teacher;
use App\Models\Subject;
use App\Models\User;
use App\Http\Requests\Teacher\StoreTeacherRequest;
use App\Http\Requests\Teacher\UpdateTeacherRequest;
use App\Http\Resources\TeacherResource;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;

class TeacherController extends Controller
{
   
    public function index(): JsonResponse
    {
        $teachers = Teacher::with(['user','subject'])
            ->where('archived', 0)
            ->paginate(10);
        
        return response()->json([
            'success' => true,
            'message' => 'Teacher retrieved successfully',
            'data'    => TeacherResource::collection($teachers),
            'meta'    => [
                'current_page' => $teachers->currentPage(),
                'last_page'    => $teachers->lastPage(),
                'per_page'     => $teachers->perPage(),
                'total'        => $teachers->total(),
            ],
        ]);
    }

    
    public function store(StoreTeacherRequest $request): JsonResponse
    {
        $auth = Auth::guard('api')->user();

        if (!$auth || $auth->role !== 'admin') {
            return response()->json([
                'success' => false,
                'message' => 'Forbidden'
            ], 403);
        }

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
            'archived' => 0,
        ]);

        //Buat teacher
        $teacher = Teacher::create([
            'user_id'       => $user->id,
            'subject_id'    => $request->subject_id,
            'name'          => $request->name, 
            'employee_number'=> $request->employee_number,
            'gender'        => $request->gender,
            'photo'         => $photoName,
            'archived'      => 0
        ]);

        $teacher->load(['user', 'subject']);

        return response()->json([
            'success' => true,
            'message' => 'Teacher created successfully',
            'data' => new TeacherResource($teacher)
        ], 201);
    }

    
    public function show(string $id): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => 'Not Found'
        ], 404);
    }

   
    public function update(UpdateTeacherRequest $request, Teacher $teacher): JsonResponse
    {
        $auth = Auth::guard('api')->user();

        if (!$auth || $auth->role !== 'admin') {
            return response()->json([
                'success' => false,
                'message' => 'Forbidden'
            ], 403);
        }

        // Handle gambar
        if ($request->hasFile('photo')) {
            // hapus gambar lama
            if ($teacher->photo) {
                Storage::disk('public')->delete('photos/teachers/' . $teacher->photo);
            }
            // upload baru
            $photo = $request->file('photo');
            $photoName = $photo->hashName();
            $photo->storeAs('photos/teachers', $photoName, 'public');
        } else {
            $photoName = $teacher->photo;
        }

         // update user
        $teacher->user->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        if ($request->filled('password')) {
            $teacher->user->update([
                'password' => Hash::make($request->password)
            ]);
        }

        // update teacher
        $teacher->update([
            'subject_id'     => $request->subject_id,
            'name'           => $request->name,
            'employee_number'=> $request->employee_number,
            'gender'         => $request->gender,
            'photo'          => $photoName,
        ]);

        $teacher->load(['user', 'subject']);

        return response()->json([
            'success' => true,
            'message' => 'Teacher updated successfully',
            'data' => new TeacherResource($teacher)
        ]);
    }

 
    public function destroy(Teacher $teacher): JsonResponse
    {
        $auth = Auth::guard('api')->user();

        if (!$auth || $auth->role !== 'admin') {
            return response()->json([
                'success' => false,
                'message' => 'Forbidden'
            ], 403);
        }

        $teacher->update(['archived' => 1]);
        $teacher->user->update(['archived' => 1]);

        return response()->json([
            'success' => true,
            'message' => 'Teacher deleted successfully'
        ]);
    }

    public function TeacherProfile(): JsonResponse
    {
        $teacher = Teacher::with(['user','subject'])
            ->where('user_id', Auth::guard('api')->id())
            ->first();
        
        if (!$teacher) {
        return response()->json([
            'success' => false,
            'message' => 'Teacher not found'
        ], 404);
}

        return response()->json([
            'success' => true,
            'data' => new TeacherResource($teacher)
        ]);
    }
}
