<?php

namespace Database\Seeders;

use App\Application\User\Services\PermissionService;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('Seeding permissions...');
        
        PermissionService::seedDefaultPermissions();
        
        $this->command->info('Permissions seeded successfully!');
    }
}
