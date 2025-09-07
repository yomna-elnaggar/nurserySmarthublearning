<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Kid;

class ParentGuard
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();

        // Check if user is authenticated and has the 'parent' role
        if (! $user || ! $user->tokenCan('role:parent')) {
            return response()->json('Not Authorized', 401);
        }

        // Check if the parent has at least one active kid
        $hasActiveKid = Kid::where('parent_id', $user->id)
            ->where('status', 'active')
            ->exists(); // more efficient than ->first()

        if (! $hasActiveKid) {
            return response()->json([
                'code' => 422,
                'status' => false,
                'message' => 'You cannot access this section because none of your children are active.',
            ], 422);
        }

        return $next($request);
    }
}
