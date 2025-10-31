<?php

namespace Database\Seeders;

use App\Domain\Company\Models\Company;
use App\Application\Company\Services\FeatureService;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CompanyFeatureSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Seed default features for all existing companies
        $companies = Company::all();

        foreach ($companies as $company) {
            FeatureService::seedDefaultFeatures($company->id);
        }

        $this->command->info('Default features seeded for ' . $companies->count() . ' companies.');
    }
}
