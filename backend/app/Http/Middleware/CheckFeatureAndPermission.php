<?php

namespace App\Http\Middleware;

use App\Application\Company\Services\FeatureService;
use App\Application\User\Services\PermissionService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckFeatureAndPermission
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $permission, string $feature = null): Response
    {
        if (!auth()->check()) {
            return response()->json([
                'success' => false,
                'message' => 'Authentication required',
            ], 401);
        }

        $user = auth()->user();

        // Check if user has the permission
        if (!$user->can($permission)) {
            return response()->json([
                'success' => false,
                'message' => 'Permission denied. You do not have the required permission: ' . $permission,
            ], 403);
        }

        // If feature is specified, check if it's enabled
        if ($feature) {
            if (!FeatureService::isFeatureEnabled($user->company_id, $feature)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Feature not enabled. The feature "' . $feature . '" is not enabled for your company.',
                ], 403);
            }
        } else {
            // Auto-detect feature from permission
            $featureKey = PermissionService::getFeatureKeyForPermission($permission);
            if ($featureKey && !FeatureService::isFeatureEnabled($user->company_id, $featureKey)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Feature not enabled. The required feature is not enabled for your company.',
                ], 403);
            }
        }

        return $next($request);
    }
}
