<?php

namespace App\Interfaces\Filament\Widgets;

use App\Domain\Company\Models\Company;
use App\Domain\Product\Models\Product;
use App\Domain\Sales\Models\Sale;
use App\Domain\User\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\DB;

class SystemStatsWidget extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        // Use caching to prevent repeated queries
        $totalCompanies = cache()->remember('dashboard.total_companies', 300, fn() => Company::count());
        $activeCompanies = cache()->remember('dashboard.active_companies', 300, fn() => Company::where('status', 'active')->count());
        $totalUsers = cache()->remember('dashboard.total_users', 300, fn() => User::count());
        $activeUsers = cache()->remember('dashboard.active_users', 300, fn() => User::where('is_active', true)->count());
        $totalProducts = cache()->remember('dashboard.total_products', 300, fn() => Product::count());
        $activeProducts = cache()->remember('dashboard.active_products', 300, fn() => Product::where('is_active', true)->count());
        
        // Get sales statistics with caching
        $totalSales = cache()->remember('dashboard.total_sales', 300, fn() => Sale::count());
        $totalSalesAmount = cache()->remember('dashboard.total_sales_amount', 300, fn() => Sale::sum('total_amount') ?? 0);
        
        // Get recent activity (last 30 days) with caching
        $recentCompanies = cache()->remember('dashboard.recent_companies', 300, fn() => Company::where('created_at', '>=', now()->subDays(30))->count());
        $recentUsers = cache()->remember('dashboard.recent_users', 300, fn() => User::where('created_at', '>=', now()->subDays(30))->count());
        $recentSales = cache()->remember('dashboard.recent_sales', 300, fn() => Sale::where('created_at', '>=', now()->subDays(30))->count());
        $recentRevenue = cache()->remember('dashboard.recent_revenue', 300, fn() => Sale::where('created_at', '>=', now()->subDays(30))->sum('total_amount') ?? 0);
        
        // Calculate growth percentages
        $companiesGrowth = $this->calculateGrowthPercentage($recentCompanies, $totalCompanies);
        $usersGrowth = $this->calculateGrowthPercentage($recentUsers, $totalUsers);
        $salesGrowth = $this->calculateGrowthPercentage($recentSales, $totalSales);

        return [
            Stat::make('Total Companies', $totalCompanies)
                ->description($recentCompanies . ' new this month')
                ->descriptionIcon('heroicon-m-building-office')
                ->color('primary')
                ->chart($this->getCompanyGrowthChart())
                ->extraAttributes([
                    'class' => 'cursor-pointer',
                ]),

            Stat::make('Total Users', $totalUsers)
                ->description($recentUsers . ' new this month')
                ->descriptionIcon('heroicon-m-users')
                ->color('success')
                ->chart($this->getUserGrowthChart()),

            Stat::make('Total Products', $totalProducts)
                ->description($activeProducts . ' active')
                ->descriptionIcon('heroicon-m-cube')
                ->color('info'),

            Stat::make('Total Revenue', 'KSh ' . number_format($totalSalesAmount, 2))
                ->description($recentSales . ' sales this month')
                ->descriptionIcon('heroicon-m-currency-dollar')
                ->color('warning')
                ->chart($this->getRevenueChart()),
        ];
    }

    private function calculateGrowthPercentage($recent, $total): float
    {
        if ($total == 0) return 0;
        return round(($recent / $total) * 100, 1);
    }

    private function getCompanyGrowthChart(): array
    {
        return cache()->remember('dashboard.company_growth_chart', 300, function () {
            $data = [];
            for ($i = 6; $i >= 0; $i--) {
                $date = now()->subDays($i);
                $data[] = Company::whereDate('created_at', $date)->count();
            }
            return $data;
        });
    }

    private function getUserGrowthChart(): array
    {
        return cache()->remember('dashboard.user_growth_chart', 300, function () {
            $data = [];
            for ($i = 6; $i >= 0; $i--) {
                $date = now()->subDays($i);
                $data[] = User::whereDate('created_at', $date)->count();
            }
            return $data;
        });
    }

    private function getRevenueChart(): array
    {
        return cache()->remember('dashboard.revenue_chart', 300, function () {
            $data = [];
            for ($i = 6; $i >= 0; $i--) {
                $date = now()->subDays($i);
                $data[] = Sale::whereDate('created_at', $date)->sum('total_amount') ?? 0;
            }
            return $data;
        });
    }
}
