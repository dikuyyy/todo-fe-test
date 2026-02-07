<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use Illuminate\Http\JsonResponse;

class AuthController extends Controller
{
    /**
     * Hardcoded valid credentials for authentication.
     */
    private const VALID_EMAIL = 'admin@example.com';
    private const VALID_PASSWORD = 'password123';
    private const VALID_TOKEN = 'secret-token-123';

    /**
     * Handle login request.
     *
     * @param  \App\Http\Requests\LoginRequest  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function login(LoginRequest $request): JsonResponse
    {
        $email = $request->input('email');
        $password = $request->input('password');

        // Validate credentials against hardcoded values
        if ($email !== self::VALID_EMAIL || $password !== self::VALID_PASSWORD) {
            return response()->json([
                'message' => 'Invalid credentials'
            ], 401);
        }

        return response()->json([
            'token' => self::VALID_TOKEN,
            'message' => 'Login success'
        ], 200);
    }
}
