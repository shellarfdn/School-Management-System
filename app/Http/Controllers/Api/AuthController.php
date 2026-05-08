<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\{LoginApiRequest, RegisterRequest};
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;


class AuthController extends Controller
{
    // POST /api/auth/register
    public function register(RegisterRequest $request): JsonResponse 
    {
        $user   = User::create([...$request->validated(), 'role' => 'admin', 'archived' => 0]);
        $token = Auth::guard('api')->login($user);

        return response()->json([
            'success'   => true,
            'message'   => 'User registered successfully',
            'data'      => ['user' => new UserResource($user), 'token' => $token, 'type' => 'bearer' ],
        ], 201);
    }

    // POST /api/auth/login
    public function login(LoginApiRequest $request): JsonResponse 
    {
        if (!$token = Auth::guard('api')->attempt($request->only('email', 'password'))) {
            return response()->json(['success' => false, 'message' => 'Email atau password salah'], 401);
        }

        return response()->json([
            'success'   => true,
            'message'   => 'Login successful',
            'data'      => [
                'user'      => new UserResource(Auth::guard('api')->user()),
                'token'     => $token,
                'type'      => 'bearer',
                'expires_in' => config('jwt.ttl') * 60,
            ],
        ]);
    }

    // POST /api/auth/logout
    public function logout(): JsonResponse {
        Auth::guard('api')->logout();
        return response()->json([
            'success'   => true, 
            'message'   => 'Successfully logged out'
        ]);
    }


    // POST /api/auth/refresh
    public function refresh(): JsonResponse {

        $token = Auth::guard('api')->refresh();

        return response()->json([
            'success'   => true,
            'data'      => [
                'user'  => new UserResource(Auth::guard('api')->user()), 
                'token' => $token
            ],
        ]);
    }

    // GET /api/auth/me
    public function me(): JsonResponse{
        return response()->json([
            'success'   => true,
            'data'      => new UserResource(Auth::guard('api')->user())
        ]);
    }
}
