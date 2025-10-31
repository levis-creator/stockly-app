<?php

namespace App\Interfaces\Filament\Pages;

use Filament\Pages\Dashboard as BaseDashboard;

class CompanyAdminDashboard extends BaseDashboard
{
    protected static ?string $navigationIcon = 'heroicon-o-building-office';

    protected static ?string $title = 'Company Admin Dashboard';

    protected static ?string $navigationLabel = 'Company Admin';

    protected static ?string $navigationGroup = 'Administration';

    protected static ?int $navigationSort = 1;

    protected static ?string $slug = 'company-admin';

    public static function canAccess(): bool
    {
        $user = auth()->user();
        return $user?->hasRole(['admin', 'company_admin']) ?? false;
    }

    public static function shouldRegisterNavigation(): bool
    {
        return static::canAccess();
    }

    public static function getNavigationLabel(): string
    {
        if (!static::canAccess()) {
            return '';
        }
        return parent::getNavigationLabel() ?? static::$navigationLabel ?? 'Company Admin';
    }

    public static function getNavigationIcon(): ?string
    {
        if (!static::canAccess()) {
            return null;
        }
        return parent::getNavigationIcon() ?? static::$navigationIcon;
    }

    public static function getNavigationGroup(): ?string
    {
        if (!static::canAccess()) {
            return null;
        }
        return parent::getNavigationGroup() ?? static::$navigationGroup;
    }

    public static function getUrl(array $parameters = [], bool $isAbsolute = true, ?string $panel = null, ?\Illuminate\Database\Eloquent\Model $tenant = null): string
    {
        // Always wrap in try-catch because route might not exist if it wasn't registered
        try {
            // Check if we can access - if not, route definitely won't exist
            if (!static::canAccess()) {
                // Route doesn't exist because access is denied, return dashboard URL as fallback
                return \App\Interfaces\Filament\Pages\Dashboard::getUrl([], $isAbsolute, $panel ?? 'admin', $tenant);
            }
            
            // Try to get the URL - route might not exist if registration happened before user was authenticated
            return parent::getUrl($parameters, $isAbsolute, $panel ?? 'admin', $tenant);
        } catch (\Symfony\Component\Routing\Exception\RouteNotFoundException $e) {
            // Route doesn't exist, return dashboard URL as fallback
            try {
                return \App\Interfaces\Filament\Pages\Dashboard::getUrl([], $isAbsolute, $panel ?? 'admin', $tenant);
            } catch (\Exception $fallbackException) {
                // Last resort fallback
                $panelInstance = \Filament\Facades\Filament::getPanel($panel ?? 'admin');
                return ($isAbsolute ? $panelInstance->getUrl() : '') . '/admin';
            }
        }
    }

    public function getWidgets(): array
    {
        return [
            \App\Interfaces\Filament\Widgets\CompanyStatsWidget::class,
            \App\Interfaces\Filament\Widgets\CompanyHealthWidget::class,
            \App\Interfaces\Filament\Widgets\BranchOverviewWidget::class,
            \App\Interfaces\Filament\Widgets\SalesChartWidget::class,
            \App\Interfaces\Filament\Widgets\LowStockWidget::class,
            \App\Interfaces\Filament\Widgets\RecentActivityWidget::class,
            \App\Interfaces\Filament\Widgets\QuickActionsWidget::class,
            \App\Interfaces\Filament\Widgets\UserManagementWidget::class,
        ];
    }

    public function getColumns(): int | string | array
    {
        return [
            'sm' => 1,
            'md' => 2,
            'lg' => 3,
            'xl' => 4,
        ];
    }

    public function getTitle(): string
    {
        return 'Company Admin Dashboard';
    }

    public function getHeading(): string
    {
        $user = auth()->user();
        $company = $user->company;
        return $company ? "{$company->name} Administration" : 'Company Administration';
    }

    public function getSubheading(): string
    {
        return 'Manage your company\'s operations, users, inventory, and performance analytics';
    }
}
