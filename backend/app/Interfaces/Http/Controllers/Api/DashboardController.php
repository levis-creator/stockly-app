<?php

namespace App\Interfaces\Http\Controllers\Api;

use App\Domain\Product\Models\Product;
use App\Domain\Sales\Models\Sale;
use App\Domain\Stock\Models\BranchStock;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function summary(Request $request): JsonResponse
    {
        $user = $request->user();
        $companyId = $user->company_id;
        $branchId = $user->branch_id;

        if (!$companyId) {
            return response()->json([
                'success' => false,
                'message' => 'User not assigned to a company',
            ], 400);
        }

        // Build sales query based on permissions
        $salesQuery = Sale::where('company_id', $companyId);
        
        // If user has branch_id and limited permissions, filter by branch
        if ($branchId && !$user->can('view_company_data') && $user->can('view_branch_data')) {
            $salesQuery->where('branch_id', $branchId);
        }

        // Today's sales
        $todaySales = (clone $salesQuery)
            ->whereDate('created_at', today())
            ->count();
        
        $todayRevenue = (clone $salesQuery)
            ->whereDate('created_at', today())
            ->sum('total_amount') ?? 0;

        // Low stock count
        $stockQuery = BranchStock::where('company_id', $companyId);
        if ($branchId && !$user->can('view_company_data')) {
            $stockQuery->where('branch_id', $branchId);
        }
        $lowStockCount = (clone $stockQuery)
            ->where('qty_on_hand', '<=', 10)
            ->count();

        // Recent activity (sales in last 7 days)
        $recentActivityCount = (clone $salesQuery)
            ->where('created_at', '>=', now()->subDays(7))
            ->count();

        // Total products
        $productsQuery = Product::where('company_id', $companyId);
        if ($branchId && !$user->can('view_company_data')) {
            $productsQuery->where('branch_id', $branchId);
        }
        $totalProducts = $productsQuery->where('is_active', true)->count();

        // Get branch name if available
        $branchName = null;
        if ($branchId) {
            $branch = \App\Domain\Branch\Models\Branch::find($branchId);
            $branchName = $branch?->name;
        }

        return response()->json([
            'success' => true,
            'data' => [
                'today_sales' => [
                    'count' => $todaySales,
                    'revenue' => round($todayRevenue, 2),
                ],
                'low_stock_count' => $lowStockCount,
                'recent_activity_count' => $recentActivityCount,
                'total_products' => $totalProducts,
                'branch_id' => $branchId,
                'branch_name' => $branchName,
            ],
            'message' => 'Dashboard summary retrieved successfully',
        ]);
    }
}

