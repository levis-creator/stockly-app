<?php

namespace Database\Seeders;

use App\Domain\Company\Models\Company;
use App\Domain\Branch\Models\Branch;
use App\Domain\Product\Models\Product;
use App\Domain\Product\Models\ProductCategory;
use Illuminate\Database\Seeder;

class ProductCategorySeeder extends Seeder
{
    public function run(): void
    {
        $names = [
            'Beverages', 'Snacks', 'Household', 'Personal Care', 'Dairy',
            'Bakery', 'Produce', 'Electronics', 'Office', 'Misc'
        ];

        $companies = Company::select('id', 'name')->get();
        foreach ($companies as $company) {
            $branches = Branch::where('company_id', $company->id)->get(['id']);
            $createdByBranch = [];
            foreach ($branches as $branch) {
                foreach ($names as $name) {
                    $createdByBranch[$branch->id][] = ProductCategory::firstOrCreate(
                        ['company_id' => $company->id, 'branch_id' => $branch->id, 'name' => $name],
                        ['description' => $name . ' items']
                    );
                }
            }

            // Assign categories to existing products without one, by branch if available
            $products = Product::where('company_id', $company->id)
                ->whereNull('product_category_id')
                ->get();
            foreach ($products as $product) {
                $branchId = $product->branch_id;
                $pool = ($branchId && isset($createdByBranch[$branchId])) ? $createdByBranch[$branchId] : array_merge(...array_values($createdByBranch));
                if (!empty($pool)) {
                    $category = $pool[array_rand($pool)];
                    $product->product_category_id = $category->id;
                    $product->save();
                }
            }
        }

        $this->command?->info('🗂️  Product categories seeded and assigned where missing');
    }
}


