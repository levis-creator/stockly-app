<?php

namespace App\Application\Company\Services;

use App\Domain\Company\Models\CompanyFeature;
use Illuminate\Support\Facades\DB;

class FeatureService
{
    /**
     * Available feature keys
     */
    public const FEATURE_POS = 'pos';
    public const FEATURE_SUPPLIES = 'supplies';
    public const FEATURE_REPORTS = 'reports';
    public const FEATURE_BARCODE_SCANNING = 'barcode_scanning';

    /**
     * Get all available feature keys
     */
    public static function getAvailableFeatures(): array
    {
        return [
            self::FEATURE_POS => 'POS',
            self::FEATURE_SUPPLIES => 'Supplies',
            self::FEATURE_REPORTS => 'Reports',
            self::FEATURE_BARCODE_SCANNING => 'Barcode / QR Scanning',
        ];
    }

    /**
     * Check if a feature is enabled for a company
     */
    public static function isFeatureEnabled(string $companyId, string $featureKey): bool
    {
        $feature = CompanyFeature::where('company_id', $companyId)
            ->where('feature_key', $featureKey)
            ->first();

        return $feature ? $feature->is_enabled : false;
    }

    /**
     * Enable a feature for a company
     */
    public static function enableFeature(string $companyId, string $featureKey): bool
    {
        return self::updateOrCreateFeature($companyId, $featureKey, true);
    }

    /**
     * Disable a feature for a company
     */
    public static function disableFeature(string $companyId, string $featureKey): bool
    {
        return self::updateOrCreateFeature($companyId, $featureKey, false);
    }

    /**
     * Update or create a feature for a company
     */
    public static function updateOrCreateFeature(string $companyId, string $featureKey, bool $isEnabled): bool
    {
        try {
            CompanyFeature::updateOrCreate(
                [
                    'company_id' => $companyId,
                    'feature_key' => $featureKey,
                ],
                [
                    'is_enabled' => $isEnabled,
                ]
            );

            return true;
        } catch (\Exception $e) {
            \Log::error('Failed to update feature', [
                'company_id' => $companyId,
                'feature_key' => $featureKey,
                'is_enabled' => $isEnabled,
                'error' => $e->getMessage(),
            ]);

            return false;
        }
    }

    /**
     * Get all features for a company
     */
    public static function getCompanyFeatures(string $companyId): array
    {
        $features = CompanyFeature::where('company_id', $companyId)->get();
        
        $result = [];
        foreach ($features as $feature) {
            $result[$feature->feature_key] = $feature->is_enabled;
        }

        return $result;
    }

    /**
     * Seed default features for a new company
     */
    public static function seedDefaultFeatures(string $companyId): void
    {
        $defaultFeatures = [
            self::FEATURE_POS => true,
            self::FEATURE_SUPPLIES => true,
            self::FEATURE_REPORTS => true,
            self::FEATURE_BARCODE_SCANNING => false,
        ];

        foreach ($defaultFeatures as $featureKey => $isEnabled) {
            self::updateOrCreateFeature($companyId, $featureKey, $isEnabled);
        }
    }

    /**
     * Bulk update features for a company
     */
    public static function updateCompanyFeatures(string $companyId, array $features): bool
    {
        try {
            DB::beginTransaction();

            \Log::info('Updating company features', [
                'company_id' => $companyId,
                'features' => $features,
            ]);

            foreach ($features as $featureKey => $isEnabled) {
                self::updateOrCreateFeature($companyId, $featureKey, $isEnabled);
            }

            DB::commit();
            \Log::info('Successfully updated company features', [
                'company_id' => $companyId,
                'features' => $features,
            ]);
            
            return true;
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Failed to bulk update features', [
                'company_id' => $companyId,
                'features' => $features,
                'error' => $e->getMessage(),
            ]);

            return false;
        }
    }

    /**
     * Check if both feature and permission are valid
     */
    public static function checkFeatureAndPermission(string $companyId, string $feature, string $permission, $user = null): bool
    {
        // Check if feature is enabled
        if (!self::isFeatureEnabled($companyId, $feature)) {
            return false;
        }

        // If user is provided, check permission
        if ($user && !$user->can($permission)) {
            return false;
        }

        return true;
    }

    /**
     * Get feature key for a permission (reverse mapping)
     */
    public static function getFeatureForPermission(string $permission): ?string
    {
        $permissionToFeatureMap = [
            // POS permissions
            'create_sale' => self::FEATURE_POS,
            'edit_sale' => self::FEATURE_POS,
            'delete_sale' => self::FEATURE_POS,
            'view_sales' => self::FEATURE_POS,
            'refund_sale' => self::FEATURE_POS,
            
            // Supply permissions
            'create_supply' => self::FEATURE_SUPPLIES,
            'edit_supply' => self::FEATURE_SUPPLIES,
            'delete_supply' => self::FEATURE_SUPPLIES,
            'view_supplies' => self::FEATURE_SUPPLIES,
            
            // Report permissions
            'view_sales_reports' => self::FEATURE_REPORTS,
            'view_stock_reports' => self::FEATURE_REPORTS,
            'view_financial_reports' => self::FEATURE_REPORTS,
        ];

        return $permissionToFeatureMap[$permission] ?? null;
    }

    /**
     * Debug method to check feature data
     */
    public static function debugFeatures(string $companyId): array
    {
        $features = CompanyFeature::where('company_id', $companyId)->get();
        
        return [
            'company_id' => $companyId,
            'features_count' => $features->count(),
            'features' => $features->map(function ($feature) {
                return [
                    'id' => $feature->id,
                    'feature_key' => $feature->feature_key,
                    'is_enabled' => $feature->is_enabled,
                    'created_at' => $feature->created_at,
                    'updated_at' => $feature->updated_at,
                ];
            })->toArray(),
        ];
    }
}
