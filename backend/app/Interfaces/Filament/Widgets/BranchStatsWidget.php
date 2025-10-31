<?php

namespace App\Interfaces\Filament\Widgets;

use App\Domain\Branch\Enums\BranchStatus;
use App\Domain\Branch\Models\Branch;
use App\Domain\Product\Models\Product;
use App\Domain\Sales\Models\Sale;
use App\Domain\Stock\Models\BranchStock;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Auth;

class BranchStatsWidget extends BaseWidget
{
    protected static ?int $sort = 1;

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

        // Branch-specific metrics
        $branchQuery = BranchStock::where('company_id', $companyId);
        if ($branchId) {
            $branchQuery->where('branch_id', $branchId);
        }
        
        $totalStockItems = $branchQuery->count();
        $lowStockItems = $branchQuery->where('qty_on_hand', '<=', 10)->count();
        
        // Sales metrics for the branch
        $salesQuery = Sale::where('company_id', $companyId);
        if ($branchId) {
            $salesQuery->where('branch_id', $branchId);
        }
        
        $totalSales = $salesQuery->count();
        $totalRevenue = $salesQuery->sum('total_amount') ?? 0;
        
        // Recent activity (last 7 days)
        $recentSales = $salesQuery->where('created_at', '>=', now()->subDays(7))->count();
        $recentRevenue = $salesQuery->where('created_at', '>=', now()->subDays(7))->sum('total_amount') ?? 0;

        $branch = $branchId ? Branch::find($branchId) : null;
        $branchName = $branch ? $branch->name : 'All Branches';

        return [
            Stat::make('Branch', $branchName)
                ->description($branch ? $branch->status->value : 'Multiple branches')
                ->descriptionIcon('heroicon-m-building-storefront')
                ->color($branch && $branch->status === BranchStatus::ACTIVE ? 'success' : 'info')
                ->extraAttributes([
                    'class' => 'cursor-pointer',
                ]),

            Stat::make('Stock Items', $totalStockItems)
                ->description($lowStockItems . ' low stock')
                ->descriptionIcon('heroicon-m-cube')
                ->color($lowStockItems > 0 ? 'warning' : 'success'),

            Stat::make('Total Sales', $totalSales)
                ->description($recentSales . ' this week')
                ->descriptionIcon('heroicon-m-chart-bar')
                ->color('primary'),

            Stat::make('Revenue', 'KSh ' . number_format($totalRevenue, 2))
                ->description('KSh ' . number_format($recentRevenue, 2) . ' this week')
                ->descriptionIcon('heroicon-m-currency-dollar')
                ->color('success'),
        ];
    }
}
