<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Subject;
use App\Models\Student;
use App\Models\Teacher;
use App\Http\Requests\Subject\StoreSubjectRequest;
use App\Http\Requests\Subject\UpdateSubjectRequest;
use App\Http\Resources\SubjectResource;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class SubjectController extends Controller
{
    
    public function index(): JsonResponse
    {
        $subjects = Subject::where('archived', 0)->paginate(10);

        return response()->json([
            'success' => true,
            'message' => 'Subject retrieved successfully',
            'data'    => SubjectResource::collection($subjects),
            'meta'    => [
                'current_page' => $subjects->currentPage(),
                'last_page'    => $subjects->lastPage(),
                'per_page'     => $subjects->perPage(),
                'total'        => $subjects->total(),
            ],
        ]);
    }

  
    public function store(StoreSubjectRequest $request): JsonResponse
    {
        $auth = Auth::guard('api')->user();

        if (!$auth || $auth->role !== 'admin') {
            return response()->json([
                'success' => false,
                'message' => 'Forbidden'
            ], 403);
        }

        //Buat Subject
        $subject = Subject::create([
            'subject_code'  =>$request->subject_code,
            'subject_name' => $request->subject_name,
            'archived'      => 0
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Subject created successfully',
            'data' => new SubjectResource($subject)
        ], 201);
    }


    public function show(string $id): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => 'Not Found'
        ], 404);
    }


    public function update(UpdateSubjectRequest $request, Subject $subject): JsonResponse
    {
        $auth = Auth::guard('api')->user();

        if (!$auth || $auth->role !== 'admin') {
            return response()->json([
                'success' => false,
                'message' => 'Forbidden'
            ], 403);
        }

        $subject->update([
            'subject_code'  =>$request->subject_code,
            'subject_name' => $request->subject_name,
        ]);

         return response()->json([
            'success' => true,
            'message' => 'Subject updated successfully',
            'data' => new SubjectResource($subject)
        ]);
    }

    
    public function destroy(Subject $subject): JsonResponse
    {
        $auth = Auth::guard('api')->user();

        if (!$auth || $auth->role !== 'admin') {
            return response()->json([
                'success' => false,
                'message' => 'Forbidden'
            ], 403);
        }

        $used = Teacher::where('subject_id', $subject->id)
            ->where('archived', 0)
            ->exists();

        if ($used) {
            return response()->json([
                'success' => false,
                'message' => 'Subject is still being used by teachers!'
            ], 409); 
        }

        $subject->update([
            'archived' => 1
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Subject deleted successfully'
        ]);        
    }
}
