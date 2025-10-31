<?php

namespace App\Application\Discount\Services;

use App\Application\Discount\DTOs\ApplyDiscountDTO;
use App\Domain\Discount\Models\DiscountApplication;
use App\Domain\Discount\Models\DiscountRule;
use App\Domain\Discount\Models\Promotion;
use App\Domain\Sales\Models\Sale;
use App\Domain\Sales\Models\SaleItem;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class DiscountService
{
    /**
     * Get all applicable discounts for a cart/sale
     */
    public function getApplicableDiscounts(array $cartItems, ?string $customerType = null): Collection
    {
        $applicableDiscounts = collect();

        // Get active discount rules
        $discountRules = DiscountRule::where('is_active', true)
            ->where('valid_from', '<=', now())
            ->where(function ($query) {
                $query->whereNull('valid_to')
                      ->orWhere('valid_to', '>=', now());
            })
            ->where(function ($query) {
                $query->whereNull('total_usage_limit')
                      ->orWhereRaw('current_usage < total_usage_limit');
            })
            ->orderBy('priority', 'desc')
            ->get();

        foreach ($discountRules as $rule) {
            if ($this->isDiscountApplicable($rule, $cartItems)) {
                $applicableDiscounts->push($rule);
            }
        }

        // Get active promotions
        $promotions = Promotion::where('is_active', true)
            ->where('valid_from', '<=', now())
            ->where(function ($query) {
                $query->whereNull('valid_to')
                      ->orWhere('valid_to', '>=', now());
            })
            ->orderBy('priority', 'desc')
            ->get();

        foreach ($promotions as $promotion) {
            if ($this->isPromotionApplicable($promotion, $cartItems)) {
                $applicableDiscounts->push($promotion);
            }
        }

        return $applicableDiscounts;
    }

    /**
     * Calculate stacked discounts for cart items
     */
    public function calculateStackedDiscounts(array $cartItems, Collection $discounts): array
    {
        $discountedItems = [];

        foreach ($cartItems as $item) {
            $originalPrice = $item['unit_price'];
            $quantity = $item['quantity'];
            $totalOriginalPrice = $originalPrice * $quantity;
            $finalPrice = $originalPrice;
            $totalDiscount = 0;
            $appliedDiscounts = [];

            // Apply stackable discounts
            foreach ($discounts as $discount) {
                if ($this->canApplyDiscountToItem($discount, $item)) {
                    $discountAmount = $this->calculateDiscountAmount($discount, $finalPrice, $quantity);
                    
                    if ($discountAmount > 0) {
                        $finalPrice -= $discountAmount;
                        $totalDiscount += $discountAmount * $quantity;
                        $appliedDiscounts[] = [
                            'discount' => $discount,
                            'amount' => $discountAmount,
                        ];
                    }
                }
            }

            // Ensure final price doesn't go below zero
            $finalPrice = max(0, $finalPrice);

            $discountedItems[] = [
                'product_id' => $item['product_id'],
                'quantity' => $quantity,
                'original_price' => $originalPrice,
                'unit_price' => $finalPrice,
                'total_price' => $finalPrice * $quantity,
                'discount_amount' => $totalDiscount,
                'applied_discounts' => $appliedDiscounts,
            ];
        }

        return $discountedItems;
    }

    /**
     * Apply discounts to a sale and create discount application records
     */
    public function applyDiscountsToSale(Sale $sale, array $discountedItems): void
    {
        DB::transaction(function () use ($sale, $discountedItems) {
            foreach ($discountedItems as $item) {
                $saleItem = $sale->saleItems()->where('product_id', $item['product_id'])->first();
                
                if ($saleItem) {
                    $saleItem->update([
                        'original_price' => $item['original_price'],
                        'unit_price' => $item['unit_price'],
                        'total_price' => $item['total_price'],
                        'discount_amount' => $item['discount_amount'],
                    ]);

                    // Create discount application records
                    foreach ($item['applied_discounts'] as $appliedDiscount) {
                        DiscountApplication::create([
                            'sale_id' => $sale->id,
                            'sale_item_id' => $saleItem->id,
                            'discount_rule_id' => $appliedDiscount['discount'] instanceof DiscountRule ? $appliedDiscount['discount']->id : null,
                            'promotion_id' => $appliedDiscount['discount'] instanceof Promotion ? $appliedDiscount['discount']->id : null,
                            'discount_amount' => $appliedDiscount['amount'] * $item['quantity'],
                            'applied_at' => now(),
                        ]);

                        // Increment usage counter
                        if ($appliedDiscount['discount'] instanceof DiscountRule) {
                            $appliedDiscount['discount']->incrementUsage();
                        }
                    }
                }
            }
        });
    }

    /**
     * Check if a discount rule is applicable to cart items
     */
    private function isDiscountApplicable(DiscountRule $rule, array $cartItems): bool
    {
        $totalQuantity = array_sum(array_column($cartItems, 'quantity'));
        $totalAmount = array_sum(array_map(function ($item) {
            return $item['unit_price'] * $item['quantity'];
        }, $cartItems));

        // Check minimum quantity requirement
        if ($rule->min_quantity && $totalQuantity < $rule->min_quantity) {
            return false;
        }

        // Check minimum amount requirement
        if ($rule->min_amount && $totalAmount < $rule->min_amount) {
            return false;
        }

        return true;
    }

    /**
     * Check if a promotion is applicable to cart items
     */
    private function isPromotionApplicable(Promotion $promotion, array $cartItems): bool
    {
        // Check if any cart items match applicable products
        if (!empty($promotion->applicable_products)) {
            $cartProductIds = array_column($cartItems, 'product_id');
            if (empty(array_intersect($cartProductIds, $promotion->applicable_products))) {
                return false;
            }
        }

        return true;
    }

    /**
     * Check if a discount can be applied to a specific item
     */
    private function canApplyDiscountToItem($discount, array $item): bool
    {
        if ($discount instanceof DiscountRule) {
            return $discount->is_stackable && $discount->canBeUsed();
        }

        if ($discount instanceof Promotion) {
            return $discount->isActive();
        }

        return false;
    }

    /**
     * Calculate discount amount for a specific discount
     */
    private function calculateDiscountAmount($discount, float $price, float $quantity): float
    {
        if ($discount instanceof DiscountRule) {
            switch ($discount->type) {
                case 'percentage':
                    return $price * ($discount->value / 100);
                case 'fixed':
                    return $discount->value;
                case 'bundle':
                    // Bundle discounts are handled differently
                    return 0;
            }
        }

        if ($discount instanceof Promotion) {
            // Promotions can contain multiple discount rules
            $totalDiscount = 0;
            foreach ($discount->getDiscountRules() as $rule) {
                $totalDiscount += $this->calculateDiscountAmount($rule, $price, $quantity);
            }
            return $totalDiscount;
        }

        return 0;
    }

    /**
     * Validate discount limits for a customer
     */
    public function validateDiscountLimits(string $discountRuleId, ?string $customerId = null): bool
    {
        $rule = DiscountRule::find($discountRuleId);
        
        if (!$rule || !$rule->canBeUsed()) {
            return false;
        }

        // Check per-customer usage limit
        if ($rule->max_usage_per_customer && $customerId) {
            $customerUsage = DiscountApplication::where('discount_rule_id', $discountRuleId)
                ->whereHas('sale', function ($query) use ($customerId) {
                    // Assuming we'll add customer_id to sales table later
                    // For now, we'll skip this check
                })
                ->count();

            if ($customerUsage >= $rule->max_usage_per_customer) {
                return false;
            }
        }

        return true;
    }
}
