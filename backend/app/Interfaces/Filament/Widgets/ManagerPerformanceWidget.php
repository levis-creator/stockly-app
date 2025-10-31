<?php

namespace App\Interfaces\Filament\Widgets;

use App\Domain\Product\Models\Product;
use App\Domain\Sales\Models\Sale;
use App\Domain\Stock\Models\BranchStock;
use App\Domain\User\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Auth;

class ManagerPerformanceWidget extends BaseWidget
{
    protected static ?int $sort = 2;

    protected function getStats(): array
    {
        $user = Auth::user();
        $companyId = $user->company_id;
        $branchId = $user->branch_id;
        
        if (!$companyId) {
            return [
                Stat::make('No Company', 'N/A')
                    ->description('User not assigned to any company')
                    ->descriptionIcon('heroicon-m-exclamation-triangle')
                    ->color('warning'),
            ];
        }

        // Build queries based on permissions
        $salesQuery = Sale::where('company_id', $companyId);
        $stockQuery = BranchStock::where('company_id', $companyId);
        $usersQuery = User::where('company_id', $companyId);
        
        // If user has branch_id and only VIEW_BRANCH_DATA, filter by branch
        if ($branchId && !$user->can('view_company_data')) {
            $salesQuery->where('branch_id', $branchId);
            $stockQuery->where('branch_id', $branchId);
            $usersQuery->where('branch_id', $branchId);
        }
        
        // Key Performance Indicators
        $totalProducts = Product::where('company_id', $companyId)->where('is_active', true)->count();
        $lowStockItems = (clone $stockQuery)->where('qty_on_hand', '<=', 10)->count();
        $outOfStockItems = (clone $stockQuery)->where('qty_on_hand', '<=', 0)->count();
        
        $activeUsers = (clone $usersQuery)->where('is_active', true)->count();
        $totalUsers = (clone $usersQuery)->count();
        
        // Today's completion rate (sales vs target - using a simple heuristic)
        $todaySales = (clone $salesQuery)->whereDate('created_at', today())->count();
        // Assuming 50 sales/day as a baseline target (can be made configurable)
        $dailyTarget = 50;
        $completionRate = $dailyTarget > 0 ? min(100, ($todaySales / $dailyTarget) * 100) : 0;
        
        // Pending refunds
        $pendingRefunds = (clone $salesQuery)
            ->where('status', 'refunded')
            ->whereDate('updated_at', '>=', now()->subDays(7))
            ->count();

        return [
            Stat::make('Low Stock Items', $lowStockItems)
                ->description($outOfStockItems . ' out of stock')
                ->descriptionIcon($lowStockItems > 0 ? 'heroicon-m-exclamation-triangle' : 'heroicon-m-check-circle')
                ->color($lowStockItems > 0 ? 'warning' : 'success'),

            Stat::make('Active Products', $totalProducts)
                ->description($lowStockItems . ' need restocking')
                ->descriptionIcon('heroicon-m-cube')
                ->color('info'),

            Stat::make('Team Members', $activeUsers)
                ->description($totalUsers . ' total users')
                ->descriptionIcon('heroicon-m-users')
                ->color('primary'),

            Stat::make('Today\'s Progress', round($completionRate) . '%')
                ->description($todaySales . ' / ' . $dailyTarget . ' target')
                ->descriptionIcon($completionRate >= 80 ? 'heroicon-m-check-circle' : 'heroicon-m-clock')
                ->color($completionRate >= 80 ? 'success' : ($completionRate >= 50 ? 'warning' : 'danger')),
        ];
    }
}

