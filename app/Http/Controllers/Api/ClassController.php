<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Classes;
use App\Models\Student;
use App\Http\Requests\Class\StoreClassRequest;
use App\Http\Requests\Class\UpdateClassRequest;
use App\Http\Resources\ClassResource;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;


class ClassController extends Controller
{
    
    public function index(): JsonResponse
    {
        $classes = Classes::where('archived', 0)->paginate(10);

        return response()->json([
            'success' => true,
            'message' => 'Class retrieved successfully',
            'data'    => ClassResource::collection($classes),
            'meta'    => [
                'current_page' => $classes->currentPage(),
                'last_page'    => $classes->lastPage(),
                'per_page'     => $classes->perPage(),
                'total'        => $classes->total(),
            ],
        ]);

    }

   
    public function store(StoreClassRequest $request): JsonResponse
    {
        $auth = Auth::guard('api')->user();

        if (!$auth || $auth->role !== 'admin') {
            return response()->json([
                'success' => false,
                'message' => 'Forbidden'
            ], 403);
        }

        // Buat Kelas
        $class = Classes::create([
            'class_name' => $request->class_name,
            'archived'      => 0
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Class created successfully',
            'data' => new ClassResource($class)
        ], 201);
    }

    
    public function show(string $id): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => 'Not Found'
        ], 404);
    }

    
    public function update(UpdateClassRequest $request, Classes $class): JsonResponse
    {
        $auth = Auth::guard('api')->user();

        if (!$auth || $auth->role !== 'admin') {
            return response()->json([
                'success' => false,
                'message' => 'Forbidden'
            ], 403);
        }

        //Update
        $class->update([
            'class_name' => $request->class_name,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Class updated successfully',
            'data' => new ClassResource($class)
        ]);
    }

    
    public function destroy(Classes $class): JsonResponse
    {
        $auth = Auth::guard('api')->user();

        if (!$auth || $auth->role !== 'admin') {
            return response()->json([
                'success' => false,
                'message' => 'Forbidden'
            ], 403);
        }

        
        $used = Student::where('class_id', $class->id)
            ->where('archived', 0)
            ->exists();

        if ($used) {
            return response()->json([
                'success' => false,
                'message' => 'Class is still being used by students!'
            ], 409); 
        }

        // Archive class
        $class->update([
            'archived' => 1
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Class deleted successfully'
        ]);        
    }
}
