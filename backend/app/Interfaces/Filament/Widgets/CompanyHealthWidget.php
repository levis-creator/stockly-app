<?php

namespace App\Interfaces\Filament\Widgets;

use App\Domain\Branch\Models\Branch;
use App\Domain\Product\Models\Product;
use App\Domain\Sales\Models\Sale;
use App\Domain\User\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Auth;

class CompanyHealthWidget extends BaseWidget
{
    protected static ?int $sort = 2;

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

        // Company health metrics
        $totalBranches = Branch::where('company_id', $companyId)->count();
        $activeBranches = Branch::where('company_id', $companyId)->where('status', 'active')->count();
        $totalUsers = User::where('company_id', $companyId)->count();
        $activeUsers = User::where('company_id', $companyId)->where('is_active', true)->count();
        
        // Product health
        $totalProducts = Product::where('company_id', $companyId)->count();
        $activeProducts = Product::where('company_id', $companyId)->where('is_active', true)->count();
        
        // Recent activity indicators
        $recentSales = Sale::where('company_id', $companyId)
            ->where('created_at', '>=', now()->subHours(24))
            ->count();
        $recentUsers = User::where('company_id', $companyId)
            ->where('created_at', '>=', now()->subDays(7))
            ->count();

        // Calculate health percentages
        $branchHealth = $totalBranches > 0 ? round(($activeBranches / $totalBranches) * 100) : 0;
        $userHealth = $totalUsers > 0 ? round(($activeUsers / $totalUsers) * 100) : 0;
        $productHealth = $totalProducts > 0 ? round(($activeProducts / $totalProducts) * 100) : 0;

        return [
            Stat::make('Company Status', 'Healthy')
                ->description($totalBranches . ' branches, ' . $totalUsers . ' users')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color($branchHealth > 80 ? 'success' : ($branchHealth > 60 ? 'warning' : 'danger'))
                ->extraAttributes([
                    'class' => 'cursor-pointer',
                ]),

            Stat::make('Active Branches', $activeBranches)
                ->description($branchHealth . '% active rate')
                ->descriptionIcon('heroicon-m-building-office-2')
                ->color($branchHealth > 80 ? 'success' : ($branchHealth > 60 ? 'warning' : 'danger')),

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
