<?php

namespace App\Interfaces\Filament\Widgets;

use Filament\Widgets\Widget;
use Illuminate\Support\Facades\Auth;

class QuickActionsWidget extends Widget
{
    protected static ?int $sort = 10;

    protected int | string | array $columnSpan = 'full';

    protected static ?string $heading = 'Quick Actions';

    protected static string $view = 'filament.widgets.quick-actions-widget';

    public function getActions(): array
    {
        $user = Auth::user();
        $actions = [];

        // Common actions for all users
        $actions[] = [
            'label' => 'New Sale',
            'icon' => 'heroicon-m-plus-circle',
            'color' => 'success',
            'url' => route('filament.admin.resources.sales.create'),
            'description' => 'Create a new sale transaction',
        ];

        $actions[] = [
            'label' => 'Add Product',
            'icon' => 'heroicon-m-cube',
            'color' => 'primary',
            'url' => route('filament.admin.resources.products.create'),
            'description' => 'Add a new product to inventory',
        ];

        $actions[] = [
            'label' => 'Stock Movement',
            'icon' => 'heroicon-m-arrow-path',
            'color' => 'warning',
            'url' => route('filament.admin.resources.stock-movements.index'),
            'description' => 'View stock movements and adjustments',
        ];

        // Admin-specific actions for users with access_admin permission
        if ($user->can('access_admin')) {
            // User management action
            if ($user->can('manage_users')) {
                $actions[] = [
                    'label' => 'Manage Users',
                    'icon' => 'heroicon-m-users',
                    'color' => 'info',
                    'url' => route('filament.admin.resources.users.index'),
                    'description' => 'Manage company users and permissions',
                ];
            }

            // Company settings action
            if ($user->hasRole(['admin', 'company_admin']) && $user->company_id) {
                $actions[] = [
                    'label' => 'Company Settings',
                    'icon' => 'heroicon-m-cog-6-tooth',
                    'color' => 'gray',
                    'url' => route('filament.admin.resources.companies.edit', $user->company_id),
                    'description' => 'Update company information and settings',
                ];
            }

            // Roles and permissions management
            if ($user->can('manage_role_permissions')) {
                $actions[] = [
                    'label' => 'Manage Roles',
                    'icon' => 'heroicon-m-shield-check',
                    'color' => 'warning',
                    'url' => route('filament.admin.resources.roles.index'),
                    'description' => 'Manage roles and permissions',
                ];
            }

            // Activity logs
            if ($user->can('view_activity_logs')) {
                $actions[] = [
                    'label' => 'Activity Logs',
                    'icon' => 'heroicon-m-clock',
                    'color' => 'gray',
                    'url' => route('filament.admin.resources.activity-logs.index'),
                    'description' => 'View system activity and audit logs',
                ];
            }
        }

        // Super admin specific actions
        if ($user->hasRole('super_admin')) {
            $actions[] = [
                'label' => 'System Settings',
                'icon' => 'heroicon-m-shield-check',
                'color' => 'danger',
                'url' => route('filament.admin.pages.settings'),
                'description' => 'Access system-wide settings and configuration',
            ];

            $actions[] = [
                'label' => 'All Companies',
                'icon' => 'heroicon-m-building-office',
                'color' => 'primary',
                'url' => route('filament.admin.resources.companies.index'),
                'description' => 'View and manage all companies',
            ];
        }

        return $actions;
    }
}

