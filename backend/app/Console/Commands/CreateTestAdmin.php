<?php

namespace App\Console\Commands;

use App\Domain\User\Models\User;
use App\Domain\User\Models\Permission;
use App\Domain\Company\Models\Company;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class CreateTestAdmin extends Command
{
    protected $signature = 'create:test-admin';
    protected $description = 'Create a test admin user for debugging';

    public function handle()
    {
        $this->info('Creating test admin user...');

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

        // Create test admin user
        $user = User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Test Administrator',
                'password' => Hash::make('SuperSecure123'),
                'is_active' => true,
                'company_id' => $systemCompany->id,
                'role' => 'manager',
            ]
        );

        $this->info('User created/updated: ' . $user->email);

        // Check if ACCESS_ADMIN permission exists
        $accessAdminPermission = Permission::where('name', 'access_admin')
            ->where('guard_name', 'web')
            ->first();

        if ($accessAdminPermission) {
            $this->info('ACCESS_ADMIN permission found');
            if (!$user->hasPermissionTo($accessAdminPermission)) {
                $user->givePermissionTo($accessAdminPermission);
                $this->info('ACCESS_ADMIN permission assigned');
            } else {
                $this->info('ACCESS_ADMIN permission already assigned');
            }
        } else {
            $this->error('ACCESS_ADMIN permission not found!');
        }

        // Test password
        $passwordCheck = Hash::check('SuperSecure123', $user->password);
        $this->info('Password check: ' . ($passwordCheck ? 'PASS' : 'FAIL'));

        // Show user details
        $this->info('User Details:');
        $this->info('- Name: ' . $user->name);
        $this->info('- Email: ' . $user->email);
        $this->info('- Active: ' . ($user->is_active ? 'Yes' : 'No'));
        $this->info('- Company: ' . ($user->company ? $user->company->name : 'None'));
        $this->info('- Permissions: ' . $user->permissions->count());

        return 0;
    }
}