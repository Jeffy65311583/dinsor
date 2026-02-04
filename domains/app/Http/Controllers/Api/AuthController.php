<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if ($user && \Illuminate\Support\Facades\Hash::check($request->password, $user->password)) {
            $token = $user->createToken('auth_token')->plainTextToken;

            // Log successful login
            \App\Models\ActivityLog::log(
                User::class,
                $user->id,
                'login',
                $user->name,
                null,
                ['ip' => $request->ip()],
                $user->id
            );

            return response()->json([
                'message' => 'Login successful',
                'access_token' => $token,
                'user' => $user
            ], 200);
        }

        return response()->json([
            'message' => 'อีเมลหรือรหัสผ่านไม่ถูกต้อง'
        ], 401);
    }
    public function register(Request $request)
    {
        $fields = $request->validate([
            'name' => 'required|string',
            'first_name' => 'nullable|string',
            'last_name' => 'nullable|string',
            'email' => 'required|string|unique:users,email',
            'phone' => 'nullable|string',
            'role' => 'nullable|string', // Job position
            'password' => 'required|string|confirmed'
        ]);

        $user = User::create([
            'name' => $fields['name'],
            'first_name' => $fields['first_name'] ?? null,
            'last_name' => $fields['last_name'] ?? null,
            'email' => $fields['email'],
            'phone' => $fields['phone'] ?? null,
            'role' => $fields['role'] ?? null,
            'password' => bcrypt($fields['password']),
        ]);

        return response()->json([
            'message' => 'User created successfully',
            'user' => $user
        ], 201);
    }

    public function createUser(Request $request)
    {
        \Illuminate\Support\Facades\Log::info('createUser called', ['request_data' => $request->all()]);

        // Require Admin
        if (!auth()->user() || !auth()->user()->isAdmin()) {
            \Illuminate\Support\Facades\Log::warning('createUser unauthorized', ['user' => auth()->user()]);
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        try {
            $fields = $request->validate([
                'name' => 'required|string',
                'email' => 'required|string|unique:users,email',
                'password' => 'required|string|min:6',
                'status' => 'sometimes|in:member,lead,admin'
            ]);

            \Illuminate\Support\Facades\Log::info('createUser validation passed', ['fields' => $fields]);

            $user = User::create([
                'name' => $fields['name'],
                'email' => $fields['email'],
                'password' => bcrypt($fields['password']),
                'status' => $fields['status'] ?? 'member',
                'email_verified_at' => now(),
            ]);

            \Illuminate\Support\Facades\Log::info('createUser success', ['user_id' => $user->id]);

            return response()->json([
                'message' => 'User created successfully',
                'user' => $user
            ], 201);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('createUser failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'message' => 'Failed to create user: ' . $e->getMessage()
            ], 500);
        }
    }
}