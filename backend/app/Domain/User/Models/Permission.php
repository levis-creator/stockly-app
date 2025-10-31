<?php

namespace App\Domain\User\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Spatie\Permission\Models\Permission as SpatiePermission;

class Permission extends SpatiePermission
{
    use HasUuids;

    protected $fillable = [
        'name',
        'guard_name',
        'display_name',
        'category',
    ];

    protected $casts = [
        'name' => 'string',
        'guard_name' => 'string',
        'display_name' => 'string',
        'category' => 'string',
    ];

    // Permission categories
    public const CATEGORY_POS = 'pos';
    public const CATEGORY_PRODUCTS = 'products';
    public const CATEGORY_SUPPLIES = 'supplies';
    public const CATEGORY_STOCK = 'stock';
    public const CATEGORY_REPORTS = 'reports';
    public const CATEGORY_ADMIN = 'admin';
    public const CATEGORY_USERS = 'users';
    public const CATEGORY_DATA_ACCESS = 'data_access';

    // POS permissions
    public const CREATE_SALE = 'create_sale';
    public const EDIT_SALE = 'edit_sale';
    public const DELETE_SALE = 'delete_sale';
    public const VIEW_SALES = 'view_sales';
    public const REFUND_SALE = 'refund_sale';

    // Product permissions
    public const CREATE_PRODUCT = 'create_product';
    public const EDIT_PRODUCT = 'edit_product';
    public const DELETE_PRODUCT = 'delete_product';
    public const VIEW_PRODUCTS = 'view_products';
    public const MANAGE_PRODUCT_PRICES = 'manage_product_prices';

    // Product Category permissions
    public const CREATE_PRODUCT_CATEGORY = 'create_product_category';
    public const EDIT_PRODUCT_CATEGORY = 'edit_product_category';
    public const DELETE_PRODUCT_CATEGORY = 'delete_product_category';
    public const VIEW_PRODUCT_CATEGORIES = 'view_product_categories';
    
    // Product Tax Category permissions
    public const CREATE_PRODUCT_TAX_CATEGORY = 'create_product_tax_category';
    public const EDIT_PRODUCT_TAX_CATEGORY = 'edit_product_tax_category';
    public const DELETE_PRODUCT_TAX_CATEGORY = 'delete_product_tax_category';
    public const VIEW_PRODUCT_TAX_CATEGORIES = 'view_product_tax_categories';

    // Supply permissions
    public const CREATE_SUPPLY = 'create_supply';
    public const EDIT_SUPPLY = 'edit_supply';
    public const DELETE_SUPPLY = 'delete_supply';
    public const VIEW_SUPPLIES = 'view_supplies';

    // Stock permissions
    public const ADJUST_STOCK = 'adjust_stock';
    public const TRANSFER_STOCK = 'transfer_stock';
    public const VIEW_STOCK = 'view_stock';
    public const VIEW_STOCK_MOVEMENTS = 'view_stock_movements';

    // Report permissions
    public const VIEW_SALES_REPORTS = 'view_sales_reports';
    public const VIEW_STOCK_REPORTS = 'view_stock_reports';
    public const VIEW_FINANCIAL_REPORTS = 'view_financial_reports';

    // Admin permissions
    public const ACCESS_ADMIN = 'access_admin';
    public const MANAGE_USERS = 'manage_users';
    public const MANAGE_BRANCHES = 'manage_branches';
    public const TOGGLE_FEATURES = 'toggle_features';
    public const MANAGE_ROLE_PERMISSIONS = 'manage_role_permissions';
    public const VIEW_DOCUMENTATION = 'view_documentation';
    public const VIEW_ACTIVITY_LOGS = 'view_activity_logs';

    // Data access permissions
    public const VIEW_ALL_DATA = 'view_all_data';
    public const VIEW_COMPANY_DATA = 'view_company_data';
    public const VIEW_BRANCH_DATA = 'view_branch_data';

    /**
     * Get all permission definitions grouped by category
     */
    public static function getPermissionDefinitions(): array
    {
        return [
            self::CATEGORY_POS => [
                self::CREATE_SALE => 'Create Sale',
                self::EDIT_SALE => 'Edit Sale',
                self::DELETE_SALE => 'Delete Sale',
                self::VIEW_SALES => 'View Sales',
                self::REFUND_SALE => 'Refund Sale',
            ],
            self::CATEGORY_PRODUCTS => [
                self::CREATE_PRODUCT => 'Create Product',
                self::EDIT_PRODUCT => 'Edit Product',
                self::DELETE_PRODUCT => 'Delete Product',
                self::VIEW_PRODUCTS => 'View Products',
                self::MANAGE_PRODUCT_PRICES => 'Manage Product Prices',
                // Product Categories
                self::CREATE_PRODUCT_CATEGORY => 'Create Product Category',
                self::EDIT_PRODUCT_CATEGORY => 'Edit Product Category',
                self::DELETE_PRODUCT_CATEGORY => 'Delete Product Category',
                self::VIEW_PRODUCT_CATEGORIES => 'View Product Categories',
                self::CREATE_PRODUCT_TAX_CATEGORY => 'Create Product Tax Category',
                self::EDIT_PRODUCT_TAX_CATEGORY => 'Edit Product Tax Category',
                self::DELETE_PRODUCT_TAX_CATEGORY => 'Delete Product Tax Category',
                self::VIEW_PRODUCT_TAX_CATEGORIES => 'View Product Tax Categories',
            ],
            self::CATEGORY_SUPPLIES => [
                self::CREATE_SUPPLY => 'Create Supply',
                self::EDIT_SUPPLY => 'Edit Supply',
                self::DELETE_SUPPLY => 'Delete Supply',
                self::VIEW_SUPPLIES => 'View Supplies',
            ],
            self::CATEGORY_STOCK => [
                self::ADJUST_STOCK => 'Adjust Stock',
                self::TRANSFER_STOCK => 'Transfer Stock',
                self::VIEW_STOCK => 'View Stock',
                self::VIEW_STOCK_MOVEMENTS => 'View Stock Movements',
            ],
            self::CATEGORY_REPORTS => [
                self::VIEW_SALES_REPORTS => 'View Sales Reports',
                self::VIEW_STOCK_REPORTS => 'View Stock Reports',
                self::VIEW_FINANCIAL_REPORTS => 'View Financial Reports',
            ],
            self::CATEGORY_ADMIN => [
                self::ACCESS_ADMIN => 'Access Admin Panel',
                self::MANAGE_BRANCHES => 'Manage Branches',
                self::TOGGLE_FEATURES => 'Toggle Features',
                self::MANAGE_ROLE_PERMISSIONS => 'Manage Role Permissions',
                self::VIEW_DOCUMENTATION => 'View Documentation',
                self::VIEW_ACTIVITY_LOGS => 'View Activity Logs',
            ],
            self::CATEGORY_USERS => [
                self::MANAGE_USERS => 'Manage Users',
            ],
            self::CATEGORY_DATA_ACCESS => [
                self::VIEW_ALL_DATA => 'View All Data (All Companies)',
                self::VIEW_COMPANY_DATA => 'View Company Data (All Branches)',
                self::VIEW_BRANCH_DATA => 'View Branch Data (Own Branch Only)',
            ],
        ];
    }

    /**
     * Get permissions by category
     */
    public static function getPermissionsByCategory(string $category): array
    {
        $definitions = self::getPermissionDefinitions();
        return $definitions[$category] ?? [];
    }

    /**
     * Get all permission names
     */
    public static function getAllPermissionNames(): array
    {
        $definitions = self::getPermissionDefinitions();
        $permissions = [];
        
        foreach ($definitions as $categoryPermissions) {
            $permissions = array_merge($permissions, array_keys($categoryPermissions));
        }
        
        return $permissions;
    }
}
