<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * Standard response format for the app
     */
    protected function apiResponse($success, $data = [], $message = '', $code = 200)
    {
        return response()->json([
            'success' => $success,
            'data' => $data,
            'message' => $message,
            'errors' => null
        ], $code);
    }

    /**
     * Login
     */
    public function login(Request $request)
    {
        // Note: EncryptionMiddleware has already decrypted the payload into $request if valid JSON
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return $this->apiResponse(false, [], 'Invalid credentials', 401);
        }

        if ($user->two_factor_active) {
            // Generate a random 6-digit code (simulated)
            $code = '123456'; 
            $user->update(['two_factor_code' => $code]);
            
            // In a real app, you would send this via Email/SMS
            // \Illuminate\Support\Facades\Log::info("2FA Code for {$user->email}: {$code}");
            
            return $this->apiResponse(true, [
                'two_factor_required' => true,
                'email' => $user->email
            ], '2FA code required', 202);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return $this->apiResponse(true, [
            'access_token' => $token,
            'token_type' => 'Bearer',
            'user' => $user->load('roles')
        ], 'Login successful');
    }

    /**
     * Verify 2FA
     */
    public function verify2fa(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'code' => 'required|string|size:6'
        ]);

        $user = User::where('email', $request->email)
                    ->where('two_factor_code', $request->code)
                    ->first();

        if (!$user) {
            return $this->apiResponse(false, [], 'Invalid or expired 2FA code', 401);
        }

        // Clear code and generate token
        $user->update(['two_factor_code' => null]);
        $token = $user->createToken('auth_token')->plainTextToken;

        return $this->apiResponse(true, [
            'access_token' => $token,
            'token_type' => 'Bearer',
            'user' => $user->load('roles')
        ], '2FA verification successful');
    }

    /**
     * Register
     */
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        $token = $user->createToken('auth_token')->plainTextToken;

        return $this->apiResponse(true, [
            'access_token' => $token,
            'token_type' => 'Bearer',
            'user' => $user
        ], 'Registration successful');
    }

    /**
     * Logout
     */
    public function logout(Request $request)
    {
        $request->user()->tokens()->delete();
        return $this->apiResponse(true, [], 'Logged out successfully');
    }
}
