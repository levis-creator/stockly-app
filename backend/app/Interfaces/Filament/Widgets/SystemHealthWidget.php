<?php

namespace App\Interfaces\Filament\Widgets;

use App\Domain\Company\Models\Company;
use App\Domain\Product\Models\Product;
use App\Domain\Sales\Models\Sale;
use App\Domain\User\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\DB;

class SystemHealthWidget extends BaseWidget
{
    protected static ?int $sort = 2;

    protected function getStats(): array
    {
        // System health metrics
        $totalCompanies = Company::count();
        $activeCompanies = Company::where('status', 'active')->count();
        $totalUsers = User::count();
        $activeUsers = User::where('is_active', true)->count();
        
        // Database health
        $totalProducts = Product::count();
        $activeProducts = Product::where('is_active', true)->count();
        
        // Recent activity indicators
        $recentSales = Sale::where('created_at', '>=', now()->subHours(24))->count();
        $recentUsers = User::where('created_at', '>=', now()->subDays(7))->count();

        // Calculate health percentages
        $companyHealth = $totalCompanies > 0 ? round(($activeCompanies / $totalCompanies) * 100) : 0;
        $userHealth = $totalUsers > 0 ? round(($activeUsers / $totalUsers) * 100) : 0;
        $productHealth = $totalProducts > 0 ? round(($activeProducts / $totalProducts) * 100) : 0;

        return [
            Stat::make('System Status', 'Healthy')
                ->description($totalCompanies . ' companies, ' . $totalUsers . ' users')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color($companyHealth > 80 ? 'success' : ($companyHealth > 60 ? 'warning' : 'danger'))
                ->extraAttributes([
                    'class' => 'cursor-pointer',
                ]),

            Stat::make('Active Companies', $activeCompanies)
                ->description($companyHealth . '% active rate')
                ->descriptionIcon('heroicon-m-building-office')
                ->color($companyHealth > 80 ? 'success' : ($companyHealth > 60 ? 'warning' : 'danger')),

            Stat::make('Active Users', $activeUsers)
                ->description($userHealth . '% active rate')
                ->descriptionIcon('heroicon-m-users')
                ->color($userHealth > 80 ? 'success' : ($userHealth > 60 ? 'warning' : 'danger')),

            Stat::make('Recent Activity', $recentSales . ' sales')
                ->description($recentUsers . ' new users this week')
                ->descriptionIcon('heroicon-m-chart-bar')
                ->color('info'),
        ];
    }
}
