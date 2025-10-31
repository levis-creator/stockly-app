<?php

namespace App\Interfaces\Filament\Widgets;

use App\Domain\Company\Enums\CompanyStatus;
use App\Domain\Company\Models\Company;
use App\Domain\Product\Models\Product;
use App\Domain\Sales\Models\Sale;
use App\Domain\User\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Auth;

class CompanyStatsWidget extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $user = Auth::user();
        $companyId = $user->company_id;
        
        if (!$companyId) {
            return [
                Stat::make('No Company', 'N/A')
                    ->description('User not assigned to any company')
                    ->descriptionIcon('heroicon-m-exclamation-triangle')
                    ->color('warning'),
            ];
        }

        $company = Company::find($companyId);
        
        // Company-specific metrics
        $totalUsers = User::where('company_id', $companyId)->count();
        $activeUsers = User::where('company_id', $companyId)->where('is_active', true)->count();
        $totalProducts = Product::where('company_id', $companyId)->count();
        $activeProducts = Product::where('company_id', $companyId)->where('is_active', true)->count();
        
        // Sales metrics for the company
        $totalSales = Sale::where('company_id', $companyId)->count();
        $totalRevenue = Sale::where('company_id', $companyId)->sum('total_amount') ?? 0;
        
        // Recent activity (last 30 days)
        $recentSales = Sale::where('company_id', $companyId)
            ->where('created_at', '>=', now()->subDays(30))
            ->count();
        $recentRevenue = Sale::where('company_id', $companyId)
            ->where('created_at', '>=', now()->subDays(30))
            ->sum('total_amount') ?? 0;

        return [
            Stat::make('Company', $company->name ?? 'Unknown')
                ->description($company->status?->value ?? 'Unknown status')
                ->descriptionIcon('heroicon-m-building-office')
                ->color($company->status === CompanyStatus::ACTIVE ? 'success' : 'warning')
                ->extraAttributes([
                    'class' => 'cursor-pointer',
                ]),

            Stat::make('Total Users', $totalUsers)
                ->description($activeUsers . ' active')
                ->descriptionIcon('heroicon-m-users')
                ->color('primary'),

            Stat::make('Total Products', $totalProducts)
                ->description($activeProducts . ' active')
                ->descriptionIcon('heroicon-m-cube')
                ->color('info'),

            Stat::make('Total Revenue', 'KSh ' . number_format($totalRevenue, 2))
                ->description($recentSales . ' sales this month')
                ->descriptionIcon('heroicon-m-currency-dollar')
                ->color('success'),
        ];
    }
}
