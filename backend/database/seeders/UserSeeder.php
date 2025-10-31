<?php

namespace Database\Seeders;

use App\Application\User\Services\PermissionService;
use App\Domain\Company\Models\Company;
use App\Domain\User\Models\Role;
use App\Domain\User\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('Seeding users...');
        
        // Get the first company
        $company = Company::first();
        if (!$company) {
            $this->command->warn('No companies found. Please run CompanySeeder first.');
            return;
        }

        // Get the first branch for this company
        $branch = $company->branches()->first();
        
        if (!$branch) {
            $this->command->warn('No branches found for company. Creating a default branch...');
            $branch = \App\Domain\Branch\Models\Branch::create([
                'company_id' => $company->id,
                'name' => 'Main Branch',
                'location' => 'Main Office Location',
                'status' => 'active',
            ]);
            $this->command->info("Created default branch: {$branch->name} (ID: {$branch->id})");
        } else {
            $this->command->info("Using existing branch: {$branch->name} (ID: {$branch->id})");
        }

        // Create a second branch for demonstration
        $branch2 = \App\Domain\Branch\Models\Branch::create([
            'company_id' => $company->id,
            'name' => 'Downtown Branch',
            'location' => '123 Main Street, Downtown',
            'status' => 'active',
        ]);
        $this->command->info("Created second branch: {$branch2->name} (ID: {$branch2->id})");

        // Ensure both branches exist before creating users
        if (!$branch || !$branch2) {
            $this->command->error('Failed to create branches. Cannot proceed with user creation.');
            return;
        }

        // Create demo users with different roles and branch assignments
        $users = [
            [
                'name' => 'John Manager',
                'email' => 'manager@example.com',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'spatie_role' => 'manager',
                'branch_id' => $branch->id, // Assigned to Main Branch
                'is_active' => true,
            ],
            [
                'name' => 'Jane Cashier',
                'email' => 'cashier@example.com',
                'password' => Hash::make('password'),
                'role' => 'cashier',
                'spatie_role' => 'cashier',
                'branch_id' => $branch->id, // Assigned to Main Branch
                'is_active' => true,
            ],
            [
                'name' => 'Bob Inventory',
                'email' => 'inventory@example.com',
                'password' => Hash::make('password'),
                'role' => 'manager', // Changed from 'admin' to 'manager'
                'spatie_role' => 'inventory_staff',
                'branch_id' => $branch2->id, // Assigned to Downtown Branch
                'is_active' => true,
            ],
            [
                'name' => 'Alice Admin',
                'email' => 'admin@example.com',
                'password' => Hash::make('password'),
                'role' => 'manager', // Changed from 'admin' to 'manager'
                'spatie_role' => 'company_admin',
                'branch_id' => null, // No specific branch - can access all branches
                'is_active' => true,
            ],
            [
                'name' => 'Sarah Cashier',
                'email' => 'sarah@example.com',
                'password' => Hash::make('password'),
                'role' => 'cashier',
                'spatie_role' => 'cashier',
                'branch_id' => $branch2->id, // Assigned to Downtown Branch
                'is_active' => true,
            ],
        ];

        foreach ($users as $userData) {
            $spatieRoleName = $userData['spatie_role'];
            $branchId = $userData['branch_id'] ?? null;
            unset($userData['spatie_role'], $userData['branch_id']);

            // Create the user (or find existing one)
            $user = User::firstOrCreate(
                [
                    'email' => $userData['email'],
                ],
                [
                    'company_id' => $company->id,
                    'branch_id' => $branchId,
                    'name' => $userData['name'],
                    'password' => $userData['password'],
                    'role' => $userData['role'],
                    'is_active' => $userData['is_active'],
                ]
            );

            // Assign spatie role
            $spatieRole = Role::forCompany($company->id)
                ->where('name', $spatieRoleName)
                ->first();

            if ($spatieRole) {
                $user->syncRoles([$spatieRole]);
            }

            $branchInfo = $user->branch_id ? " at {$user->branch->name}" : " (all branches)";
            $action = $user->wasRecentlyCreated ? "Created" : "Found existing";
            $this->command->info("{$action} user: {$user->name} ({$user->email}) with role: {$spatieRoleName}{$branchInfo}");
        }
        
        $this->command->info('Users seeded successfully!');
    }
}
