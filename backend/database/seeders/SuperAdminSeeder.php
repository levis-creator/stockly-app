<?php

namespace Database\Seeders;

use App\Domain\User\Models\User;
use App\Domain\User\Models\Permission;
use App\Domain\User\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('Creating super admin...');

        // First, seed admin roles to ensure they exist
        \App\Application\User\Services\PermissionService::seedAdminRoles();

        // Create global company admin role
        \App\Application\User\Services\PermissionService::seedGlobalCompanyAdminRole();

        // Create or get System company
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

        // Create super admin user
        $superAdmin = User::firstOrCreate(
            ['email' => env('ADMIN_EMAIL', 'superadmin@stockly.com')],
            [
                'name' => 'Super Administrator',
                'password' => Hash::make(env('ADMIN_PASSWORD', 'SuperSecure123')),
                'is_active' => true,
                'company_id' => $systemCompany->id, // Super admin is tied to System company
                'role' => 'manager', // Use manager as default enum role
            ]
        );

        // Create super_admin role with web guard (since User model uses web guard)
        $superAdminRole = Role::firstOrCreate(
            ['name' => 'super_admin', 'guard_name' => 'web'],
            [
                'display_name' => 'Super Administrator',
                'description' => 'Full system access with all permissions across all companies',
                'company_id' => $systemCompany->id, // Super admin role is tied to System company
            ]
        );

        // Assign all web permissions to super_admin role
        // Check if permissions table exists before querying
        $allWebPermissions = collect();
        if (\Schema::hasTable('permissions')) {
            $allWebPermissions = Permission::where('guard_name', 'web')->get();
            if ($allWebPermissions->count() > 0) {
                $superAdminRole->syncPermissions($allWebPermissions);
                $this->command->info('Assigned ' . $allWebPermissions->count() . ' permissions to super_admin role');
            }
        } else {
            $this->command->warn('Permissions table does not exist yet. Run migrations first.');
        }

        // Assign super_admin role to user
        if (!$superAdmin->hasRole('super_admin')) {
            $superAdmin->assignRole('super_admin');
            $this->command->info('Assigned super_admin role to user');
        }

        // Also assign all permissions directly to the user for maximum access
        if (\Schema::hasTable('permissions') && $allWebPermissions->count() > 0) {
            foreach ($allWebPermissions as $permission) {
                if (!$superAdmin->hasPermissionTo($permission)) {
                    $superAdmin->givePermissionTo($permission);
                }
            }
            $this->command->info('Assigned ' . $allWebPermissions->count() . ' permissions to super admin');
        }

        // Ensure the user has ACCESS_ADMIN permission specifically
        if (\Schema::hasTable('permissions')) {
            $accessAdminPermission = Permission::where('name', 'access_admin')
                ->where('guard_name', 'web')
                ->first();
            
            if ($accessAdminPermission && !$superAdmin->hasPermissionTo($accessAdminPermission)) {
                $superAdmin->givePermissionTo($accessAdminPermission);
                $this->command->info('Assigned ACCESS_ADMIN permission to super admin');
            }
        }

        $this->command->info('Super admin created successfully!');
        $this->command->info('Email: ' . $superAdmin->email);
        $this->command->info('Password: ' . (env('ADMIN_PASSWORD', 'SuperSecure123')));
    }
}
