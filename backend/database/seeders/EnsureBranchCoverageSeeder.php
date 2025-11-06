<?php

namespace Database\Seeders;

use App\Domain\Branch\Models\Branch;
use App\Domain\Product\Models\Product;
use App\Domain\Product\Models\ProductBranchPrice;
use App\Domain\Stock\Models\BranchStock;
use Illuminate\Database\Seeder;

class EnsureBranchCoverageSeeder extends Seeder
{
    public function run(): void
    {
        $branches = Branch::select('id', 'company_id')->get();
        foreach ($branches as $branch) {
            $products = Product::where('company_id', $branch->company_id)->pluck('id');
            foreach ($products as $productId) {
                // Ensure stock row exists
                BranchStock::firstOrCreate([
                    'company_id' => $branch->company_id,
                    'branch_id' => $branch->id,
                    'product_id' => $productId,
                ], [
                    'qty_on_hand' => 0,
                    'qty_reserved' => 0,
                    'average_cost' => 0,
                ]);

                // Ensure at least a base price row exists
                ProductBranchPrice::firstOrCreate([
                    'branch_id' => $branch->id,
                    'product_id' => $productId,
                ], [
                    'selling_price' => 0,
                    'cost_price' => 0,
                    'price_type' => 'standard',
                    'effective_from' => now(),
                ]);
            }
        }

        $this->command?->info('🏬 Ensured branch coverage: stock and prices exist for all branch-product pairs');
    }
}








