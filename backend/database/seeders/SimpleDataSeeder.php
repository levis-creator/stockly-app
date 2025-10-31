<?php

namespace Database\Seeders;

use App\Domain\Branch\Models\Branch;
use App\Domain\Company\Models\Company;
use App\Domain\Product\Models\Product;
use App\Domain\Product\Models\ProductTaxCategory;
use App\Domain\Product\Models\ProductBranchPrice;
use App\Domain\Supply\Models\Supply;
use App\Domain\Supply\Models\SupplyCategory;
use App\Domain\Supplier\Models\Supplier;
use App\Domain\Sales\Models\Sale;
use App\Domain\Sales\Models\SaleItem;
use App\Domain\Stock\Models\BranchStock;
use App\Domain\User\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class SimpleDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('🌱 Seeding simple real-world data...');

        // Get the first company
        $company = Company::first();
        
        if (!$company) {
            $this->command->warn('No companies found. Please run CompanySeeder first.');
            return;
        }

        $this->command->info("📊 Seeding data for {$company->name}...");

        // Get company branches
        $branches = $company->branches;
        if ($branches->isEmpty()) {
            $this->command->warn("No branches found for {$company->name}. Skipping...");
            return;
        }

        // Seed suppliers
        $suppliers = $this->seedSuppliers($company);

        // Seed supply categories and supplies
        $supplyCategories = $this->seedSupplyCategories($company);
        $supplies = $this->seedSupplies($company, $supplyCategories);

        // Seed product tax categories
        $taxCategories = $this->seedProductTaxCategories($company);

        // Seed products
        $products = $this->seedProducts($company, $taxCategories);

        // Seed product branch prices
        $this->seedProductBranchPrices($products, $branches);

        // Seed branch stocks
        $this->seedBranchStocks($products, $branches);

        // Seed sales
        $this->seedSales($company, $branches, $products);

        $this->command->info("✅ Completed seeding data for {$company->name}");
    }

    private function seedSuppliers(Company $company): array
    {
        $suppliers = [
            [
                'name' => 'Nairobi Wholesale Ltd',
                'contact_person' => 'John Kamau',
                'email' => 'orders@nairobisupplies.co.ke',
                'phone' => '+254 700 123456',
                'address' => 'Industrial Area, Nairobi',
                'payment_terms' => 'Net 30',
                'is_active' => true,
            ],
            [
                'name' => 'Mombasa Distributors',
                'contact_person' => 'Ahmed Hassan',
                'email' => 'sales@mombasadist.co.ke',
                'phone' => '+254 700 234567',
                'address' => 'Port Reitz, Mombasa',
                'payment_terms' => 'Net 15',
                'is_active' => true,
            ],
        ];

        $createdSuppliers = [];
        foreach ($suppliers as $supplierData) {
            $supplier = Supplier::firstOrCreate(
                [
                    'company_id' => $company->id,
                    'name' => $supplierData['name'],
                ],
                array_merge($supplierData, ['company_id' => $company->id])
            );
            $createdSuppliers[] = $supplier;
        }

        $this->command->info("  📦 Created " . count($createdSuppliers) . " suppliers");
        return $createdSuppliers;
    }

    private function seedSupplyCategories(Company $company): array
    {
        $categories = [
            ['name' => 'Office Supplies', 'description' => 'General office supplies and stationery'],
            ['name' => 'Cleaning Supplies', 'description' => 'Cleaning and maintenance supplies'],
        ];

        $createdCategories = [];
        foreach ($categories as $categoryData) {
            $category = SupplyCategory::firstOrCreate(
                [
                    'company_id' => $company->id,
                    'name' => $categoryData['name'],
                ],
                array_merge($categoryData, ['company_id' => $company->id])
            );
            $createdCategories[] = $category;
        }

        $this->command->info("  📁 Created " . count($createdCategories) . " supply categories");
        return $createdCategories;
    }

    private function seedSupplies(Company $company, array $categories): array
    {
        $supplies = [
            [
                'name' => 'A4 White Paper (500 sheets)',
                'description' => 'High quality A4 printing paper',
                'unit' => 'ream',
                'cost_price' => 450.00,
                'quantity_on_hand' => 25,
                'reorder_level' => 10,
                'supply_category_id' => $categories[0]->id,
            ],
            [
                'name' => 'Blue Ink Pens (Box of 50)',
                'description' => 'Standard blue ballpoint pens',
                'unit' => 'box',
                'cost_price' => 800.00,
                'quantity_on_hand' => 15,
                'reorder_level' => 5,
                'supply_category_id' => $categories[0]->id,
            ],
            [
                'name' => 'Multi-Purpose Cleaner 5L',
                'description' => 'All-purpose cleaning solution',
                'unit' => 'bottle',
                'cost_price' => 350.00,
                'quantity_on_hand' => 20,
                'reorder_level' => 8,
                'supply_category_id' => $categories[1]->id,
            ],
        ];

        $createdSupplies = [];
        foreach ($supplies as $supplyData) {
            $supply = Supply::firstOrCreate(
                [
                    'company_id' => $company->id,
                    'name' => $supplyData['name'],
                ],
                array_merge($supplyData, ['company_id' => $company->id])
            );
            $createdSupplies[] = $supply;
        }

        $this->command->info("  📦 Created " . count($createdSupplies) . " supplies");
        return $createdSupplies;
    }

    private function seedProductTaxCategories(Company $company): array
    {
        $taxCategories = [
            [
                'code' => 'STANDARD',
                'rate_percent' => 16.0,
                'description' => 'Standard VAT rate (16%)',
            ],
            [
                'code' => 'ZERO',
                'rate_percent' => 0.0,
                'description' => 'Zero-rated items (0%)',
            ],
        ];

        $createdCategories = [];
        foreach ($taxCategories as $categoryData) {
            $category = ProductTaxCategory::firstOrCreate(
                [
                    'company_id' => $company->id,
                    'code' => $categoryData['code'],
                ],
                array_merge($categoryData, ['company_id' => $company->id])
            );
            $createdCategories[] = $category;
        }

        $this->command->info("  🏷️ Created " . count($createdCategories) . " tax categories");
        return $createdCategories;
    }

    private function seedProducts(Company $company, array $taxCategories): array
    {
        $products = [
            [
                'sku' => 'COKE-500ML',
                'barcode' => '1234567890123',
                'name' => 'Coca Cola 500ml',
                'description' => 'Refreshing Coca Cola soft drink',
                'unit' => 'bottle',
                'tax_category_id' => $taxCategories[0]->id,
            ],
            [
                'sku' => 'BREAD-WHITE',
                'barcode' => '1234567890124',
                'name' => 'White Bread Loaf',
                'description' => 'Fresh white bread loaf',
                'unit' => 'loaf',
                'tax_category_id' => $taxCategories[1]->id,
            ],
            [
                'sku' => 'MILK-FRESH-1L',
                'barcode' => '1234567890125',
                'name' => 'Fresh Milk 1L',
                'description' => 'Fresh whole milk',
                'unit' => 'liter',
                'tax_category_id' => $taxCategories[1]->id,
            ],
            [
                'sku' => 'RICE-BASMATI-5KG',
                'barcode' => '1234567890126',
                'name' => 'Basmati Rice 5kg',
                'description' => 'Premium basmati rice',
                'unit' => 'bag',
                'tax_category_id' => $taxCategories[1]->id,
            ],
            [
                'sku' => 'PHONE-SAMSUNG-A54',
                'barcode' => '1234567890127',
                'name' => 'Samsung Galaxy A54',
                'description' => 'Latest Samsung smartphone',
                'unit' => 'piece',
                'tax_category_id' => $taxCategories[0]->id,
            ],
        ];

        $createdProducts = [];
        foreach ($products as $productData) {
            $product = Product::firstOrCreate(
                [
                    'company_id' => $company->id,
                    'sku' => $productData['sku'],
                ],
                array_merge($productData, [
                    'company_id' => $company->id,
                    'is_active' => true,
                ])
            );
            $createdProducts[] = $product;
        }

        $this->command->info("  🛍️ Created " . count($createdProducts) . " products");
        return $createdProducts;
    }

    private function seedProductBranchPrices(array $products, $branches): void
    {
        foreach ($products as $product) {
            foreach ($branches as $branch) {
                // Generate realistic prices
                $basePrice = rand(50, 2000); // Base price in cents
                $price = $basePrice / 100; // Convert to decimal

                ProductBranchPrice::firstOrCreate(
                    [
                        'product_id' => $product->id,
                        'branch_id' => $branch->id,
                    ],
                    [
                        'product_id' => $product->id,
                        'branch_id' => $branch->id,
                        'selling_price' => $price,
                        'cost_price' => $price * 0.6, // 60% of selling price
                        'is_active' => true,
                    ]
                );
            }
        }

        $this->command->info("  💰 Created branch-specific pricing");
    }

    private function seedBranchStocks(array $products, $branches): void
    {
        foreach ($products as $product) {
            foreach ($branches as $branch) {
                $quantity = rand(0, 100);
                $reorderLevel = rand(5, 20);

                BranchStock::firstOrCreate(
                    [
                        'product_id' => $product->id,
                        'branch_id' => $branch->id,
                    ],
                    [
                        'product_id' => $product->id,
                        'branch_id' => $branch->id,
                        'quantity_on_hand' => $quantity,
                        'reserved_quantity' => rand(0, min(5, $quantity)),
                        'reorder_level' => $reorderLevel,
                        'reorder_quantity' => rand($reorderLevel * 2, $reorderLevel * 5),
                        'last_restocked_at' => Carbon::now()->subDays(rand(1, 30)),
                    ]
                );
            }
        }

        $this->command->info("  📦 Created branch stock levels");
    }

    private function seedSales(Company $company, $branches, array $products): void
    {
        $users = User::where('company_id', $company->id)->get();
        if ($users->isEmpty()) return;

        $statuses = ['completed', 'pending'];
        
        // Create 10 sales per company
        $saleCount = 10;
        
        for ($i = 0; $i < $saleCount; $i++) {
            $branch = $branches->random();
            $user = $users->random();
            $status = $statuses[array_rand($statuses)];
            
            $subtotal = rand(100, 5000) / 100;
            $discount = rand(0, $subtotal * 0.2) / 100; // Up to 20% discount
            $taxAmount = ($subtotal - $discount) * 0.16; // 16% VAT
            $totalAmount = $subtotal - $discount + $taxAmount;
            $costTotal = $subtotal * 0.6; // Assume 60% cost
            $profitAmount = $totalAmount - $costTotal;
            $profitMargin = $totalAmount > 0 ? ($profitAmount / $totalAmount) * 100 : 0;

            $sale = Sale::create([
                'company_id' => $company->id,
                'branch_id' => $branch->id,
                'user_id' => $user->id,
                'total_amount' => $totalAmount,
                'subtotal' => $subtotal,
                'discount' => $discount,
                'total_discount' => $discount,
                'tax_amount' => $taxAmount,
                'cost_total' => $costTotal,
                'profit_amount' => $profitAmount,
                'profit_margin_percentage' => $profitMargin,
                'status' => $status,
                'created_at' => Carbon::now()->subDays(rand(1, 30)),
            ]);

            // Add 1-3 items to each sale
            $itemCount = rand(1, 3);
            $selectedProducts = collect($products)->random($itemCount);
            
            foreach ($selectedProducts as $product) {
                $quantity = rand(1, 3);
                $unitPrice = rand(50, 1000) / 100;
                $totalPrice = $unitPrice * $quantity;
                $itemDiscount = rand(0, $totalPrice * 0.1) / 100; // Up to 10% item discount
                $itemTax = ($totalPrice - $itemDiscount) * 0.16;
                $itemCost = $unitPrice * 0.6; // 60% cost
                $itemProfit = ($unitPrice - $itemCost) * $quantity;

                SaleItem::create([
                    'sale_id' => $sale->id,
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'total_price' => $totalPrice,
                    'discount_amount' => $itemDiscount,
                    'tax_amount' => $itemTax,
                    'cost_price' => $itemCost,
                    'profit_amount' => $itemProfit,
                ]);
            }
        }

        $this->command->info("  💳 Created sales transactions");
    }
}
