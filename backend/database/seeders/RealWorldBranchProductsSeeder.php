<?php

namespace Database\Seeders;

use App\Domain\Branch\Models\Branch;
use App\Domain\Product\Models\Product;
use App\Domain\Product\Models\ProductCategory;
use App\Domain\Product\Models\ProductTaxCategory;
use Illuminate\Database\Seeder;

class RealWorldBranchProductsSeeder extends Seeder
{
    public function run(): void
    {
        // 50 products per branch, linked to that branch's categories
        $perBranch = (int) env('REALWORLD_PRODUCTS_PER_BRANCH', 50);

        $branches = Branch::select('id','company_id')->get();
        foreach ($branches as $branch) {
            $companyPrefix = strtoupper(substr((string) $branch->company_id, 0, 4));
            $branchPrefix = strtoupper(substr((string) $branch->id, 0, 4));

            $tax = ProductTaxCategory::where('company_id', $branch->company_id)->inRandomOrder()->first();
            $catIds = ProductCategory::where('company_id', $branch->company_id)
                ->where('branch_id', $branch->id)
                ->pluck('id')
                ->all();
            if (empty($catIds)) {
                // no categories for this branch yet, skip safely
                continue;
            }

            for ($i = 1; $i <= $perBranch; $i++) {
                $sku = $companyPrefix . '-' . $branchPrefix . '-SKU-' . str_pad((string)$i, 3, '0', STR_PAD_LEFT);
                $barcode = $companyPrefix . '-' . $branchPrefix . '-BC' . str_pad((string)$i, 6, '0', STR_PAD_LEFT);
                $categoryId = $catIds[array_rand($catIds)];

                Product::firstOrCreate(
                    ['sku' => $sku],
                    [
                        'company_id' => $branch->company_id,
                        'branch_id' => $branch->id,
                        'barcode' => $barcode,
                        'name' => 'Branch ' . substr($branch->id,0,4) . ' Product ' . $i,
                        'description' => 'Auto-generated branch product',
                        'unit' => 'pcs',
                        'tax_category_id' => $tax?->id,
                        'product_category_id' => $categoryId,
                        'is_active' => true,
                    ]
                );
            }
        }

        $this->command?->info('🧩 Real-world products seeded per branch');
    }
}








