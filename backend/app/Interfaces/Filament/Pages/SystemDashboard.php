<?php

namespace App\Interfaces\Filament\Pages;

use Filament\Pages\Dashboard as BaseDashboard;

class SuperAdminDashboard extends BaseDashboard
{
    protected static ?string $navigationIcon = 'heroicon-o-shield-check';

    protected static ?string $title = 'Super Admin Dashboard';

    protected static ?string $navigationLabel = 'Super Admin';

    protected static ?string $navigationGroup = 'Administration';

    protected static ?int $navigationSort = 0;

    protected static ?string $slug = 'super-admin';

    public static function canAccess(): bool
    {
        return auth()->user()?->hasRole('super_admin') ?? false;
    }

    public static function shouldRegisterNavigation(): bool
    {
        return static::canAccess();
    }

    public function getWidgets(): array
    {
        return [
            \App\Interfaces\Filament\Widgets\SystemHealthWidget::class,
            \App\Interfaces\Filament\Widgets\SystemStatsWidget::class,
            \App\Interfaces\Filament\Widgets\AdminManagementWidget::class,
            \App\Interfaces\Filament\Widgets\SystemAnalyticsWidget::class,
            \App\Interfaces\Filament\Widgets\QuickActionsWidget::class,
            \App\Interfaces\Filament\Widgets\CompanyOverviewWidget::class,
            \App\Interfaces\Filament\Widgets\RecentActivityWidget::class,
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
        return 'Super Admin Dashboard';
    }

    public function getHeading(): string
    {
        return 'System Administration & Monitoring';
    }

    public function getSubheading(): string
    {
        return 'Comprehensive system overview, health monitoring, and administrative controls';
    }
}
