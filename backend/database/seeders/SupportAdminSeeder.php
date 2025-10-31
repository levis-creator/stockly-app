<?php

namespace Database\Seeders;

use App\Domain\User\Models\User;
use App\Domain\User\Models\Permission;
use App\Domain\User\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SupportAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('Creating support admin...');

        // Get or create System company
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

        // Create support admin user
        $supportAdmin = User::firstOrCreate(
            ['email' => 'support@stockly.com'],
            [
                'name' => 'Support Administrator',
                'password' => Hash::make('Support123!'),
                'is_active' => true,
                'company_id' => $systemCompany->id, // Support admin is tied to System company
                'role' => 'manager', // Use manager as default enum role
            ]
        );

        // Create support_admin role with web guard (since User model uses web guard)
        $supportAdminRole = Role::firstOrCreate(
            ['name' => 'support_admin', 'guard_name' => 'web'],
            [
                'display_name' => 'Support Administrator',
                'description' => 'Support access to help companies with issues',
                'company_id' => $systemCompany->id, // System-wide role
            ]
        );

        // Assign support permissions to support_admin role
        // Check if permissions table exists before querying
        if (\Schema::hasTable('permissions')) {
            $supportPermissions = Permission::whereIn('name', [
                'access_admin',
                'view_products',
                'view_product_tax_categories',
                'view_sales',
                'view_stock',
                'view_supplies',
                'view_sales_reports',
                'view_stock_reports',
                'view_financial_reports',
                'manage_users',
                'view_all_data',
            ])->where('guard_name', 'web')->get();

            if ($supportPermissions->count() > 0) {
                $supportAdminRole->syncPermissions($supportPermissions);
                $this->command->info('Assigned ' . $supportPermissions->count() . ' permissions to support_admin role');
            }
        } else {
            $this->command->warn('Permissions table does not exist yet. Run migrations first.');
        }

        // Assign support_admin role to user
        if (!$supportAdmin->hasRole('support_admin')) {
            $supportAdmin->assignRole('support_admin');
            $this->command->info('Assigned support_admin role to user');
        }

        $this->command->info('Support admin created successfully!');
        $this->command->info('Email: ' . $supportAdmin->email);
        $this->command->info('Password: Support123!');
    }
}
