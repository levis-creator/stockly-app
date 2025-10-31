<?php

namespace App\Interfaces\Filament\Pages;

use Filament\Pages\Dashboard as BaseDashboard;

class Dashboard extends BaseDashboard
{
    protected static ?string $navigationIcon = 'heroicon-o-home';

    protected static ?string $title = 'Dashboard';

    protected static ?string $navigationLabel = 'Dashboard';

    protected static ?int $navigationSort = 1;

    public function getWidgets(): array
    {
        $user = auth()->user();
        
        // Priority 1: Role-based dashboards (check specific roles first)
        if ($user->hasRole('super_admin')) {
            return $this->getSuperAdminWidgets();
        }
        
        if ($user->hasRole(['admin', 'company_admin'])) {
            return $this->getAdminWidgets();
        }
        
        if ($user->hasRole('manager')) {
            return $this->getManagerWidgets();
        }
        
        // Check for other standard roles (cashier, inventory_staff, etc.)
        $standardRoles = ['cashier', 'inventory_staff', 'accountant', 'store_supervisor', 'sales_staff', 'stock_auditor', 'supply_manager'];
        $hasStandardRole = false;
        foreach ($standardRoles as $role) {
            if ($user->hasRole($role)) {
                $hasStandardRole = true;
                break;
            }
        }
        
        if ($hasStandardRole) {
            return $this->getUserWidgets();
        }
        
        // Priority 2: Fallback to admin dashboard if user has access_admin permission
        // (for custom roles or roles not covered above)
        if ($user->can('access_admin')) {
            // Determine widget set based on permissions
            if ($user->can('view_all_data')) {
                return $this->getSuperAdminWidgets();
            } elseif ($user->can('manage_users')) {
                return $this->getAdminWidgets();
            } else {
                // Admin users with access_admin but limited permissions
                return $this->getAdminAccessWidgets();
            }
        }
        
        // Default fallback for users without admin access
        return $this->getUserWidgets();
    }

    protected function getSuperAdminWidgets(): array
    {
        return [
            \App\Interfaces\Filament\Widgets\SystemStatsWidget::class,
            \App\Interfaces\Filament\Widgets\SystemHealthWidget::class,
            \App\Interfaces\Filament\Widgets\CompanyOverviewWidget::class,
            \App\Interfaces\Filament\Widgets\SalesChartWidget::class,
            \App\Interfaces\Filament\Widgets\LowStockWidget::class,
            \App\Interfaces\Filament\Widgets\RecentActivityWidget::class,
            \App\Interfaces\Filament\Widgets\QuickActionsWidget::class,
        ];
    }

    protected function getAdminWidgets(): array
    {
        $user = auth()->user();
        $widgets = [
            \App\Interfaces\Filament\Widgets\CompanyStatsWidget::class,
            \App\Interfaces\Filament\Widgets\CompanyHealthWidget::class,
            \App\Interfaces\Filament\Widgets\InventoryOverviewWidget::class,
            \App\Interfaces\Filament\Widgets\SalesChartWidget::class,
            \App\Interfaces\Filament\Widgets\ProfitOverviewWidget::class,
            \App\Interfaces\Filament\Widgets\LowStockWidget::class,
            \App\Interfaces\Filament\Widgets\RecentActivityWidget::class,
        ];
        
        // Add user management widget if user has permission
        if ($user->can('manage_users')) {
            $widgets[] = \App\Interfaces\Filament\Widgets\UserManagementWidget::class;
        }
        
        // Add quick actions at the end
        $widgets[] = \App\Interfaces\Filament\Widgets\QuickActionsWidget::class;
        
        return $widgets;
    }

    /**
     * Widget configuration for users with access_admin permission but limited admin roles
     * Shows branch-level stats only - no sensitive company-wide information
     */
    protected function getAdminAccessWidgets(): array
    {
        $user = auth()->user();
        $widgets = [
            // Branch-level statistics (no company-wide sensitive data)
            \App\Interfaces\Filament\Widgets\BranchStatsWidget::class,
            
            // Branch-scoped inventory and sales data
            \App\Interfaces\Filament\Widgets\InventoryOverviewWidget::class,
            \App\Interfaces\Filament\Widgets\SalesChartWidget::class,
            \App\Interfaces\Filament\Widgets\LowStockWidget::class,
            \App\Interfaces\Filament\Widgets\RecentSalesWidget::class,
        ];
        
        // Add user activity widget if they can view users
        if ($user->can('manage_users')) {
            $widgets[] = \App\Interfaces\Filament\Widgets\UserActivityWidget::class;
        }
        
        // Add quick actions at the end
        $widgets[] = \App\Interfaces\Filament\Widgets\QuickActionsWidget::class;
        
        return $widgets;
    }

    protected function getManagerWidgets(): array
    {
        return [
            \App\Interfaces\Filament\Widgets\ManagerSalesSummaryWidget::class,
            \App\Interfaces\Filament\Widgets\ManagerPerformanceWidget::class,
            \App\Interfaces\Filament\Widgets\SalesChartWidget::class,
            \App\Interfaces\Filament\Widgets\RecentSalesWidget::class,
            \App\Interfaces\Filament\Widgets\InventoryOverviewWidget::class,
            \App\Interfaces\Filament\Widgets\LowStockWidget::class,
            \App\Interfaces\Filament\Widgets\StaffActivityWidget::class,
            \App\Interfaces\Filament\Widgets\QuickActionsWidget::class,
        ];
    }

    protected function getUserWidgets(): array
    {
        return [
            \App\Interfaces\Filament\Widgets\BranchStatsWidget::class,
            \App\Interfaces\Filament\Widgets\InventoryOverviewWidget::class,
            \App\Interfaces\Filament\Widgets\LowStockWidget::class,
            \App\Interfaces\Filament\Widgets\QuickActionsWidget::class,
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
        $user = auth()->user();
        
        // Priority 1: Role-based titles
        if ($user->hasRole('super_admin')) {
            return 'Super Admin Dashboard';
        }
        
        if ($user->hasRole(['admin', 'company_admin'])) {
            return 'Admin Dashboard';
        }
        
        if ($user->hasRole('manager')) {
            return 'Manager Dashboard';
        }
        
        // Check for other standard roles
        $standardRoles = ['cashier', 'inventory_staff', 'accountant', 'store_supervisor', 'sales_staff', 'stock_auditor', 'supply_manager'];
        foreach ($standardRoles as $role) {
            if ($user->hasRole($role)) {
                return 'Dashboard';
            }
        }
        
        // Priority 2: Fallback to admin dashboard if user has access_admin permission
        if ($user->can('access_admin')) {
            if ($user->can('view_all_data')) {
                return 'Super Admin Dashboard';
            } elseif ($user->can('manage_users')) {
                return 'Admin Dashboard';
            } else {
                return 'Admin Panel Dashboard';
            }
        }
        
        // Default fallback
        return 'Dashboard';
    }

    public function getHeading(): string
    {
        $user = auth()->user();
        
        // Priority 1: Role-based headings
        if ($user->hasRole('super_admin')) {
            return 'System Administration & Monitoring';
        }
        
        if ($user->hasRole(['admin', 'company_admin'])) {
            return 'Company Management Dashboard';
        }
        
        if ($user->hasRole('manager')) {
            return 'Operations Management Dashboard';
        }
        
        // Check for other standard roles
        $standardRoles = ['cashier', 'inventory_staff', 'accountant', 'store_supervisor', 'sales_staff', 'stock_auditor', 'supply_manager'];
        foreach ($standardRoles as $role) {
            if ($user->hasRole($role)) {
                return 'Branch Operations Dashboard';
            }
        }
        
        // Priority 2: Fallback to admin dashboard if user has access_admin permission
        if ($user->can('access_admin')) {
            if ($user->can('view_all_data')) {
                return 'System Administration & Monitoring';
            } elseif ($user->can('manage_users')) {
                return 'Company Management Dashboard';
            } else {
                return 'Admin Panel Overview';
            }
        }
        
        // Default fallback
        return 'Branch Operations Dashboard';
    }

    public function getSubheading(): string
    {
        $user = auth()->user();
        
        // Priority 1: Role-based subheadings
        if ($user->hasRole('super_admin')) {
            return 'Comprehensive system overview, health monitoring, and administrative controls';
        }
        
        if ($user->hasRole(['admin', 'company_admin'])) {
            return 'Monitor your company\'s performance, inventory, sales analytics, and user management';
        }
        
        if ($user->hasRole('manager')) {
            return 'Monitor sales performance, inventory levels, staff activity, and operational metrics';
        }
        
        // Check for other standard roles
        $standardRoles = ['cashier', 'inventory_staff', 'accountant', 'store_supervisor', 'sales_staff', 'stock_auditor', 'supply_manager'];
        foreach ($standardRoles as $role) {
            if ($user->hasRole($role)) {
                return 'Manage your branch operations, inventory, and daily activities';
            }
        }
        
        // Priority 2: Fallback to admin dashboard if user has access_admin permission
        if ($user->can('access_admin')) {
            if ($user->can('view_all_data')) {
                return 'Comprehensive system overview, health monitoring, and administrative controls';
            } elseif ($user->can('manage_users')) {
                return 'Monitor your company\'s performance, inventory, sales analytics, and user management';
            } else {
                return 'View analytics, manage operations, and monitor key performance indicators';
            }
        }
        
        // Default fallback
        return 'Manage your branch operations, inventory, and daily activities';
    }
}
