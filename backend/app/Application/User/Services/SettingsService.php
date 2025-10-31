<?php

namespace App\Application\User\Services;

use App\Domain\User\Models\User;
use App\Domain\User\Models\UserSetting;

class SettingsService
{
    /**
     * Available setting keys and their default values
     */
    public const SETTINGS = [
        'notifications_email' => ['type' => 'boolean', 'default' => true],
        'notifications_push' => ['type' => 'boolean', 'default' => true],
        'notifications_sms' => ['type' => 'boolean', 'default' => false],
        'theme' => ['type' => 'string', 'default' => 'light'],
        'dashboard_layout' => ['type' => 'string', 'default' => 'grid'],
        'items_per_page' => ['type' => 'integer', 'default' => 20],
        'auto_logout_minutes' => ['type' => 'integer', 'default' => 30],
        'currency_display' => ['type' => 'string', 'default' => 'symbol'],
        'date_format' => ['type' => 'string', 'default' => 'Y-m-d'],
        'time_format' => ['type' => 'string', 'default' => 'H:i'],
        'barcode_scanner_sound' => ['type' => 'boolean', 'default' => true],
        'pos_receipt_printer' => ['type' => 'string', 'default' => 'thermal'],
        'pos_receipt_auto_print' => ['type' => 'boolean', 'default' => true],
        'pos_receipt_include_logo' => ['type' => 'boolean', 'default' => true],
        'inventory_low_stock_alerts' => ['type' => 'boolean', 'default' => true],
        'inventory_auto_reorder' => ['type' => 'boolean', 'default' => false],
        'sales_tax_inclusive' => ['type' => 'boolean', 'default' => true],
        'sales_discount_percentage' => ['type' => 'boolean', 'default' => false],
    ];

    /**
     * Get all settings for a user
     */
    public function getUserSettings(User $user): array
    {
        $settings = [];
        
        foreach (self::SETTINGS as $key => $config) {
            $setting = UserSetting::where('user_id', $user->id)
                ->where('setting_key', $key)
                ->first();
            
            if ($setting) {
                $settings[$key] = $setting->value;
            } else {
                $settings[$key] = $config['default'];
            }
        }
        
        return $settings;
    }

    /**
     * Get a specific setting for a user
     */
    public function getUserSetting(User $user, string $key): mixed
    {
        $setting = UserSetting::where('user_id', $user->id)
            ->where('setting_key', $key)
            ->first();
        
        if ($setting) {
            return $setting->value;
        }
        
        // Return default value if setting doesn't exist
        return self::SETTINGS[$key]['default'] ?? null;
    }

    /**
     * Set a setting for a user
     */
    public function setUserSetting(User $user, string $key, mixed $value): UserSetting
    {
        if (!isset(self::SETTINGS[$key])) {
            throw new \InvalidArgumentException("Invalid setting key: {$key}");
        }
        
        $config = self::SETTINGS[$key];
        
        $setting = UserSetting::updateOrCreate(
            [
                'user_id' => $user->id,
                'setting_key' => $key,
            ],
            [
                'setting_value' => $value,
                'setting_type' => $config['type'],
            ]
        );
        
        return $setting;
    }

    /**
     * Set multiple settings for a user
     */
    public function setUserSettings(User $user, array $settings): array
    {
        $results = [];
        
        foreach ($settings as $key => $value) {
            $results[$key] = $this->setUserSetting($user, $key, $value);
        }
        
        return $results;
    }

    /**
     * Reset a setting to its default value
     */
    public function resetUserSetting(User $user, string $key): bool
    {
        if (!isset(self::SETTINGS[$key])) {
            return false;
        }
        
        $config = self::SETTINGS[$key];
        
        return UserSetting::where('user_id', $user->id)
            ->where('setting_key', $key)
            ->delete() > 0;
    }

    /**
     * Reset all settings to default values
     */
    public function resetAllUserSettings(User $user): bool
    {
        return UserSetting::where('user_id', $user->id)->delete() >= 0;
    }

    /**
     * Get available setting keys with their descriptions
     */
    public function getAvailableSettings(): array
    {
        $descriptions = [
            'notifications_email' => 'Email notifications',
            'notifications_push' => 'Push notifications',
            'notifications_sms' => 'SMS notifications',
            'theme' => 'Application theme',
            'dashboard_layout' => 'Dashboard layout style',
            'items_per_page' => 'Number of items per page',
            'auto_logout_minutes' => 'Auto logout after inactivity (minutes)',
            'currency_display' => 'Currency display format',
            'date_format' => 'Date format',
            'time_format' => 'Time format',
            'barcode_scanner_sound' => 'Barcode scanner sound',
            'pos_receipt_printer' => 'POS receipt printer type',
            'pos_receipt_auto_print' => 'Auto print receipts',
            'pos_receipt_include_logo' => 'Include logo on receipts',
            'inventory_low_stock_alerts' => 'Low stock alerts',
            'inventory_auto_reorder' => 'Auto reorder when low stock',
            'sales_tax_inclusive' => 'Tax inclusive pricing',
            'sales_discount_percentage' => 'Discount as percentage',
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

