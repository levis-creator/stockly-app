<?php

namespace App\Interfaces\Filament\Widgets;

use App\Application\Analytics\Services\ProfitAnalyticsService;
use Filament\Widgets\ChartWidget;

class TopProfitableProductsWidget extends ChartWidget
{
    protected static ?string $heading = 'Top Profitable Products';

    protected static ?int $sort = 2;

    protected function getData(): array
    {
        $profitService = app(ProfitAnalyticsService::class);
        
        // Get top 5 profitable products for current month
        $startDate = now()->startOfMonth();
        $endDate = now()->endOfMonth();
        
        $topProducts = $profitService->getTopProfitableProducts(5, $startDate->toDateString(), $endDate->toDateString());
        
        return [
            'datasets' => [
                [
                    'label' => 'Profit ($)',
                    'data' => $topProducts->pluck('total_profit')->toArray(),
                    'backgroundColor' => [
                        'rgba(34, 197, 94, 0.8)',
                        'rgba(59, 130, 246, 0.8)',
                        'rgba(168, 85, 247, 0.8)',
                        'rgba(245, 158, 11, 0.8)',
                        'rgba(239, 68, 68, 0.8)',
                    ],
                    'borderColor' => [
                        'rgb(34, 197, 94)',
                        'rgb(59, 130, 246)',
                        'rgb(168, 85, 247)',
                        'rgb(245, 158, 11)',
                        'rgb(239, 68, 68)',
                    ],
                    'borderWidth' => 2,
                ],
            ],
            'labels' => $topProducts->pluck('product.name')->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
