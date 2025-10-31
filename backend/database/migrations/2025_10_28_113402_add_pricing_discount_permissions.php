<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Domain\User\Models\Permission;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Check if permissions table exists before proceeding
        if (!Schema::hasTable('permissions')) {
            return; // Skip if permissions table doesn't exist yet
        }

        $permissions = [
            // Purchase Order permissions
            [
                'name' => 'create_purchase_order',
                'display_name' => 'Create Purchase Order',
                'category' => 'purchase_orders',
                'guard_name' => 'web'
            ],
            [
                'name' => 'view_purchase_orders',
                'display_name' => 'View Purchase Orders',
                'category' => 'purchase_orders',
                'guard_name' => 'web'
            ],
            [
                'name' => 'receive_purchase_order',
                'display_name' => 'Receive Purchase Order',
                'category' => 'purchase_orders',
                'guard_name' => 'web'
            ],
            // Supplier permissions
            [
                'name' => 'create_supplier',
                'display_name' => 'Create Supplier',
                'category' => 'suppliers',
                'guard_name' => 'web'
            ],
            [
                'name' => 'edit_supplier',
                'display_name' => 'Edit Supplier',
                'category' => 'suppliers',
                'guard_name' => 'web'
            ],
            [
                'name' => 'delete_supplier',
                'display_name' => 'Delete Supplier',
                'category' => 'suppliers',
                'guard_name' => 'web'
            ],
            [
                'name' => 'view_suppliers',
                'display_name' => 'View Suppliers',
                'category' => 'suppliers',
                'guard_name' => 'web'
            ],
            // Pricing permissions
            [
                'name' => 'manage_price_tiers',
                'display_name' => 'Manage Price Tiers',
                'category' => 'pricing',
                'guard_name' => 'web'
            ],
            [
                'name' => 'manage_product_pricing',
                'display_name' => 'Manage Product Pricing',
                'category' => 'pricing',
                'guard_name' => 'web'
            ],
            // Discount permissions
            [
                'name' => 'create_discount',
                'display_name' => 'Create Discount',
                'category' => 'discounts',
                'guard_name' => 'web'
            ],
            [
                'name' => 'edit_discount',
                'display_name' => 'Edit Discount',
                'category' => 'discounts',
                'guard_name' => 'web'
            ],
            [
                'name' => 'delete_discount',
                'display_name' => 'Delete Discount',
                'category' => 'discounts',
                'guard_name' => 'web'
            ],
            [
                'name' => 'view_discounts',
                'display_name' => 'View Discounts',
                'category' => 'discounts',
                'guard_name' => 'web'
            ],
            // Analytics permissions
            [
                'name' => 'view_profit_analytics',
                'display_name' => 'View Profit Analytics',
                'category' => 'analytics',
                'guard_name' => 'web'
            ],
        ];

        // Create for web guard
        foreach ($permissions as $permissionData) {
            Permission::firstOrCreate(
                [
                    'name' => $permissionData['name'],
                    'guard_name' => $permissionData['guard_name']
                ],
                [
                    'display_name' => $permissionData['display_name'],
                    'category' => $permissionData['category']
                ]
            );
        }

        // Create for admin guard
        foreach ($permissions as $permissionData) {
            $permissionData['guard_name'] = 'admin';
            Permission::firstOrCreate(
                [
                    'name' => $permissionData['name'],
                    'guard_name' => $permissionData['guard_name']
                ],
                [
                    'display_name' => $permissionData['display_name'],
                    'category' => $permissionData['category']
                ]
            );
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $permissionNames = [
            'create_purchase_order',
            'view_purchase_orders',
            'receive_purchase_order',
            'create_supplier',
            'edit_supplier',
            'delete_supplier',
            'view_suppliers',
            'manage_price_tiers',
            'manage_product_pricing',
            'create_discount',
            'edit_discount',
            'delete_discount',
            'view_discounts',
            'view_profit_analytics'
        ];

        Permission::whereIn('name', $permissionNames)->delete();
    }
};
