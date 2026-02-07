<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TokenAuthMiddleware
{
    /**
     * The hardcoded valid token.
     */
    private const VALID_TOKEN = 'secret-token-123';

    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $authHeader = $request->header('Authorization');

        // Check if Authorization header exists
        if (!$authHeader) {
            return response()->json([
                'message' => 'Unauthorized'
            ], 401);
        }

        // Check if it's a Bearer token
        if (!str_starts_with($authHeader, 'Bearer ')) {
            return response()->json([
                'message' => 'Unauthorized'
            ], 401);
        }

        // Extract the token
        $token = substr($authHeader, 7);

        // Validate the token
        if ($token !== self::VALID_TOKEN) {
            return response()->json([
                'message' => 'Unauthorized'
            ], 401);
        }

        return $next($request);
    }
}
