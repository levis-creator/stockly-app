<?php

namespace Database\Seeders;

use App\Application\User\Services\PermissionService;
use App\Domain\Company\Models\Company;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('Seeding company roles...');
        
        // Seed default roles for all existing companies
        $companies = Company::all();
        
        foreach ($companies as $company) {
            $this->command->info("Seeding roles for company: {$company->name}");
            PermissionService::seedDefaultRolesForCompany($company->id);
        }
        
        $this->command->info('Company roles seeded successfully!');
    }
}
