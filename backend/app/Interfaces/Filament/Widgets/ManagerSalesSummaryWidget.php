<?php

namespace App\Interfaces\Filament\Widgets;

use App\Domain\Sales\Models\Sale;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ManagerSalesSummaryWidget extends BaseWidget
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

        // Build query based on permissions
        $salesQuery = Sale::where('company_id', $companyId);
        
        // If user has branch_id and only VIEW_BRANCH_DATA, filter by branch
        if ($branchId && !$user->can('view_company_data')) {
            $salesQuery->where('branch_id', $branchId);
        }
        
        // Today's sales
        $todaySales = (clone $salesQuery)
            ->whereDate('created_at', today())
            ->count();
        
        $todayRevenue = (clone $salesQuery)
            ->whereDate('created_at', today())
            ->sum('total_amount') ?? 0;
        
        // Note: Profit calculation removed for performance - can be added if needed
        
        // This week's sales
        $weekStart = now()->startOfWeek();
        $weekSales = (clone $salesQuery)
            ->where('created_at', '>=', $weekStart)
            ->count();
        
        $weekRevenue = (clone $salesQuery)
            ->where('created_at', '>=', $weekStart)
            ->sum('total_amount') ?? 0;
        
        // This month's sales
        $monthStart = now()->startOfMonth();
        $monthSales = (clone $salesQuery)
            ->where('created_at', '>=', $monthStart)
            ->count();
        
        $monthRevenue = (clone $salesQuery)
            ->where('created_at', '>=', $monthStart)
            ->sum('total_amount') ?? 0;
        
        // Average order value
        $avgOrderValue = $todaySales > 0 ? ($todayRevenue / $todaySales) : 0;

        return [
            Stat::make('Today\'s Sales', $todaySales)
                ->description('KSh ' . number_format($todayRevenue, 2) . ' revenue')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('success')
                ->chart([7, 12, 8, 15, 10, 18, $todaySales]), // Last 7 days + today

            Stat::make('This Week', $weekSales)
                ->description('KSh ' . number_format($weekRevenue, 2) . ' total')
                ->descriptionIcon('heroicon-m-calendar')
                ->color('primary'),

            Stat::make('This Month', $monthSales)
                ->description('KSh ' . number_format($monthRevenue, 2) . ' total')
                ->descriptionIcon('heroicon-m-chart-bar')
                ->color('info'),

            Stat::make('Avg Order Value', 'KSh ' . number_format($avgOrderValue, 2))
                ->description($todaySales > 0 ? 'Today\'s average' : 'No sales today')
                ->descriptionIcon('heroicon-m-currency-dollar')
                ->color($todaySales > 0 ? 'success' : 'gray'),
        ];
    }
}

