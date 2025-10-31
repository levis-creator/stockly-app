<?php

namespace App\Interfaces\Filament\Widgets;

use App\Domain\Sales\Models\Sale;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SalesChartWidget extends ChartWidget
{
    protected static ?int $sort = 3;

    protected int | string | array $columnSpan = 'full';

    protected static ?string $heading = 'Sales Performance (Last 30 Days)';

    protected static ?string $maxHeight = '300px';

    public function getDescription(): ?string
    {
        return 'Daily sales count and revenue trends over the past 30 days';
    }

    protected function getData(): array
    {
        $user = Auth::user();
        $companyId = $user->company_id;
        $branchId = $user->branch_id;
        
        // Build base query
        $baseQuery = Sale::query();
        
        if ($companyId) {
            $baseQuery->where('company_id', $companyId);
        }
        
        // If user has branch_id and only VIEW_BRANCH_DATA, filter by branch
        if ($branchId && !$user->can('view_company_data')) {
            $baseQuery->where('branch_id', $branchId);
        }
        
        // Simplified data for performance - just show last 7 days
        $labels = [];
        $salesCount = [];
        $revenue = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $labels[] = $date->format('M j');
            
            // Count and revenue for each day
            $dayCount = (clone $baseQuery)->whereDate('created_at', $date)->count();
            $dayRevenue = (clone $baseQuery)->whereDate('created_at', $date)->sum('total_amount') ?? 0;
            
            $salesCount[] = $dayCount;
            $revenue[] = (float) $dayRevenue;
        }

        return [
            'datasets' => [
                [
                    'label' => 'Sales Count',
                    'data' => $salesCount,
                    'borderColor' => 'rgb(59, 130, 246)',
                    'backgroundColor' => 'rgba(59, 130, 246, 0.1)',
                    'yAxisID' => 'y',
                ],
                [
                    'label' => 'Revenue ($)',
                    'data' => $revenue,
                    'borderColor' => 'rgb(16, 185, 129)',
                    'backgroundColor' => 'rgba(16, 185, 129, 0.1)',
                    'yAxisID' => 'y1',
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }

    protected function getOptions(): array
    {
        return [
            'responsive' => true,
            'maintainAspectRatio' => false,
            'interaction' => [
                'intersect' => false,
                'mode' => 'index',
            ],
            'scales' => [
                'y' => [
                    'type' => 'linear',
                    'display' => true,
                    'position' => 'left',
                    'title' => [
                        'display' => true,
                        'text' => 'Sales Count',
                    ],
                ],
                'y1' => [
                    'type' => 'linear',
                    'display' => true,
                    'position' => 'right',
                    'title' => [
                        'display' => true,
                        'text' => 'Revenue ($)',
                    ],
                    'grid' => [
                        'drawOnChartArea' => false,
                    ],
                ],
            ],
            'plugins' => [
                'legend' => [
                    'display' => true,
                    'position' => 'top',
                ],
                'tooltip' => [
                    'mode' => 'index',
                    'intersect' => false,
                    'callbacks' => [
                        'label' => 'function(context) {
                            if (context.datasetIndex === 0) {
                                return "Sales: " + context.parsed.y;
                            } else {
                                return "Revenue: $" + context.parsed.y.toFixed(2);
                            }
                        }',
                    ],
                ],
            ],
        ];
    }
}
