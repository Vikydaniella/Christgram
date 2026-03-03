<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Church;
use App\Http\Requests\RegisterRequest;
use App\Http\Requests\LoginRequest;
use App\Http\Resources\UserResource;
use Illuminate\Support\Facades\Hash;
use Tymon\JWTAuth\Facades\JWTAuth;

class AuthController extends Controller
{
    public function register(RegisterRequest $request)
    {
        $church = Church::where('code', $request->church_code)->first();

        if (!$church || !$church->is_active) {
            return response()->json(['message' => 'Invalid or inactive church code'], 400);
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'church_id' => $church->id,
            'role' => 'member',
        ]);

        $token = JWTAuth::fromUser($user);

        return response()->json([
            'message' => 'User registered successfully',
            'user' => new UserResource($user->load('church')),
            'token' => $token,
        ], 201);
    }

    public function login(LoginRequest $request)
    {
        $credentials = $request->only('email', 'password');

        if (!$token = auth()->attempt($credentials)) {
            return response()->json(['message' => 'Invalid credentials'], 401);
        }

        $user = auth()->user();

        return response()->json([
            'message' => 'Login successful',
            'user' => new UserResource($user->load('church')),
            'token' => $token,
        ]);
    }

    public function me()
    {
        return response()->json([
            'user' => new UserResource(auth()->user()->load('church')),
        ]);
    }

    public function logout()
    {
        auth()->logout();

        return response()->json([
            'message' => 'Logged out successfully',
        ]);
    }
}