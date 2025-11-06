<?php

namespace Database\Seeders;

use App\Domain\Branch\Models\Branch;
use App\Domain\Product\Models\Product;
use App\Domain\Stock\Models\BranchStock;
use Illuminate\Database\Seeder;

class RealWorldBranchStocksSeeder extends Seeder
{
    public function run(): void
    {
        $branches = Branch::select('id', 'company_id')->get();
        foreach ($branches as $branch) {
            $products = Product::where('company_id', $branch->company_id)->select('id')->get();
            foreach ($products as $product) {
                BranchStock::firstOrCreate([
                    'company_id' => $branch->company_id,
                    'branch_id' => $branch->id,
                    'product_id' => $product->id,
                ], [
                    'qty_on_hand' => rand(5, 50),
                    'qty_reserved' => 0,
                    'average_cost' => rand(200, 800) / 100,
                ]);
            }
        }

        $this->command?->info('📦 Ensured branch stocks exist');
    }
}








