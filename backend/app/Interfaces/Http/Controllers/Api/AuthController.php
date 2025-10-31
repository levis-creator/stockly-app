<?php

namespace App\Interfaces\Http\Controllers\Api;

use App\Domain\User\Models\User;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function login(Request $request): JsonResponse
    {
        // Validate payload with clear messages
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Email is required.',
            'email.email' => 'Please provide a valid email address.',
            'password.required' => 'Password is required.',
        ]);

        $user = User::where('email', $validated['email'])->first();

        if (!$user || !Hash::check($validated['password'], $user->password)) {
            // Generic failure avoids account enumeration
            return response()->json([
                'success' => false,
                'error_code' => 'AUTH_INVALID_CREDENTIALS',
                'message' => 'Invalid credentials.',
            ], 401);
        }

        if ((property_exists($user, 'is_active') && !$user->is_active) ||
            (property_exists($user, 'email_verified_at') && empty($user->email_verified_at))) {
            // Same generic response for restricted states
            return response()->json([
                'success' => false,
                'error_code' => 'ACCOUNT_RESTRICTED',
                'message' => 'Unable to sign in. Please contact support.',
            ], 403);
        }

        $token = $user->createToken('api-token')->plainTextToken;

        // Update last login timestamp
        if (property_exists($user, 'last_login_at')) {
            $user->last_login_at = now();
            $user->save();
        }

        return response()->json([
            'success' => true,
            'data' => [
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->role,
                    'company_id' => $user->company_id,
                    'branch_id' => $user->branch_id,
                ],
                'token' => $token,
            ],
            'message' => 'Login successful',
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Logout successful',
        ]);
    }

    public function me(Request $request): JsonResponse
    {
        $user = $request->user();
        
        return response()->json([
            'success' => true,
            'data' => [
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->role,
                    'company_id' => $user->company_id,
                    'branch_id' => $user->branch_id,
                    'company' => $user->company,
                    'branch' => $user->branch,
                ],
            ],
        ]);
    }
}
