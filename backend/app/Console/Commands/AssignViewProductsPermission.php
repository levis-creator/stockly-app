<?php

namespace App\Console\Commands;

use App\Domain\User\Models\Permission;
use App\Domain\User\Models\User;
use Illuminate\Console\Command;

class AssignViewProductsPermission extends Command
{
    protected $signature = 'permission:assign-view-products {email?}';
    protected $description = 'Assign view_products permission to a user';

    public function handle()
    {
        $email = $this->argument('email') ?? $this->ask('Enter user email');
        
        $user = User::where('email', $email)->first();
        
        if (!$user) {
            $this->error("User with email {$email} not found");
            return 1;
        }
        
        $permission = Permission::where('name', Permission::VIEW_PRODUCTS)
            ->where('guard_name', 'web')
            ->first();
            
        if (!$permission) {
            $this->error('view_products permission not found. Run php artisan permission:seed first.');
            return 1;
        }
        
        $user->givePermissionTo($permission);
        $this->info("✓ Permission 'view_products' assigned to {$user->email}");
        
        // Also assign to manager role if user has one
        $managerRole = $user->roles()->where('name', 'manager')->first();
        if ($managerRole) {
            $managerRole->givePermissionTo($permission);
            $this->info("✓ Permission also assigned to manager role");
        }
        
        return 0;
    }
}






