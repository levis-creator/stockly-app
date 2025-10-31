<?php

namespace App\Console\Commands;

use App\Application\User\Services\PermissionService;
use Illuminate\Console\Command;

class UpdateManagerActivityLogPermission extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'permissions:update-manager-activity-logs';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Grant VIEW_ACTIVITY_LOGS permission to all existing manager roles';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $this->info('Updating manager roles with VIEW_ACTIVITY_LOGS permission...');
        
        try {
            $updatedCount = PermissionService::updateManagerRolesWithActivityLogPermission();
            
            $this->info("✓ Updated {$updatedCount} manager role(s) with VIEW_ACTIVITY_LOGS permission.");
            $this->info('✓ Permission cache cleared.');
            $this->newLine();
            $this->info('Done! Managers can now view activity logs.');
            $this->warn('Note: Users may need to log out and log back in for changes to take effect.');
            
            return Command::SUCCESS;
        } catch (\Exception $e) {
            $this->error('Error: ' . $e->getMessage());
            $this->warn('Make sure to run: php artisan db:seed --class=PermissionSeeder');
            
            return Command::FAILURE;
        }
    }
}

