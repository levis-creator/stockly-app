<?php

namespace App\Interfaces\Filament\Widgets;

use App\Application\Analytics\Services\ProfitAnalyticsService;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class ProfitOverviewWidget extends BaseWidget
{
    protected function getStats(): array
    {
        $profitService = app(ProfitAnalyticsService::class);
        
        // Get profit summary for current month
        $startDate = now()->startOfMonth();
        $endDate = now()->endOfMonth();
        
        $summary = $profitService->getProfitSummary($startDate->toDateString(), $endDate->toDateString());
        
        return [
            Stat::make('Total Revenue', '$' . number_format($summary['total_revenue'], 2))
                ->description('This month')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('success'),
                
            Stat::make('Total Profit', '$' . number_format($summary['total_profit'], 2))
                ->description('This month')
                ->descriptionIcon('heroicon-m-currency-dollar')
                ->color('success'),
                
            Stat::make('Profit Margin', number_format($summary['profit_margin'], 1) . '%')
                ->description('Average margin')
                ->descriptionIcon('heroicon-m-chart-pie')
                ->color($summary['profit_margin'] > 20 ? 'success' : ($summary['profit_margin'] > 10 ? 'warning' : 'danger')),
                
            Stat::make('Sales Count', number_format($summary['sales_count']))
                ->description('This month')
                ->descriptionIcon('heroicon-m-shopping-cart')
                ->color('info'),
        ];
    }
}
