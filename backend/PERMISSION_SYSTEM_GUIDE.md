# Role-Based Permission System Guide

## Overview

Stockly now includes a comprehensive role-based permission system that allows fine-grained control over what users can do within the application. The system integrates with company-level feature toggles to provide maximum flexibility.

## Architecture

### User Types
1. **Super Admin** - Full system access across all companies
2. **Company Admin** - Full access within their company, can manage roles and permissions
3. **Company Users** - Regular users with specific roles and permissions

### Permission Hierarchy
- **Company Features** (e.g., POS, Supplies, Reports) - Can be enabled/disabled per company
- **Role Permissions** - Specific actions users can perform (e.g., create_sale, edit_product)
- **User Roles** - Collections of permissions (e.g., cashier, manager, admin)

## Automatic Role Seeding

When a company is created through any method (Filament UI, API, seeders, programmatically), the system **automatically** creates a complete set of default roles with their respective permissions. This ensures every company has a consistent set of roles ready for use.

The automatic seeding is handled by the `CompanyObserver`, which listens to company creation events and calls `PermissionService::seedDefaultRolesForCompany()`. If seeding fails (e.g., permissions not yet initialized), the error is logged but doesn't prevent company creation.

## Default Roles

The following roles are **automatically created** for every new company:

### Company Admin
- **All permissions** within the company
- Can manage other users and their roles
- Can toggle company features
- Cannot be deleted
- **Note**: This is a global role (not company-specific) shared by all company admins

### Manager
- POS operations (create, edit, view, refund sales)
- Product management (create, edit, view products, manage prices)
- Product tax category management
- Supply management (create, edit, view supplies)
- Stock management (adjust, transfer, view stock and movements)
- Report viewing (sales, stock, financial)
- Admin panel access
- User management
- Company-wide data access
- Documentation access

### Cashier
- Create and view sales
- View products and stock
- Branch-level data access only
- Basic POS operations focused on transaction processing

### Inventory Staff
- Product management (create, edit, view products, manage prices)
- Product tax category management
- Supply management (create, edit, view supplies)
- Stock management (adjust, transfer, view stock and movements)
- Branch-level data access
- No sales or user management access

### Accountant
- **Read-only** access to all operational data (sales, products, supplies, stock)
- View all reports (sales, stock, financial)
- Company-wide data access
- Documentation access
- Focused on financial reporting and analysis

### Store Supervisor
- All manager permissions **except** user management
- Complete POS operations (create, edit, view, refund sales)
- Full product and supply management
- Complete stock management
- All report viewing
- Company-wide data access
- Ideal for operational managers who don't need user management

### Sales Staff
- Create and view sales
- View products and stock (read-only)
- Branch-level data access only
- Focused on sales operations at branch level

### Stock Auditor
- **Read-only** stock monitoring
- View stock and stock movements
- View stock reports
- View products (read-only)
- View product tax categories (read-only)
- Branch-level data access
- Ideal for inventory auditing and compliance

### Supply Manager
- Supply management (create, edit, view supplies)
- Stock management (adjust, transfer, view stock and movements)
- View products and product tax categories (for reference)
- View stock reports
- Company-wide data access
- Documentation access
- Focused on supply chain and inventory operations

## Usage Examples

### In Controllers
```php
// Check if user can create a sale
if (!auth()->user()->can('create_sale')) {
    abort(403, 'Permission denied');
}

// Check both feature and permission
if (!FeatureService::checkFeatureAndPermission(
    auth()->user()->company_id, 
    'pos', 
    'create_sale', 
    auth()->user()
)) {
    abort(403, 'Feature not enabled or permission denied');
}
```

### In Routes
```php
// Simple permission check
Route::post('/sales', [SalesController::class, 'store'])
    ->middleware('permission:create_sale');

// Combined feature and permission check
Route::post('/sales', [SalesController::class, 'store'])
    ->middleware('feature.permission:create_sale');
```

### In Blade Templates
```php
@can('create_sale')
    <button>Create Sale</button>
@endcan

@can('manage_users')
    <a href="/users">Manage Users</a>
@endcan
```

## Filament Admin Integration

### Managing Roles
1. Navigate to **User Management > Roles**
2. View all company roles with permission counts
3. Create custom roles with specific permissions
4. Edit existing roles to modify permissions
5. Delete custom roles (default roles cannot be deleted)

### Permission Categories
Permissions are organized by category:
- **POS**: Sales-related permissions
- **Products**: Product management permissions
- **Supplies**: Supply management permissions
- **Stock**: Stock management permissions
- **Reports**: Report viewing permissions
- **Admin**: Administrative permissions
- **Users**: User management permissions

## API Integration

### Middleware Usage
```php
// Check permission only
Route::middleware('permission:view_products')->get('/products', ...);

// Check feature and permission
Route::middleware('feature.permission:create_sale')->post('/sales', ...);
```

### Response Format
When permission is denied, the API returns:
```json
{
    "success": false,
    "message": "Permission denied. You do not have the required permission: create_sale"
}
```

When feature is not enabled:
```json
{
    "success": false,
    "message": "Feature not enabled. The feature \"pos\" is not enabled for your company."
}
```

## Service Usage

### PermissionService
```php
use App\Application\User\Services\PermissionService;

// Create a custom role
$role = PermissionService::createCustomRole(
    $companyId,
    'custom_role',
    'Custom Role',
    'Description of custom role',
    ['view_products', 'create_sale']
);

// Assign role to user
PermissionService::assignRoleToUser($user, 'manager');

// Check permission with feature validation
$canCreate = PermissionService::checkPermissionWithFeature($user, 'create_sale');
```

### FeatureService
```php
use App\Application\Company\Services\FeatureService;

// Check if feature is enabled
$posEnabled = FeatureService::isFeatureEnabled($companyId, 'pos');

// Check both feature and permission
$canCreate = FeatureService::checkFeatureAndPermission(
    $companyId, 
    'pos', 
    'create_sale', 
    $user
);
```

## Database Structure

### Tables
- `permissions` - All available permissions
- `roles` - Company-specific roles
- `role_has_permissions` - Role-permission relationships
- `model_has_roles` - User-role relationships
- `model_has_permissions` - Direct user-permission relationships
- `admin_roles` - Admin-level roles (legacy)
- `company_features` - Company feature toggles

### Key Fields
- `company_id` - Scopes roles to specific companies
- `category` - Groups permissions by functionality
- `display_name` - Human-readable permission/role names

## Migration from Enum Roles

The system maintains backward compatibility with the existing enum-based role system:
- Users with enum roles will continue to work
- New users should use the spatie role system
- The `getRoleName()` method provides a unified interface

## Best Practices

1. **Use descriptive permission names** - `create_sale` instead of `create`
2. **Group related permissions** - Use categories to organize permissions
3. **Test both feature and permission** - Always check both when needed
4. **Use middleware for route protection** - Keep controllers clean
5. **Document custom roles** - Add clear descriptions for custom roles
6. **Regular permission audits** - Review and clean up unused permissions

## Troubleshooting

### Common Issues
1. **Permission not found** - Ensure permission is seeded in database
2. **Role not scoped to company** - Check company_id is set correctly
3. **Feature not enabled** - Verify company feature is enabled
4. **Middleware not working** - Check middleware is registered in bootstrap/app.php

### Debug Commands
```bash
# Seed permissions (required before companies can be created)
php artisan db:seed --class=PermissionSeeder

# Manually seed roles for an existing company (usually not needed - automatic)
php artisan tinker
>>> PermissionService::seedDefaultRolesForCompany('company-uuid');

# Check user permissions
>>> $user = User::find('user-uuid');
>>> $user->getAllPermissions();
>>> $user->getRoleNames();

# Verify roles for a company
>>> $company = Company::find('company-uuid');
>>> PermissionService::getRolesForCompany($company->id);
```

### Automatic Role Seeding

Roles are automatically created when a company is created. If you need to verify or re-seed roles:

1. **Check if roles exist**: Query the `roles` table filtered by `company_id`
2. **Manually re-seed**: Use `PermissionService::seedDefaultRolesForCompany($companyId)` in tinker
3. **Check logs**: Automatic seeding errors are logged but don't block company creation
