<?php

namespace Database\Seeders;

use App\Application\Company\Services\CompanyIndustryResolver;
use App\Domain\Branch\Models\Branch;
use App\Domain\Company\Models\Company;
use App\Domain\Product\Models\ProductCategory;
use Illuminate\Database\Seeder;

class RealWorldCategoryCatalogSeeder extends Seeder
{
    public function run(): void
    {
        $maps = [
            'supermarket' => [
                'Beverages','Snacks','Bakery','Dairy','Produce','Meat & Poultry','Frozen','Household','Personal Care','Baby'
            ],
            'pharmacy' => [
                'OTC Medicines','Prescription','Vitamins','First Aid','Personal Care','Baby Care','Medical Devices','Skincare','Haircare','Sanitary'
            ],
            'electronics' => [
                'Smartphones','Laptops','Accessories','Audio','TV & Video','Gaming','Networking','Storage','Printers','Wearables'
            ],
            'hardware' => [
                'Tools','Fasteners','Electrical','Plumbing','Paint','Lumber','Garden','Safety','Adhesives','Automotive'
            ],
            'restaurant' => [
                'Dry Goods','Dairy','Produce','Protein','Frozen','Beverages','Disposables','Cleaning','Spices','Condiments'
            ],
        ];

        $companies = Company::all(['id','name','industry']);
        foreach ($companies as $company) {
            $industry = CompanyIndustryResolver::resolve($company);
            $categories = $maps[$industry] ?? $maps['supermarket'];

            $branches = Branch::where('company_id', $company->id)->get(['id']);
            foreach ($branches as $branch) {
                foreach ($categories as $name) {
                    ProductCategory::firstOrCreate(
                        [
                            'company_id' => $company->id,
                            'branch_id' => $branch->id,
                            'name' => $name,
                        ],
                        [
                            'description' => $name . ' items',
                        ]
                    );
                }
            }
        }

        $this->command?->info('📚 Real-world categories seeded per branch');
    }
}








