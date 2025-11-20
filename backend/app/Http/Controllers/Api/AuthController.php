<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller {
    public function login(Request $request) {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (!Auth::attempt($credentials)) {
            // Updated: Return JSON error instead of throwing exception (better for API)
            return response()->json([
                'message' => 'Login failed',
                'error' => 'The provided credentials do not match our records.'
            ], 401);
        }

        $user = Auth::user();

        // Simplified: Default abilities to '*' for all (no isAdmin dependency – remove if role not ready)
        // If User model has HasApiTokens trait, createToken works
        $token = $user->createToken('auth-token', ['*'])->plainTextToken;

        // Build user data: Include 'role' only if it exists (avoids only() error on missing column)
        $userData = [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
        ];
        if (property_exists($user, 'role')) {  // Safer than isset for Eloquent
            $userData['role'] = $user->role;
        }

        return response()->json([
            'token' => $token,
            'user' => $userData  // Manual array – avoids only() issues entirely
        ]);
    }

    public function logout(Request $request) {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'Logged out successfully'], 200);  // Updated: Added status code
    }

    public function me(Request $request) {
        $user = $request->user();
        // Manual build for user data (avoids only() error)
        $userData = [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
        ];
        if (property_exists($user, 'role')) {
            $userData['role'] = $user->role;
        }

        return response()->json([
            'user' => $userData  // Updated: Wrap in 'user' for consistency
        ]);
    }
}
