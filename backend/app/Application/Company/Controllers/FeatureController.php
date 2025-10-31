<?php

namespace App\Application\Company\Controllers;

use App\Application\Company\Services\FeatureService;
use App\Domain\Company\Models\Company;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FeatureController
{
    /**
     * Check if a feature is enabled for a company
     */
    public function checkFeature(Request $request, string $companyId, string $featureKey): JsonResponse
    {
        $isEnabled = FeatureService::isFeatureEnabled($companyId, $featureKey);
        
        return response()->json([
            'company_id' => $companyId,
            'feature_key' => $featureKey,
            'is_enabled' => $isEnabled,
        ]);
    }

    /**
     * Get all features for a company
     */
    public function getCompanyFeatures(string $companyId): JsonResponse
    {
        $features = FeatureService::getCompanyFeatures($companyId);
        
        return response()->json([
            'company_id' => $companyId,
            'features' => $features,
        ]);
    }

    /**
     * Example: Check if POS is enabled before allowing POS operations
     */
    public function posCheck(Request $request, string $companyId): JsonResponse
    {
        if (!FeatureService::isFeatureEnabled($companyId, FeatureService::FEATURE_POS)) {
            return response()->json([
                'message' => 'POS feature is disabled for this company',
                'error' => 'FEATURE_DISABLED',
            ], 403);
        }

        // Continue with POS operations
        return response()->json([
            'message' => 'POS feature is enabled',
            'can_proceed' => true,
        ]);
    }

    /**
     * Example: Check if barcode scanning is enabled
     */
    public function barcodeScanCheck(Request $request, string $companyId): JsonResponse
    {
        if (!FeatureService::isFeatureEnabled($companyId, FeatureService::FEATURE_BARCODE_SCANNING)) {
            return response()->json([
                'message' => 'Barcode scanning feature is disabled for this company',
                'error' => 'FEATURE_DISABLED',
            ], 403);
        }

        // Continue with barcode scanning operations
        return response()->json([
            'message' => 'Barcode scanning feature is enabled',
            'can_proceed' => true,
        ]);
    }
}
