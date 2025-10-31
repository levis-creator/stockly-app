<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            PermissionSeeder::class,
            SuperAdminSeeder::class,
            SupportAdminSeeder::class,
            CompanySeeder::class,
            RoleSeeder::class,
            UserSeeder::class,
            ProductTaxCategorySeeder::class,
        ]);

        $profile = strtolower((string) env('SEED_PROFILE', 'default'));
        if ($profile === 'realworld') {
            $this->call([
                RealWorldCategoryCatalogSeeder::class,
                RealWorldBranchProductsSeeder::class,
                RealWorldProductPricingSeeder::class,
                RealWorldBranchStocksSeeder::class,
                EnsureBranchCoverageSeeder::class,
            ]);
        } else {
            $this->call([
                RealWorldProductsSeeder::class,
                ProductCategorySeeder::class,
                RealWorldProductPricingSeeder::class,
                RealWorldBranchStocksSeeder::class,
                EnsureBranchCoverageSeeder::class,
            ]);
        }
    }
}
