<?php

namespace App\Application\Sales\Services;

use App\Application\Discount\Services\DiscountService;
use App\Application\Product\Services\PricingService;
use App\Application\Sales\DTOs\CreateSaleDTO;
use App\Domain\Sales\Models\Sale;
use App\Domain\Sales\Models\SaleItem;
use App\Domain\Sales\Repositories\SaleRepositoryInterface;
use App\Domain\Stock\Repositories\StockRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class SalesService
{
    public function __construct(
        private SaleRepositoryInterface $saleRepository,
        private StockRepositoryInterface $stockRepository,
        private PricingService $pricingService,
        private DiscountService $discountService
    ) {}

    public function createSale(CreateSaleDTO $dto): Sale
    {
        return DB::transaction(function () use ($dto) {
            // Step 1: Calculate pricing for each item
            $pricedItems = [];
            $totalSubtotal = 0;
            $totalCost = 0;

            foreach ($dto->items as $item) {
                // Get applicable price based on tier selection
                $pricing = $this->pricingService->getApplicablePrice(
                    $item['product_id'],
                    $dto->branchId,
                    $item['quantity'],
                    $item['selected_tier_id'] ?? null
                );

                // Get current cost price for profit calculation
                $costPrice = $this->pricingService->getCurrentCostPrice(
                    $item['product_id'],
                    $dto->branchId
                );

                $pricedItems[] = [
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $pricing['selling_price'],
                    'original_price' => $pricing['selling_price'],
                    'cost_price' => $costPrice,
                    'selected_tier_id' => $item['selected_tier_id'] ?? null,
                ];

                $totalSubtotal += $pricing['selling_price'] * $item['quantity'];
                $totalCost += $costPrice * $item['quantity'];
            }

            // Step 2: Calculate applicable discounts
            $applicableDiscounts = $this->discountService->getApplicableDiscounts($pricedItems);
            $discountedItems = $this->discountService->calculateStackedDiscounts($pricedItems, $applicableDiscounts);

            // Step 3: Calculate totals after discounts
            $totalDiscountAmount = array_sum(array_column($discountedItems, 'discount_amount'));
            $totalAfterDiscounts = $totalSubtotal - $totalDiscountAmount;
            $taxAmount = $dto->taxAmount ?? 0;
            $finalTotal = $totalAfterDiscounts + $taxAmount;

            // Step 4: Calculate profit
            $profitAmount = $totalAfterDiscounts - $totalCost;
            $profitMargin = $totalAfterDiscounts > 0 ? ($profitAmount / $totalAfterDiscounts) * 100 : 0;

            // Step 5: Create the sale
            $sale = $this->saleRepository->create([
                'company_id' => $dto->companyId,
                'branch_id' => $dto->branchId,
                'user_id' => $dto->userId,
                'total_amount' => $finalTotal,
                'subtotal' => $totalSubtotal,
                'discount' => $dto->discount ?? 0, // Manual discount override
                'total_discount' => $totalDiscountAmount,
                'tax_amount' => $taxAmount,
                'cost_total' => $totalCost,
                'profit_amount' => $profitAmount,
                'profit_margin_percentage' => $profitMargin,
                'status' => $dto->status,
            ]);

            // Step 6: Create sale items with profit data
            foreach ($discountedItems as $item) {
                $profitData = $this->pricingService->calculateProfit(
                    $item['unit_price'],
                    $item['cost_price'] ?? 0,
                    $item['quantity']
                );

                SaleItem::create([
                    'sale_id' => $sale->id,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'original_price' => $item['original_price'],
                    'total_price' => $item['total_price'],
                    'discount_amount' => $item['discount_amount'],
                    'cost_price' => $item['cost_price'] ?? 0,
                    'profit_amount' => $profitData['profit'],
                    'applied_tier_id' => $item['selected_tier_id'] ?? null,
                ]);
            }

            // Step 7: Apply discounts and create discount application records
            $this->discountService->applyDiscountsToSale($sale, $discountedItems);

            // Step 8: Update stock if sale is completed
            if ($dto->status === 'completed') {
                foreach ($discountedItems as $item) {
                    $this->stockRepository->adjustStock(
                        $dto->branchId ?? auth()->user()->branch_id,
                        $item['product_id'],
                        -$item['quantity'], // Negative for sale
                        'sale',
                        $dto->userId
                    );
                }
            }

            return $sale->load(['saleItems.product', 'user', 'branch']);
        });
    }

    public function getSale(string $id): ?Sale
    {
        return $this->saleRepository->findById($id);
    }

    public function getSalesByCompany(string $companyId): Collection
    {
        return $this->saleRepository->findByCompany($companyId);
    }

    public function getSalesByBranch(string $branchId): Collection
    {
        return $this->saleRepository->findByBranch($branchId);
    }

    public function getSalesByUser(string $userId): Collection
    {
        return $this->saleRepository->findByUser($userId);
    }

    public function getSalesByDateRange(string $companyId, string $startDate, string $endDate): Collection
    {
        return $this->saleRepository->getSalesByDateRange($companyId, $startDate, $endDate);
    }

    public function getTotalSalesByUser(string $userId, string $startDate, string $endDate): float
    {
        return $this->saleRepository->getTotalSalesByUser($userId, $startDate, $endDate);
    }

    public function cancelSale(string $id): Sale
    {
        $sale = $this->saleRepository->findById($id);
        
        if ($sale && $sale->isCompleted()) {
            // Restore stock
            foreach ($sale->saleItems as $item) {
                $this->stockRepository->adjustStock(
                    $sale->branch_id,
                    $item->product_id,
                    $item->quantity, // Positive to restore
                    'adjustment',
                    auth()->id()
                );
            }

            $sale->update(['status' => 'cancelled']);
        }

        return $sale;
    }
}
