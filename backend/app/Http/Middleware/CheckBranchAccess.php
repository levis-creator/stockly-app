<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckBranchAccess
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();
        
        if (!$user) {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }

        // Get branch ID from route parameter or request
        $branchId = $request->route('branch') ?? $request->input('branch_id');
        
        // Check if user can access this branch
        if (!$user->canAccessBranch($branchId)) {
            return response()->json([
                'message' => 'You do not have access to this branch'
            ], 403);
        }

        return $next($request);
    }
}
