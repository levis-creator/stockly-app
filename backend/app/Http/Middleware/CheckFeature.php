<?php

namespace App\Http\Middleware;

use App\Application\Company\Services\FeatureService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckFeature
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $featureKey): Response
    {
        // Get company ID from request (could be from route, user, or request parameter)
        $companyId = $this->getCompanyId($request);
        
        if (!$companyId) {
            return response()->json([
                'message' => 'Company ID not found',
                'error' => 'COMPANY_NOT_FOUND',
            ], 400);
        }

        if (!FeatureService::isFeatureEnabled($companyId, $featureKey)) {
            return response()->json([
                'message' => "Feature '{$featureKey}' is disabled for this company",
                'error' => 'FEATURE_DISABLED',
            ], 403);
        }

        return $next($request);
    }

    /**
     * Extract company ID from request
     */
    private function getCompanyId(Request $request): ?string
    {
        // Try different sources for company ID
        return $request->route('companyId') 
            ?? $request->input('company_id')
            ?? $request->user()?->company_id
            ?? null;
    }
}
