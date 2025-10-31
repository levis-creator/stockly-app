<?php

namespace Database\Seeders;

use App\Domain\Branch\Models\Branch;
use App\Domain\Company\Models\Company;
use App\Domain\Product\Models\Product;
use App\Domain\Product\Models\ProductTaxCategory;
use App\Domain\Supply\Models\Supply;
use App\Domain\Supply\Models\SupplyCategory;
use App\Domain\User\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create demo company
        $company = Company::firstOrCreate(
            ['name' => 'Demo Store Ltd'],
            [
                'kra_pin' => 'A123456789B',
                'address' => '123 Demo Street, Nairobi, Kenya',
                'currency' => 'KES',
                'time_zone' => 'Africa/Nairobi',
                'status' => 'active',
            ]
        );

        // Create branches
        $mainBranch = Branch::firstOrCreate(
            ['name' => 'Main Branch'],
            [
                'company_id' => $company->id,
                'location' => 'Nairobi CBD',
                'status' => 'active',
            ]
        );

        $branch2 = Branch::firstOrCreate(
            ['name' => 'Westlands Branch'],
            [
                'company_id' => $company->id,
                'location' => 'Westlands, Nairobi',
                'status' => 'active',
            ]
        );

        // Create tax categories
        $standardVat = ProductTaxCategory::firstOrCreate(
            ['code' => 'VAT_STANDARD'],
            [
                'company_id' => $company->id,
                'rate_percent' => 16.0,
                'description' => 'Standard VAT Rate (16%)',
            ]
        );

        $zeroVat = ProductTaxCategory::firstOrCreate(
            ['code' => 'VAT_ZERO'],
            [
                'company_id' => $company->id,
                'rate_percent' => 0.0,
                'description' => 'Zero VAT Rate (0%)',
            ]
        );

        // Create supply categories
        $officeSupplies = SupplyCategory::firstOrCreate(
            ['name' => 'Office Supplies'],
            [
                'company_id' => $company->id,
                'description' => 'General office supplies and stationery',
            ]
        );

        $cleaningSupplies = SupplyCategory::firstOrCreate(
            ['name' => 'Cleaning Supplies'],
            [
                'company_id' => $company->id,
                'description' => 'Cleaning and maintenance supplies',
            ]
        );

        // Create demo users
        $manager = User::firstOrCreate(
            ['email' => 'manager@demostore.com'],
            [
                'company_id' => $company->id,
                'branch_id' => $mainBranch->id,
                'name' => 'Store Manager',
                'password' => Hash::make('Manager123!'),
                'role' => 'manager',
                'is_active' => true,
            ]
        );

        $cashier = User::firstOrCreate(
            ['email' => 'cashier@demostore.com'],
            [
                'company_id' => $company->id,
                'branch_id' => $mainBranch->id,
                'name' => 'Store Cashier',
                'password' => Hash::make('Cashier123!'),
                'role' => 'cashier',
                'is_active' => true,
            ]
        );

        // Create demo products
        $products = [
            [
                'name' => 'Coca Cola 500ml',
                'sku' => 'COKE-500ML',
                'barcode' => '1234567890123',
                'description' => 'Coca Cola soft drink 500ml bottle',
                'unit' => 'bottle',
                'tax_category_id' => $standardVat->id,
            ],
            [
                'name' => 'Bread Loaf',
                'sku' => 'BREAD-LOAF',
                'barcode' => '1234567890124',
                'description' => 'Fresh white bread loaf',
                'unit' => 'loaf',
                'tax_category_id' => $zeroVat->id,
            ],
            [
                'name' => 'Milk 1L',
                'sku' => 'MILK-1L',
                'barcode' => '1234567890125',
                'description' => 'Fresh milk 1 liter',
                'unit' => 'liter',
                'tax_category_id' => $zeroVat->id,
            ],
            [
                'name' => 'Rice 5kg',
                'sku' => 'RICE-5KG',
                'barcode' => '1234567890126',
                'description' => 'Basmati rice 5kg bag',
                'unit' => 'bag',
                'tax_category_id' => $zeroVat->id,
            ],
        ];

        foreach ($products as $productData) {
            Product::firstOrCreate(
                ['sku' => $productData['sku']],
                array_merge($productData, [
                    'company_id' => $company->id,
                    'branch_id' => null, // Available in all branches
                    'is_active' => true,
                ])
            );
        }

        // Create demo supplies
        $supplies = [
            [
                'name' => 'A4 Paper',
                'description' => 'White A4 printing paper',
                'unit' => 'ream',
                'cost_price' => 500.00,
                'quantity_on_hand' => 10,
                'reorder_level' => 5,
                'supply_category_id' => $officeSupplies->id,
            ],
            [
                'name' => 'Cleaning Detergent',
                'description' => 'Multi-purpose cleaning detergent',
                'unit' => 'bottle',
                'cost_price' => 200.00,
                'quantity_on_hand' => 20,
                'reorder_level' => 10,
                'supply_category_id' => $cleaningSupplies->id,
            ],
        ];

        foreach ($supplies as $supplyData) {
            Supply::firstOrCreate(
                ['name' => $supplyData['name']],
                array_merge($supplyData, [
                    'company_id' => $company->id,
                    'branch_id' => null, // Available in all branches
                    'is_active' => true,
                ])
            );
        }
    }
}
