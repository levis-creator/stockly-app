<?php

namespace Database\Seeders;

use App\Domain\Product\Models\ProductTaxCategory;
use Illuminate\Database\Seeder;

class ProductTaxCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('Seeding product tax categories...');
        
        // Get all companies to create tax categories for each
        $companies = \App\Domain\Company\Models\Company::all();
        
        if ($companies->isEmpty()) {
            $this->command->warn('No companies found. Please run CompanySeeder first.');
            return;
        }
        
        foreach ($companies as $company) {
            $this->createTaxCategoriesForCompany($company->id);
        }
        
        $this->command->info('Product tax categories seeded successfully!');
    }
    
    /**
     * Create default tax categories for a company
     */
    private function createTaxCategoriesForCompany(string $companyId): void
    {
        // Get company to create unique codes
        $company = \App\Domain\Company\Models\Company::find($companyId);
        $companyPrefix = strtoupper(substr($company->name, 0, 3));
        
        $taxCategories = [
            [
                'code' => $companyPrefix . '_STANDARD',
                'rate_percent' => 8.5,
                'description' => 'Standard tax rate for most products',
            ],
            [
                'code' => $companyPrefix . '_REDUCED',
                'rate_percent' => 2.5,
                'description' => 'Reduced tax rate for essential goods',
            ],
            [
                'code' => $companyPrefix . '_ZERO',
                'rate_percent' => 0.0,
                'description' => 'Zero tax rate for exempt products',
            ],
            [
                'code' => $companyPrefix . '_LUXURY',
                'rate_percent' => 15.0,
                'description' => 'Higher tax rate for luxury items',
            ],
        ];
        
        foreach ($taxCategories as $category) {
            ProductTaxCategory::firstOrCreate(
                [
                    'company_id' => $companyId,
                    'code' => $category['code'],
                ],
                [
                    'rate_percent' => $category['rate_percent'],
                    'description' => $category['description'],
                ]
            );
        }
    }
}

