<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TeacherGuard
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $teacher = auth()->user();

        // Check if token has teacher role
        if (! $teacher || ! $teacher->tokenCan('role:teacher')) {
            return response()->json('Not Authorized', 401);
        }

        // Check if teacher account is active
        if ($teacher->status !== 'active') {
            return response()->json([
                'code' => 422,
                'status' => false,
                'message' => 'Your account is not active',
            ], 422);
        }

        return $next($request);
    }
}
