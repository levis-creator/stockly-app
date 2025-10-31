<?php

namespace App\Application\Product\Services;

use App\Domain\Product\Models\ProductBranchPrice;
use App\Domain\Product\Models\ProductPriceTier;
use App\Domain\Stock\Models\BranchStock;

class PricingService
{
    /**
     * Get applicable price for a product based on manual tier selection
     */
    public function getApplicablePrice(string $productId, ?string $branchId, float $quantity, ?string $selectedTierId = null): array
    {
        // If a specific tier is selected, use tier pricing
        if ($selectedTierId) {
            return $this->calculateTieredPrice($productId, $branchId, $quantity, $selectedTierId);
        }

        // Otherwise, use standard branch pricing
        return $this->getStandardPrice($productId, $branchId);
    }

    /**
     * Calculate tiered price based on selected tier
     */
    public function calculateTieredPrice(string $productId, ?string $branchId, float $quantity, string $tierId): array
    {
        $tierPrice = ProductPriceTier::where('product_id', $productId)
            ->where('branch_id', $branchId)
            ->where('price_tier_id', $tierId)
            ->where('is_active', true)
            ->where('effective_from', '<=', now())
            ->where(function ($query) {
                $query->whereNull('effective_to')
                      ->orWhere('effective_to', '>=', now());
            })
            ->where('min_quantity', '<=', $quantity)
            ->orderBy('min_quantity', 'desc')
            ->first();

        if (!$tierPrice) {
            // Fallback to standard pricing if tier not found
            return $this->getStandardPrice($productId, $branchId);
        }

        return [
            'selling_price' => $tierPrice->selling_price,
            'tier_id' => $tierId,
            'tier_name' => $tierPrice->priceTier->name,
            'min_quantity' => $tierPrice->min_quantity,
        ];
    }

    /**
     * Get standard branch price
     */
    public function getStandardPrice(string $productId, ?string $branchId): array
    {
        $price = ProductBranchPrice::where('product_id', $productId)
            ->where('branch_id', $branchId)
            ->where('price_type', 'standard')
            ->where('effective_from', '<=', now())
            ->where(function ($query) {
                $query->whereNull('effective_to')
                      ->orWhere('effective_to', '>=', now());
            })
            ->orderBy('effective_from', 'desc')
            ->first();

        if (!$price) {
            throw new \Exception("No standard price found for product {$productId}");
        }

        return [
            'selling_price' => $price->selling_price,
            'tier_id' => null,
            'tier_name' => 'Standard',
            'min_quantity' => 1,
        ];
    }

    /**
     * Get available price tiers for a product
     */
    public function getAvailableTiers(string $productId, ?string $branchId, float $quantity): array
    {
        $tiers = ProductPriceTier::with('priceTier')
            ->where('product_id', $productId)
            ->where('branch_id', $branchId)
            ->where('is_active', true)
            ->where('effective_from', '<=', now())
            ->where(function ($query) {
                $query->whereNull('effective_to')
                      ->orWhere('effective_to', '>=', now());
            })
            ->where('min_quantity', '<=', $quantity)
            ->orderBy('min_quantity', 'desc')
            ->get();

        return $tiers->map(function ($tier) {
            return [
                'id' => $tier->price_tier_id,
                'name' => $tier->priceTier->name,
                'selling_price' => $tier->selling_price,
                'min_quantity' => $tier->min_quantity,
                'description' => $tier->priceTier->description,
            ];
        })->toArray();
    }

    /**
     * Validate price against cost to ensure minimum margin
     */
    public function validatePriceAgainstCost(float $price, float $cost, float $minMarginPercent = 0): bool
    {
        if ($cost <= 0) {
            return true; // No cost data available
        }

        $margin = (($price - $cost) / $price) * 100;
        return $margin >= $minMarginPercent;
    }

    /**
     * Get current cost price for profit calculation
     */
    public function getCurrentCostPrice(string $productId, ?string $branchId): float
    {
        $branchStock = BranchStock::where('product_id', $productId)
            ->where('branch_id', $branchId)
            ->first();

        return $branchStock ? $branchStock->average_cost : 0;
    }

    /**
     * Calculate profit and margin
     */
    public function calculateProfit(float $sellingPrice, float $costPrice, float $quantity): array
    {
        $totalRevenue = $sellingPrice * $quantity;
        $totalCost = $costPrice * $quantity;
        $profit = $totalRevenue - $totalCost;
        $margin = $totalRevenue > 0 ? ($profit / $totalRevenue) * 100 : 0;

        return [
            'revenue' => $totalRevenue,
            'cost' => $totalCost,
            'profit' => $profit,
            'margin_percentage' => $margin,
        ];
    }
}
