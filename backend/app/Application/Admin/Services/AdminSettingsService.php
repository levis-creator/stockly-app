<?php

namespace App\Application\Admin\Services;

use App\Domain\User\Models\User;

class AdminSettingsService
{
    /**
     * Available setting keys and their default values for admins
     */
    public const SETTINGS = [
        'notifications_email' => ['type' => 'boolean', 'default' => true],
        'notifications_push' => ['type' => 'boolean', 'default' => true],
        'theme' => ['type' => 'string', 'default' => 'light'],
        'dashboard_layout' => ['type' => 'string', 'default' => 'grid'],
        'items_per_page' => ['type' => 'integer', 'default' => 20],
        'auto_logout_minutes' => ['type' => 'integer', 'default' => 30],
        'currency_display' => ['type' => 'string', 'default' => 'symbol'],
        'date_format' => ['type' => 'string', 'default' => 'Y-m-d'],
        'time_format' => ['type' => 'string', 'default' => 'H:i'],
        'admin_sidebar_collapsed' => ['type' => 'boolean', 'default' => false],
        'admin_compact_mode' => ['type' => 'boolean', 'default' => false],
        'admin_show_help_tooltips' => ['type' => 'boolean', 'default' => true],
        'admin_auto_refresh_dashboard' => ['type' => 'boolean', 'default' => false],
        'admin_refresh_interval' => ['type' => 'integer', 'default' => 30],
        'admin_show_activity_log' => ['type' => 'boolean', 'default' => true],
        'admin_show_system_stats' => ['type' => 'boolean', 'default' => true],
        'admin_export_format' => ['type' => 'string', 'default' => 'xlsx'],
        'admin_bulk_operations' => ['type' => 'boolean', 'default' => true],
    ];

    /**
     * Get all settings for an admin
     */
    public function getAdminSettings(User $admin): array
    {
        $settings = [];
        $userPreferences = $admin->preferences ?? [];
        
        foreach (self::SETTINGS as $key => $config) {
            $settings[$key] = $userPreferences[$key] ?? $config['default'];
        }
        
        return $settings;
    }

    /**
     * Get a specific setting for an admin
     */
    public function getAdminSetting(User $admin, string $key): mixed
    {
        $userPreferences = $admin->preferences ?? [];
        
        if (isset($userPreferences[$key])) {
            return $userPreferences[$key];
        }
        
        // Return default value if setting doesn't exist
        return self::SETTINGS[$key]['default'] ?? null;
    }

    /**
     * Set a setting for an admin
     */
    public function setAdminSetting(User $admin, string $key, mixed $value): void
    {
        if (!isset(self::SETTINGS[$key])) {
            throw new \InvalidArgumentException("Invalid setting key: {$key}");
        }
        
        $preferences = $admin->preferences ?? [];
        $preferences[$key] = $value;
        $admin->preferences = $preferences;
        $admin->save();
    }

    /**
     * Set multiple settings for an admin
     */
    public function setAdminSettings(User $admin, array $settings): void
    {
        // Refresh admin to get latest preferences
        $admin->refresh();
        
        $preferences = $admin->preferences ?? [];
        
        foreach ($settings as $key => $value) {
            if (isset(self::SETTINGS[$key])) {
                // Cast values to correct types
                $type = self::SETTINGS[$key]['type'];
                $preferences[$key] = $this->castValue($value, $type);
            }
        }
        
        $admin->preferences = $preferences;
        $saved = $admin->save();
        
        if (!$saved) {
            throw new \RuntimeException('Failed to save admin settings');
        }
        
        // Refresh to ensure we have the latest data
        $admin->refresh();
    }
    
    /**
     * Cast value to appropriate type
     */
    private function castValue(mixed $value, string $type): mixed
    {
        return match ($type) {
            'boolean' => filter_var($value, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE) ?? (bool) $value,
            'integer' => (int) $value,
            'string' => (string) $value,
            'json' => is_array($value) ? $value : json_decode((string) $value, true),
            default => $value,
        };
    }

    /**
     * Reset a setting to its default value
     */
    public function resetAdminSetting(User $admin, string $key): bool
    {
        if (!isset(self::SETTINGS[$key])) {
            return false;
        }
        
        $preferences = $admin->preferences ?? [];
        if (isset($preferences[$key])) {
            unset($preferences[$key]);
            $admin->preferences = $preferences;
            $admin->save();
            return true;
        }
        
        return false;
    }

    /**
     * Reset all settings to default values
     */
    public function resetAllAdminSettings(User $admin): bool
    {
        $admin->preferences = [];
        $admin->save();
        return true;
    }

    /**
     * Get available setting keys with their descriptions
     */
    public function getAvailableSettings(): array
    {
        $descriptions = [
            'notifications_email' => 'Email notifications',
            'notifications_push' => 'Push notifications',
            'theme' => 'Application theme',
            'dashboard_layout' => 'Dashboard layout style',
            'items_per_page' => 'Number of items per page',
            'auto_logout_minutes' => 'Auto logout after inactivity (minutes)',
            'currency_display' => 'Currency display format',
            'date_format' => 'Date format',
            'time_format' => 'Time format',
            'admin_sidebar_collapsed' => 'Start with sidebar collapsed',
            'admin_compact_mode' => 'Use compact mode for tables',
            'admin_show_help_tooltips' => 'Show help tooltips',
            'admin_auto_refresh_dashboard' => 'Auto refresh dashboard',
            'admin_refresh_interval' => 'Dashboard refresh interval (seconds)',
            'admin_show_activity_log' => 'Show activity log widget',
            'admin_show_system_stats' => 'Show system statistics',
            'admin_export_format' => 'Default export format',
            'admin_bulk_operations' => 'Enable bulk operations',
        ];
        
        $settings = [];
        foreach (self::SETTINGS as $key => $config) {
            $settings[$key] = [
                'type' => $config['type'],
                'default' => $config['default'],
                'description' => $descriptions[$key] ?? $key,
            ];
        }
        
        return $settings;
    }

    /**
     * Validate setting value based on type
     */
    public function validateSettingValue(string $key, mixed $value): bool
    {
        if (!isset(self::SETTINGS[$key])) {
            return false;
        }
        
        $type = self::SETTINGS[$key]['type'];
        
        return match ($type) {
            'boolean' => is_bool($value),
            'integer' => is_int($value) || (is_string($value) && is_numeric($value)),
            'string' => is_string($value),
            'json' => is_array($value) || is_object($value),
            default => true,
        };
    }
}





