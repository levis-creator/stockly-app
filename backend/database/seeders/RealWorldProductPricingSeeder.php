<?php

namespace Database\Seeders;

use App\Domain\Branch\Models\Branch;
use App\Domain\Product\Models\Product;
use App\Domain\Product\Models\ProductBranchPrice;
use Illuminate\Database\Seeder;

class RealWorldProductPricingSeeder extends Seeder
{
    public function run(): void
    {
        $branches = Branch::select('id', 'company_id')->get();
        foreach ($branches as $branch) {
            $products = Product::where('company_id', $branch->company_id)->select('id')->get();
            foreach ($products as $product) {
                ProductBranchPrice::firstOrCreate([
                    'branch_id' => $branch->id,
                    'product_id' => $product->id,
                ], [
                    'selling_price' => 10,
                    'cost_price' => 6,
                    'price_type' => 'standard',
                    'effective_from' => now(),
                ]);
            }
        }

        $this->command?->info('🏷️  Ensured product branch pricing exists');
    }
}








