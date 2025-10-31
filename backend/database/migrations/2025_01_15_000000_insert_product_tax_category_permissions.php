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
            [
                'name' => 'create_product_tax_category',
                'display_name' => 'Create Product Tax Category',
                'category' => 'products',
                'guard_name' => 'web'
            ],
            [
                'name' => 'edit_product_tax_category',
                'display_name' => 'Edit Product Tax Category',
                'category' => 'products',
                'guard_name' => 'web'
            ],
            [
                'name' => 'delete_product_tax_category',
                'display_name' => 'Delete Product Tax Category',
                'category' => 'products',
                'guard_name' => 'web'
            ],
            [
                'name' => 'view_product_tax_categories',
                'display_name' => 'View Product Tax Categories',
                'category' => 'products',
                'guard_name' => 'web'
            ]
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
            'create_product_tax_category',
            'edit_product_tax_category',
            'delete_product_tax_category',
            'view_product_tax_categories'
        ];

        Permission::whereIn('name', $permissionNames)->delete();
    }
};

