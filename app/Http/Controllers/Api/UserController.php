<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserController extends Controller
{
    // GET /api/users
    public function index(): JsonResponse
    {
        $users = User::select('id', 'name', 'email', 'role', 'archived')
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'List users',
            'data' => $users
        ]);
    }

    // Update Role
    public function updateRole(Request $request, $id): JsonResponse
    {
        $request->validate([
            'role' => 'required|in:admin,teacher,student'
        ]);

        $user = User::findOrFail($id);

        $user->update([
            'role' => $request->role
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Role updated successfully',
            'data' => $user
        ]);
    }
}