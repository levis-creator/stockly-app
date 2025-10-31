<?php

namespace App\Application\User\Services;

use App\Domain\Company\Models\Company;
use App\Domain\User\Models\Permission;
use App\Domain\User\Models\Role;
use App\Domain\User\Models\User;
use Illuminate\Support\Facades\DB;

class PermissionService
{
    /**
     * Seed all default permissions
     */
    public static function seedDefaultPermissions(): void
    {
        $permissionDefinitions = Permission::getPermissionDefinitions();
        
        // Seed permissions for both web and admin guards
        $guards = ['web', 'admin'];
        
        foreach ($guards as $guard) {
            foreach ($permissionDefinitions as $category => $permissions) {
                foreach ($permissions as $permissionName => $displayName) {
                    Permission::firstOrCreate(
                        [
                            'name' => $permissionName,
                            'guard_name' => $guard,
                        ],
                        [
                            'display_name' => $displayName,
                            'category' => $category,
                        ]
                    );
                }
            }
        }
    }

    /**
     * Seed global company admin role that will be shared by all company admins
     */
    public static function seedGlobalCompanyAdminRole(): void
    {
        // Check if permissions table exists before proceeding
        if (!\Schema::hasTable('permissions')) {
            \Log::warning('Permissions table does not exist yet. Skipping global company admin role seeding.');
            return;
        }

        // Create global company_admin role (company_id = null for global scope)
        $companyAdminRole = Role::firstOrCreate(
            [
                'name' => 'company_admin',
                'guard_name' => 'web',
                'company_id' => null, // Global role - not tied to any specific company
            ],
            [
                'display_name' => 'Company Administrator',
                'description' => 'Full administrative access within any company. This role is shared by all company admins.',
            ]
        );

        // Get all web permissions for company admin
        $companyAdminPermissions = [
            // POS permissions
            Permission::CREATE_SALE,
            Permission::EDIT_SALE,
            Permission::DELETE_SALE,
            Permission::VIEW_SALES,
            Permission::REFUND_SALE,
            
            // Product permissions
            Permission::CREATE_PRODUCT,
            Permission::EDIT_PRODUCT,
            Permission::DELETE_PRODUCT,
            Permission::VIEW_PRODUCTS,
            Permission::MANAGE_PRODUCT_PRICES,
            
            // Product Tax Category permissions
            Permission::CREATE_PRODUCT_TAX_CATEGORY,
            Permission::EDIT_PRODUCT_TAX_CATEGORY,
            Permission::DELETE_PRODUCT_TAX_CATEGORY,
            Permission::VIEW_PRODUCT_TAX_CATEGORIES,
            
            // Supply permissions
            Permission::CREATE_SUPPLY,
            Permission::EDIT_SUPPLY,
            Permission::DELETE_SUPPLY,
            Permission::VIEW_SUPPLIES,
            
            // Stock permissions
            Permission::ADJUST_STOCK,
            Permission::TRANSFER_STOCK,
            Permission::VIEW_STOCK,
            Permission::VIEW_STOCK_MOVEMENTS,
            
            // Report permissions
            Permission::VIEW_SALES_REPORTS,
            Permission::VIEW_STOCK_REPORTS,
            Permission::VIEW_FINANCIAL_REPORTS,
            
            // Admin permissions
            Permission::ACCESS_ADMIN,
            Permission::MANAGE_USERS,
            Permission::MANAGE_BRANCHES,
            Permission::TOGGLE_FEATURES,
            Permission::MANAGE_ROLE_PERMISSIONS,
            Permission::VIEW_DOCUMENTATION,
            
            // Data access permissions (company-level access)
            Permission::VIEW_COMPANY_DATA, // Can see all company data across branches
        ];

        // Sync permissions for the global company admin role
        $permissions = Permission::whereIn('name', $companyAdminPermissions)
            ->where('guard_name', 'web')
            ->get();
        
        $companyAdminRole->syncPermissions($permissions);
    }

    /**
     * Get the global company admin role
     */
    public static function getGlobalCompanyAdminRole(): ?Role
    {
        return Role::where('name', 'company_admin')
            ->where('company_id', null)
            ->where('guard_name', 'web')
            ->first();
    }

    /**
     * Assign global company admin role to a user
     */
    public static function assignGlobalCompanyAdminRole(User $user): void
    {
        $globalAdminRole = self::getGlobalCompanyAdminRole();
        
        if (!$globalAdminRole) {
            throw new \InvalidArgumentException('Global company admin role not found. Run seeders first.');
        }
        
        $user->syncRoles([$globalAdminRole]);
    }

    /**
     * Seed default roles for a company
     */
    public static function seedDefaultRolesForCompany(string $companyId): void
    {
        $company = Company::find($companyId);
        if (!$company) {
            throw new \InvalidArgumentException("Company with ID {$companyId} not found");
        }

        $defaultRoles = [
            'manager' => [
                'display_name' => 'Manager',
                'description' => 'Can manage sales, products, supplies, and view reports',
                'permissions' => [
                    // POS permissions
                    Permission::CREATE_SALE,
                    Permission::EDIT_SALE,
                    Permission::VIEW_SALES,
                    Permission::REFUND_SALE,
                    // Product permissions
                    Permission::CREATE_PRODUCT,
                    Permission::EDIT_PRODUCT,
                    Permission::VIEW_PRODUCTS,
                    Permission::MANAGE_PRODUCT_PRICES,
                        // Product Category management
                        Permission::CREATE_PRODUCT_CATEGORY,
                        Permission::EDIT_PRODUCT_CATEGORY,
                        Permission::DELETE_PRODUCT_CATEGORY,
                        Permission::VIEW_PRODUCT_CATEGORIES,
                    // Product Tax Category permissions
                    Permission::CREATE_PRODUCT_TAX_CATEGORY,
                    Permission::EDIT_PRODUCT_TAX_CATEGORY,
                    Permission::VIEW_PRODUCT_TAX_CATEGORIES,
                    // Supply permissions
                    Permission::CREATE_SUPPLY,
                    Permission::EDIT_SUPPLY,
                    Permission::VIEW_SUPPLIES,
                    // Stock permissions
                    Permission::ADJUST_STOCK,
                    Permission::TRANSFER_STOCK,
                    Permission::VIEW_STOCK,
                    Permission::VIEW_STOCK_MOVEMENTS,
                    // Report permissions
                    Permission::VIEW_SALES_REPORTS,
                    Permission::VIEW_STOCK_REPORTS,
                    Permission::VIEW_FINANCIAL_REPORTS,
                    // Admin permissions
                    Permission::ACCESS_ADMIN,
                    // User management
                    Permission::MANAGE_USERS,
                    // Documentation
                    Permission::VIEW_DOCUMENTATION,
                    // Activity logs
                    Permission::VIEW_ACTIVITY_LOGS,
                    // Data access
                    Permission::VIEW_COMPANY_DATA,
                ],
            ],
            'cashier' => [
                'display_name' => 'Cashier',
                'description' => 'Can process sales and view basic information',
                'permissions' => [
                    Permission::CREATE_SALE,
                    Permission::VIEW_SALES,
                    Permission::VIEW_PRODUCTS,
                        Permission::VIEW_PRODUCT_CATEGORIES,
                    Permission::VIEW_STOCK,
                    // Data access
                    Permission::VIEW_BRANCH_DATA,
                ],
            ],
            'inventory_staff' => [
                'display_name' => 'Inventory Staff',
                'description' => 'Can manage products and stock',
                'permissions' => [
                    Permission::CREATE_PRODUCT,
                    Permission::EDIT_PRODUCT,
                    Permission::VIEW_PRODUCTS,
                    Permission::MANAGE_PRODUCT_PRICES,
                        // Product Category limited management
                        Permission::CREATE_PRODUCT_CATEGORY,
                        Permission::EDIT_PRODUCT_CATEGORY,
                        Permission::VIEW_PRODUCT_CATEGORIES,
                    // Product Tax Category permissions
                    Permission::CREATE_PRODUCT_TAX_CATEGORY,
                    Permission::EDIT_PRODUCT_TAX_CATEGORY,
                    Permission::VIEW_PRODUCT_TAX_CATEGORIES,
                    Permission::CREATE_SUPPLY,
                    Permission::EDIT_SUPPLY,
                    Permission::VIEW_SUPPLIES,
                    Permission::ADJUST_STOCK,
                    Permission::TRANSFER_STOCK,
                    Permission::VIEW_STOCK,
                    Permission::VIEW_STOCK_MOVEMENTS,
                    // Data access
                    Permission::VIEW_BRANCH_DATA,
                ],
            ],
            'accountant' => [
                'display_name' => 'Accountant',
                'description' => 'Financial reports and read-only access to company data',
                'permissions' => [
                    // Read-only permissions
                    Permission::VIEW_SALES,
                    Permission::VIEW_PRODUCTS,
                        Permission::VIEW_PRODUCT_CATEGORIES,
                    Permission::VIEW_PRODUCT_TAX_CATEGORIES,
                    Permission::VIEW_SUPPLIES,
                    Permission::VIEW_STOCK,
                    Permission::VIEW_STOCK_MOVEMENTS,
                    // Report permissions
                    Permission::VIEW_SALES_REPORTS,
                    Permission::VIEW_STOCK_REPORTS,
                    Permission::VIEW_FINANCIAL_REPORTS,
                    // Documentation
                    Permission::VIEW_DOCUMENTATION,
                    // Data access
                    Permission::VIEW_COMPANY_DATA,
                ],
            ],
            'store_supervisor' => [
                'display_name' => 'Store Supervisor',
                'description' => 'Operational management without user management access',
                'permissions' => [
                    // POS permissions
                    Permission::CREATE_SALE,
                    Permission::EDIT_SALE,
                    Permission::VIEW_SALES,
                    Permission::REFUND_SALE,
                    // Product permissions
                    Permission::CREATE_PRODUCT,
                    Permission::EDIT_PRODUCT,
                    Permission::VIEW_PRODUCTS,
                    Permission::MANAGE_PRODUCT_PRICES,
                        Permission::VIEW_PRODUCT_CATEGORIES,
                    // Product Tax Category permissions
                    Permission::CREATE_PRODUCT_TAX_CATEGORY,
                    Permission::EDIT_PRODUCT_TAX_CATEGORY,
                    Permission::VIEW_PRODUCT_TAX_CATEGORIES,
                    // Supply permissions
                    Permission::CREATE_SUPPLY,
                    Permission::EDIT_SUPPLY,
                    Permission::VIEW_SUPPLIES,
                    // Stock permissions
                    Permission::ADJUST_STOCK,
                    Permission::TRANSFER_STOCK,
                    Permission::VIEW_STOCK,
                    Permission::VIEW_STOCK_MOVEMENTS,
                    // Report permissions
                    Permission::VIEW_SALES_REPORTS,
                    Permission::VIEW_STOCK_REPORTS,
                    Permission::VIEW_FINANCIAL_REPORTS,
                    // Documentation
                    Permission::VIEW_DOCUMENTATION,
                    // Data access (no user management)
                    Permission::VIEW_COMPANY_DATA,
                ],
            ],
            'sales_staff' => [
                'display_name' => 'Sales Staff',
                'description' => 'Can create sales and view products/stock at branch level',
                'permissions' => [
                    // POS permissions
                    Permission::CREATE_SALE,
                    Permission::VIEW_SALES,
                    // Read-only product and stock
                    Permission::VIEW_PRODUCTS,
                        Permission::VIEW_PRODUCT_CATEGORIES,
                    Permission::VIEW_STOCK,
                    // Data access
                    Permission::VIEW_BRANCH_DATA,
                ],
            ],
            'stock_auditor' => [
                'display_name' => 'Stock Auditor',
                'description' => 'Read-only stock monitoring and reporting',
                'permissions' => [
                    // Read-only stock permissions
                    Permission::VIEW_STOCK,
                    Permission::VIEW_STOCK_MOVEMENTS,
                    // Read-only product permissions
                    Permission::VIEW_PRODUCTS,
                        Permission::VIEW_PRODUCT_CATEGORIES,
                    Permission::VIEW_PRODUCT_TAX_CATEGORIES,
                    // Report permissions
                    Permission::VIEW_STOCK_REPORTS,
                    // Data access
                    Permission::VIEW_BRANCH_DATA,
                ],
            ],
            'supply_manager' => [
                'display_name' => 'Supply Manager',
                'description' => 'Manages supplies and stock operations',
                'permissions' => [
                    // Supply permissions
                    Permission::CREATE_SUPPLY,
                    Permission::EDIT_SUPPLY,
                    Permission::VIEW_SUPPLIES,
                    // Stock permissions
                    Permission::ADJUST_STOCK,
                    Permission::TRANSFER_STOCK,
                    Permission::VIEW_STOCK,
                    Permission::VIEW_STOCK_MOVEMENTS,
                    // Product permissions (view only, for reference)
                    Permission::VIEW_PRODUCTS,
                        Permission::VIEW_PRODUCT_CATEGORIES,
                    Permission::VIEW_PRODUCT_TAX_CATEGORIES,
                    // Report permissions
                    Permission::VIEW_STOCK_REPORTS,
                    // Documentation
                    Permission::VIEW_DOCUMENTATION,
                    // Data access
                    Permission::VIEW_COMPANY_DATA,
                ],
            ],
        ];

        foreach ($defaultRoles as $roleName => $roleData) {
            $role = Role::firstOrCreate(
                [
                    'name' => $roleName,
                    'company_id' => $companyId,
                    'guard_name' => 'web',
                ],
                [
                    'display_name' => $roleData['display_name'],
                    'description' => $roleData['description'],
                ]
            );

            // Sync permissions for the role
            $permissions = Permission::whereIn('name', $roleData['permissions'])
                ->where('guard_name', 'web')
                ->get();
            
            $role->syncPermissions($permissions);
        }
        
        // Clear permission cache after seeding all roles
        app('cache')
            ->store(config('permission.cache.store') != 'default' ? config('permission.cache.store') : null)
            ->forget(config('permission.cache.key'));
    }

    /**
     * Update existing manager roles with the VIEW_ACTIVITY_LOGS permission
     * This is useful when adding new permissions to existing roles
     * 
     * @return int Number of roles updated
     */
    public static function updateManagerRolesWithActivityLogPermission(): int
    {
        // First ensure the permission exists in the database
        $guards = ['web', 'admin'];
        
        foreach ($guards as $guard) {
            Permission::firstOrCreate(
                [
                    'name' => Permission::VIEW_ACTIVITY_LOGS,
                    'guard_name' => $guard,
                ],
                [
                    'display_name' => 'View Activity Logs',
                    'category' => Permission::CATEGORY_ADMIN,
                ]
            );
        }

        // Get all manager roles across all companies
        $managerRoles = Role::where('name', 'manager')
            ->where('guard_name', 'web')
            ->get();

        $activityLogPermission = Permission::where('name', Permission::VIEW_ACTIVITY_LOGS)
            ->where('guard_name', 'web')
            ->first();

        if (!$activityLogPermission) {
            throw new \RuntimeException('VIEW_ACTIVITY_LOGS permission not found in database. Run PermissionSeeder first.');
        }

        $updatedCount = 0;
        foreach ($managerRoles as $role) {
            // Get current permissions
            $currentPermissions = $role->permissions->pluck('name')->toArray();
            
            // Add the new permission if it doesn't exist
            if (!in_array(Permission::VIEW_ACTIVITY_LOGS, $currentPermissions)) {
                $role->givePermissionTo($activityLogPermission);
                $updatedCount++;
            }
        }

        // Clear permission cache
        app('cache')
            ->store(config('permission.cache.store') != 'default' ? config('permission.cache.store') : null)
            ->forget(config('permission.cache.key'));

        return $updatedCount;
    }

    /**
     * Sync role permissions
     */
    public static function syncRolePermissions(string $roleId, array $permissionNames): void
    {
        \Log::info('PermissionService - syncRolePermissions called', [
            'role_id' => $roleId,
            'permission_names' => $permissionNames
        ]);
        
        $role = Role::find($roleId);
        if (!$role) {
            \Log::error('PermissionService - Role not found', ['role_id' => $roleId]);
            throw new \InvalidArgumentException("Role with ID {$roleId} not found");
        }

        $permissions = Permission::whereIn('name', $permissionNames)
            ->where('guard_name', $role->guard_name)
            ->get();

        \Log::info('PermissionService - Found permissions', [
            'permissions_count' => $permissions->count(),
            'permission_names' => $permissions->pluck('name')->toArray()
        ]);

        $role->syncPermissions($permissions);
        
        \Log::info('PermissionService - Permissions synced to role', [
            'role_id' => $roleId,
            'role_name' => $role->name
        ]);
        
        // Clear permission cache to ensure changes take effect immediately
        app('cache')
            ->store(config('permission.cache.store') != 'default' ? config('permission.cache.store') : null)
            ->forget(config('permission.cache.key'));
            
        \Log::info('PermissionService - Cache cleared');
    }

    /**
     * Check if user has permission with feature validation
     */
    public static function checkPermissionWithFeature($user, string $permission): bool
    {
        // Check if user has the permission
        if (!$user->can($permission)) {
            return false;
        }

        // Check if the related feature is enabled for the company
        $featureKey = self::getFeatureKeyForPermission($permission);
        if ($featureKey) {
            return \App\Application\Company\Services\FeatureService::isFeatureEnabled(
                $user->company_id,
                $featureKey
            );
        }

        return true;
    }

    /**
     * Get feature key for a permission
     */
    public static function getFeatureKeyForPermission(string $permission): ?string
    {
        $permissionToFeatureMap = [
            // POS permissions
            Permission::CREATE_SALE => \App\Application\Company\Services\FeatureService::FEATURE_POS,
            Permission::EDIT_SALE => \App\Application\Company\Services\FeatureService::FEATURE_POS,
            Permission::DELETE_SALE => \App\Application\Company\Services\FeatureService::FEATURE_POS,
            Permission::VIEW_SALES => \App\Application\Company\Services\FeatureService::FEATURE_POS,
            Permission::REFUND_SALE => \App\Application\Company\Services\FeatureService::FEATURE_POS,
            
            // Supply permissions
            Permission::CREATE_SUPPLY => \App\Application\Company\Services\FeatureService::FEATURE_SUPPLIES,
            Permission::EDIT_SUPPLY => \App\Application\Company\Services\FeatureService::FEATURE_SUPPLIES,
            Permission::DELETE_SUPPLY => \App\Application\Company\Services\FeatureService::FEATURE_SUPPLIES,
            Permission::VIEW_SUPPLIES => \App\Application\Company\Services\FeatureService::FEATURE_SUPPLIES,
            
            // Report permissions
            Permission::VIEW_SALES_REPORTS => \App\Application\Company\Services\FeatureService::FEATURE_REPORTS,
            Permission::VIEW_STOCK_REPORTS => \App\Application\Company\Services\FeatureService::FEATURE_REPORTS,
            Permission::VIEW_FINANCIAL_REPORTS => \App\Application\Company\Services\FeatureService::FEATURE_REPORTS,
        ];

        return $permissionToFeatureMap[$permission] ?? null;
    }

    /**
     * Get permissions grouped by category for a role
     */
    public static function getPermissionsByCategoryForRole(Role $role): array
    {
        $rolePermissions = $role->permissions->pluck('name')->toArray();
        $permissionDefinitions = Permission::getPermissionDefinitions();
        
        $result = [];
        foreach ($permissionDefinitions as $category => $permissions) {
            $result[$category] = [
                'name' => ucfirst(str_replace('_', ' ', $category)),
                'permissions' => [],
            ];
            
            foreach ($permissions as $permissionName => $displayName) {
                $result[$category]['permissions'][] = [
                    'name' => $permissionName,
                    'display_name' => $displayName,
                    'has_permission' => in_array($permissionName, $rolePermissions),
                ];
            }
        }
        
        return $result;
    }

    /**
     * Create a custom role for a company or system-wide
     */
    public static function createCustomRole(?string $companyId, string $name, string $displayName, string $description, array $permissions = []): Role
    {
        // If company_id is provided, validate it exists
        if ($companyId) {
            $company = Company::find($companyId);
            if (!$company) {
                throw new \InvalidArgumentException("Company with ID {$companyId} not found");
            }
        }

        $role = Role::create([
            'name' => $name,
            'display_name' => $displayName,
            'description' => $description,
            'company_id' => $companyId, // Can be null for system-wide roles
            'guard_name' => 'web',
        ]);

        if (!empty($permissions)) {
            self::syncRolePermissions($role->id, $permissions);
        }

        return $role;
    }

    /**
     * Delete a role (only if it's not a default role)
     */
    public static function deleteRole(string $roleId): bool
    {
        $role = Role::find($roleId);
        if (!$role) {
            return false;
        }

        // Prevent deletion of default roles
        if ($role->isDefaultRole()) {
            throw new \InvalidArgumentException("Cannot delete default role: {$role->name}");
        }

        // Check if any users are assigned to this role
        if ($role->users()->count() > 0) {
            throw new \InvalidArgumentException("Cannot delete role that is assigned to users");
        }

        return $role->delete();
    }

    /**
     * Get all roles for a company
     */
    public static function getRolesForCompany(string $companyId): \Illuminate\Database\Eloquent\Collection
    {
        return Role::forCompany($companyId)->with('permissions')->get();
    }

    /**
     * Assign role to user
     */
    public static function assignRoleToUser($user, string $roleName): void
    {
        if (!$user->company_id) {
            throw new \InvalidArgumentException("User must be associated with a company");
        }

        $role = Role::forCompany($user->company_id)
            ->where('name', $roleName)
            ->first();

        if (!$role) {
            throw new \InvalidArgumentException("Role '{$roleName}' not found for company");
        }

        $user->syncRoles([$role]);
        
        // Clear permission cache to ensure changes take effect immediately
        app('cache')
            ->store(config('permission.cache.store') != 'default' ? config('permission.cache.store') : null)
            ->forget(config('permission.cache.key'));
    }

    /**
     * Seed admin roles with permissions
     */
    public static function seedAdminRoles(): void
    {
        // Check if permissions table exists before proceeding
        if (!\Schema::hasTable('permissions')) {
            \Log::warning('Permissions table does not exist yet. Skipping admin role seeding.');
            return;
        }

        // Create admin roles using Spatie's Role model with admin guard
        $adminRoles = [
            'super_admin' => [
                'display_name' => 'Super Administrator',
                'description' => 'Full system access with all permissions across all companies',
                'permissions' => Permission::getAllPermissionNames(), // All permissions (includes VIEW_ALL_DATA)
            ],
            'support_admin' => [
                'display_name' => 'Support Administrator',
                'description' => 'Support access to help companies with issues',
                'permissions' => [
                    Permission::ACCESS_ADMIN,
                    Permission::VIEW_PRODUCTS,
                    Permission::VIEW_PRODUCT_TAX_CATEGORIES,
                    Permission::VIEW_SALES,
                    Permission::VIEW_STOCK,
                    Permission::VIEW_SUPPLIES,
                    Permission::VIEW_SALES_REPORTS,
                    Permission::VIEW_STOCK_REPORTS,
                    Permission::VIEW_FINANCIAL_REPORTS,
                    Permission::MANAGE_USERS,
                    // Data access
                    Permission::VIEW_ALL_DATA,
                ],
            ],
            'company_admin' => [
                'display_name' => 'Company Administrator',
                'description' => 'Administrative access within a specific company',
                'permissions' => Permission::getAllPermissionNames(), // All permissions
            ],
        ];

        // Get or create System company for admin roles
        $systemCompany = \App\Domain\Company\Models\Company::firstOrCreate(
            ['name' => 'System'],
            [
                'kra_pin' => 'SYSTEM001',
                'address' => 'System Administration',
                'currency' => 'KES',
                'time_zone' => 'UTC',
                'status' => 'active',
            ]
        );

        foreach ($adminRoles as $roleName => $roleData) {
            $role = Role::firstOrCreate(
                [
                    'name' => $roleName,
                    'guard_name' => 'admin',
                ],
                [
                    'display_name' => $roleData['display_name'],
                    'description' => $roleData['description'],
                    'company_id' => $systemCompany->id, // Admin roles are tied to System company
                ]
            );

            // Sync permissions for the admin role
            $permissions = Permission::whereIn('name', $roleData['permissions'])
                ->where('guard_name', 'admin')
                ->get();
            
            $role->syncPermissions($permissions);
        }
    }

    /**
     * Assign admin role to admin user
     */
    public static function assignAdminRoleToAdmin($admin, string $roleName): void
    {
        $role = Role::where('name', $roleName)
            ->where('guard_name', 'admin')
            ->first();

        if (!$role) {
            throw new \InvalidArgumentException("Admin role '{$roleName}' not found");
        }

        $admin->syncRoles([$role]);
    }
}
