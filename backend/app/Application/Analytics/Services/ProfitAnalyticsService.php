<?php

namespace App\Application\Analytics\Services;

use App\Domain\Sales\Models\Sale;
use App\Domain\Sales\Models\SaleItem;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class ProfitAnalyticsService
{
    /**
     * Get profitability by product
     */
    public function getProductProfitability(string $productId, ?string $startDate = null, ?string $endDate = null): array
    {
        $query = SaleItem::where('product_id', $productId)
            ->whereHas('sale', function ($q) {
                $q->where('status', 'completed');
            });

        if ($startDate) {
            $query->whereHas('sale', function ($q) use ($startDate) {
                $q->where('created_at', '>=', $startDate);
            });
        }

        if ($endDate) {
            $query->whereHas('sale', function ($q) use ($endDate) {
                $q->where('created_at', '<=', $endDate);
            });
        }

        $items = $query->get();

        $totalRevenue = $items->sum('total_price');
        $totalCost = $items->sum(function ($item) {
            return $item->cost_price * $item->quantity;
        });
        $totalProfit = $items->sum('profit_amount');
        $totalQuantity = $items->sum('quantity');

        return [
            'product_id' => $productId,
            'total_revenue' => $totalRevenue,
            'total_cost' => $totalCost,
            'total_profit' => $totalProfit,
            'profit_margin' => $totalRevenue > 0 ? ($totalProfit / $totalRevenue) * 100 : 0,
            'total_quantity_sold' => $totalQuantity,
            'average_profit_per_unit' => $totalQuantity > 0 ? $totalProfit / $totalQuantity : 0,
            'sales_count' => $items->count(),
        ];
    }

    /**
     * Get profitability by branch
     */
    public function getBranchProfitability(string $branchId, ?string $startDate = null, ?string $endDate = null): array
    {
        $query = Sale::where('branch_id', $branchId)
            ->where('status', 'completed');

        if ($startDate) {
            $query->where('created_at', '>=', $startDate);
        }

        if ($endDate) {
            $query->where('created_at', '<=', $endDate);
        }

        $sales = $query->get();

        $totalRevenue = $sales->sum('total_amount');
        $totalCost = $sales->sum('cost_total');
        $totalProfit = $sales->sum('profit_amount');
        $totalDiscounts = $sales->sum('total_discount');

        return [
            'branch_id' => $branchId,
            'total_revenue' => $totalRevenue,
            'total_cost' => $totalCost,
            'total_profit' => $totalProfit,
            'total_discounts' => $totalDiscounts,
            'profit_margin' => $totalRevenue > 0 ? ($totalProfit / $totalRevenue) * 100 : 0,
            'sales_count' => $sales->count(),
            'average_sale_value' => $sales->count() > 0 ? $totalRevenue / $sales->count() : 0,
        ];
    }

    /**
     * Get profitability by category (if product categories exist)
     */
    public function getCategoryProfitability(string $categoryId, ?string $startDate = null, ?string $endDate = null): array
    {
        // This would require a product categories table
        // For now, return empty array
        return [
            'category_id' => $categoryId,
            'total_revenue' => 0,
            'total_cost' => 0,
            'total_profit' => 0,
            'profit_margin' => 0,
            'sales_count' => 0,
        ];
    }

    /**
     * Get profit trends over time
     */
    public function getProfitTrends(?string $startDate = null, ?string $endDate = null, string $groupBy = 'day'): Collection
    {
        $query = Sale::where('status', 'completed');

        if ($startDate) {
            $query->where('created_at', '>=', $startDate);
        }

        if ($endDate) {
            $query->where('created_at', '<=', $endDate);
        }

        $dateFormat = match ($groupBy) {
            'hour' => '%Y-%m-%d %H:00:00',
            'day' => '%Y-%m-%d',
            'week' => '%Y-%u',
            'month' => '%Y-%m',
            'year' => '%Y',
            default => '%Y-%m-%d',
        };

        return $query->select(
            DB::raw("DATE_FORMAT(created_at, '{$dateFormat}') as period"),
            DB::raw('SUM(total_amount) as revenue'),
            DB::raw('SUM(cost_total) as cost'),
            DB::raw('SUM(profit_amount) as profit'),
            DB::raw('COUNT(*) as sales_count')
        )
        ->groupBy('period')
        ->orderBy('period')
        ->get();
    }

    /**
     * Get top profitable products
     */
    public function getTopProfitableProducts(int $limit = 10, ?string $startDate = null, ?string $endDate = null): Collection
    {
        $query = SaleItem::whereHas('sale', function ($q) {
            $q->where('status', 'completed');
        });

        if ($startDate) {
            $query->whereHas('sale', function ($q) use ($startDate) {
                $q->where('created_at', '>=', $startDate);
            });
        }

        if ($endDate) {
            $query->whereHas('sale', function ($q) use ($endDate) {
                $q->where('created_at', '<=', $endDate);
            });
        }

        return $query->select(
            'product_id',
            DB::raw('SUM(total_price) as total_revenue'),
            DB::raw('SUM(cost_price * quantity) as total_cost'),
            DB::raw('SUM(profit_amount) as total_profit'),
            DB::raw('SUM(quantity) as total_quantity'),
            DB::raw('COUNT(*) as sales_count')
        )
        ->with('product')
        ->groupBy('product_id')
        ->orderBy('total_profit', 'desc')
        ->limit($limit)
        ->get();
    }

    /**
     * Get low margin products
     */
    public function getLowMarginProducts(float $threshold = 10.0, ?string $startDate = null, ?string $endDate = null): Collection
    {
        $query = SaleItem::whereHas('sale', function ($q) {
            $q->where('status', 'completed');
        });

        if ($startDate) {
            $query->whereHas('sale', function ($q) use ($startDate) {
                $q->where('created_at', '>=', $startDate);
            });
        }

        if ($endDate) {
            $query->whereHas('sale', function ($q) use ($endDate) {
                $q->where('created_at', '<=', $endDate);
            });
        }

        return $query->select(
            'product_id',
            DB::raw('SUM(total_price) as total_revenue'),
            DB::raw('SUM(cost_price * quantity) as total_cost'),
            DB::raw('SUM(profit_amount) as total_profit'),
            DB::raw('AVG((profit_amount / total_price) * 100) as avg_margin_percentage')
        )
        ->with('product')
        ->groupBy('product_id')
        ->having('avg_margin_percentage', '<', $threshold)
        ->orderBy('avg_margin_percentage', 'asc')
        ->get();
    }

    /**
     * Get overall profit summary
     */
    public function getProfitSummary(?string $startDate = null, ?string $endDate = null): array
    {
        $query = Sale::where('status', 'completed');

        if ($startDate) {
            $query->where('created_at', '>=', $startDate);
        }

        if ($endDate) {
            $query->where('created_at', '<=', $endDate);
        }

        $sales = $query->get();

        $totalRevenue = $sales->sum('total_amount');
        $totalCost = $sales->sum('cost_total');
        $totalProfit = $sales->sum('profit_amount');
        $totalDiscounts = $sales->sum('total_discount');
        $totalTax = $sales->sum('tax_amount');

        return [
            'total_revenue' => $totalRevenue,
            'total_cost' => $totalCost,
            'total_profit' => $totalProfit,
            'total_discounts' => $totalDiscounts,
            'total_tax' => $totalTax,
            'profit_margin' => $totalRevenue > 0 ? ($totalProfit / $totalRevenue) * 100 : 0,
            'sales_count' => $sales->count(),
            'average_sale_value' => $sales->count() > 0 ? $totalRevenue / $sales->count() : 0,
            'average_profit_per_sale' => $sales->count() > 0 ? $totalProfit / $sales->count() : 0,
        ];
    }
}
