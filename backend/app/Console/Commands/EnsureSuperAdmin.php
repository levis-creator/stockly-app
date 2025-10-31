<?php

namespace App\Console\Commands;

use App\Domain\User\Models\User;
use App\Domain\User\Models\Permission;
use App\Domain\User\Models\Role;
use App\Domain\Company\Models\Company;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class EnsureSuperAdmin extends Command
{
    protected $signature = 'ensure:super-admin';
    protected $description = 'Ensure super admin user exists with all permissions';

    public function handle()
    {
        $this->info('Ensuring super admin user exists...');

        // Get or create System company
        $systemCompany = Company::firstOrCreate(
            ['name' => 'System'],
            [
                'kra_pin' => 'SYSTEM001',
                'address' => 'System Administration',
                'currency' => 'KES',
                'time_zone' => 'UTC',
                'status' => 'active',
            ]
        );

        // Create super admin user
        $superAdmin = User::updateOrCreate(
            ['email' => 'superadmin@stockly.com'],
            [
                'name' => 'Super Administrator',
                'password' => Hash::make('SuperSecure123'),
                'is_active' => true,
                'company_id' => $systemCompany->id,
                'role' => 'manager',
            ]
        );

        $this->info('Super admin user: ' . $superAdmin->email);

        // Create super_admin role
        $superAdminRole = Role::firstOrCreate(
            ['name' => 'super_admin', 'guard_name' => 'web'],
            [
                'display_name' => 'Super Administrator',
                'description' => 'Full system access with all permissions across all companies',
                'company_id' => $systemCompany->id,
            ]
        );

        // Assign all web permissions to super_admin role
        $allWebPermissions = Permission::where('guard_name', 'web')->get();
        if ($allWebPermissions->count() > 0) {
            $superAdminRole->syncPermissions($allWebPermissions);
            $this->info('Assigned ' . $allWebPermissions->count() . ' permissions to super_admin role');
        }

        // Assign super_admin role to user
        $superAdmin->syncRoles([$superAdminRole]);
        $this->info('Assigned super_admin role to user');

        // Assign all permissions directly to the user
        foreach ($allWebPermissions as $permission) {
            if (!$superAdmin->hasPermissionTo($permission)) {
                $superAdmin->givePermissionTo($permission);
            }
        }
        $this->info('Assigned ' . $allWebPermissions->count() . ' permissions directly to super admin');

        // Ensure ACCESS_ADMIN permission specifically
        $accessAdminPermission = Permission::where('name', 'access_admin')
            ->where('guard_name', 'web')
            ->first();
        
        if ($accessAdminPermission && !$superAdmin->hasPermissionTo($accessAdminPermission)) {
            $superAdmin->givePermissionTo($accessAdminPermission);
            $this->info('Assigned ACCESS_ADMIN permission to super admin');
        }

        // Test password
        $passwordCheck = Hash::check('SuperSecure123', $superAdmin->password);
        $this->info('Password check: ' . ($passwordCheck ? 'PASS' : 'FAIL'));

        // Show user details
        $this->info('Super Admin Details:');
        $this->info('- Name: ' . $superAdmin->name);
        $this->info('- Email: ' . $superAdmin->email);
        $this->info('- Active: ' . ($superAdmin->is_active ? 'Yes' : 'No'));
        $this->info('- Company: ' . ($superAdmin->company ? $superAdmin->company->name : 'None'));
        $this->info('- Roles: ' . $superAdmin->roles->count());
        $this->info('- Permissions: ' . $superAdmin->permissions->count());

        return 0;
    }
}
