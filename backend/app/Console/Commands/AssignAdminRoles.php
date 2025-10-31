<?php

namespace App\Console\Commands;

use App\Domain\User\Models\User;
use Illuminate\Console\Command;
use Spatie\Permission\Models\Role;

class AssignAdminRoles extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'admin:assign-roles {--role=super_admin : The role to assign to all admins}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Assign admin roles to existing admin users';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $roleName = $this->option('role');
        
        // Check if role exists
        $role = Role::where('name', $roleName)
            ->where('guard_name', 'web')
            ->first();
            
        if (!$role) {
            $this->error("Role '{$roleName}' not found for web guard.");
            return 1;
        }
        
        // Get all admin users
        $admins = User::role('super_admin')->get();
        
        if ($admins->isEmpty()) {
            $this->info('No admin users found.');
            return 0;
        }
        
        $this->info("Found {$admins->count()} admin user(s).");
        
        // Assign role to each admin
        foreach ($admins as $admin) {
            if (!$admin->hasRole($roleName)) {
                $admin->assignRole($roleName);
                $this->info("Assigned '{$roleName}' role to admin: {$admin->name} ({$admin->email})");
            } else {
                $this->line("Admin {$admin->name} already has '{$roleName}' role.");
            }
        }
        
        $this->info('Admin role assignment completed successfully.');
        return 0;
    }
}
