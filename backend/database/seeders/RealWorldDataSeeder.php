<?php

namespace Database\Seeders;

use App\Domain\Branch\Models\Branch;
use App\Domain\Company\Models\Company;
use App\Domain\Product\Models\Product;
use App\Domain\Product\Models\ProductTaxCategory;
use App\Domain\Product\Models\ProductBranchPrice;
use App\Domain\Product\Models\ProductImage;
use App\Domain\Supply\Models\Supply;
use App\Domain\Supply\Models\SupplyCategory;
use App\Domain\Supplier\Models\Supplier;
use App\Domain\PurchaseOrder\Models\PurchaseOrder;
use App\Domain\PurchaseOrder\Models\PurchaseOrderItem;
use App\Domain\Sales\Models\Sale;
use App\Domain\Sales\Models\SaleItem;
use App\Domain\Stock\Models\BranchStock;
use App\Domain\Stock\Models\StockMovement;
use App\Domain\User\Models\User;
use App\Domain\Discount\Models\DiscountRule;
use App\Domain\Discount\Models\DiscountApplication;
use App\Domain\Discount\Models\Promotion;
use App\Domain\Product\Models\ProductBundle;
use App\Domain\Product\Models\BundleItem;
use App\Domain\Product\Models\PriceTier;
use App\Domain\Product\Models\ProductPriceTier;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class RealWorldDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('🌱 Seeding real-world data...');

        // Get all companies
        $companies = Company::all();
        
        if ($companies->isEmpty()) {
            $this->command->warn('No companies found. Please run CompanySeeder first.');
            return;
        }

        foreach ($companies as $company) {
            $this->seedCompanyData($company);
        }

        $this->command->info('✅ Real-world data seeded successfully!');
    }

    private function seedCompanyData(Company $company): void
    {
        $this->command->info("📊 Seeding data for {$company->name}...");

        // Get company branches
        $branches = $company->branches;
        if ($branches->isEmpty()) {
            $this->command->warn("No branches found for {$company->name}. Skipping...");
            return;
        }

        // Determine company type and get specific data
        $companyType = $this->getCompanyType($company->name);
        
        // Seed suppliers based on company type
        $suppliers = $this->seedSuppliersByType($company, $companyType);

        // Seed supply categories and supplies based on company type
        $supplyCategories = $this->seedSupplyCategoriesByType($company, $companyType);
        $supplies = $this->seedSuppliesByType($company, $supplyCategories, $companyType);

        // Seed product tax categories
        $taxCategories = $this->seedProductTaxCategories($company);

        // Seed products based on company type
        $products = $this->seedProductsByType($company, $taxCategories, $companyType);

        // Seed product images
        $this->seedProductImages($products);

        // Seed product branch prices
        $this->seedProductBranchPrices($products, $branches);

        // Seed price tiers
        $priceTiers = $this->seedPriceTiers($company);

        // Seed product price tiers
        $this->seedProductPriceTiers($products, $priceTiers);

        // Seed branch stocks
        $this->seedBranchStocks($products, $branches);

        // Seed stock movements
        $this->seedStockMovements($products, $branches);

        // Seed purchase orders with items
        $this->seedPurchaseOrdersWithItems($company, $suppliers, $branches, $products);

        // Seed product cost history
        $this->seedProductCostHistory($products);

        // Seed discount rules and promotions based on company type
        $this->seedDiscountRulesByType($company, $companyType);
        $this->seedPromotionsByType($company, $companyType);

        // Seed product bundles based on company type
        $this->seedProductBundlesByType($company, $products, $companyType);

        // Seed discount applications
        $this->seedDiscountApplications($company, $branches);

        // Seed comprehensive sales with all items
        $this->seedComprehensiveSales($company, $branches, $products, $companyType);

        $this->command->info("✅ Completed seeding data for {$company->name}");
    }

    private function getCompanyType(string $companyName): string
    {
        $name = strtolower($companyName);
        
        if (str_contains($name, 'tech') || str_contains($name, 'electronic')) {
            return 'technology';
        } elseif (str_contains($name, 'retail') || str_contains($name, 'max')) {
            return 'retail';
        } elseif (str_contains($name, 'fashion') || str_contains($name, 'clothing')) {
            return 'fashion';
        } elseif (str_contains($name, 'food') || str_contains($name, 'mart')) {
            return 'food';
        } elseif (str_contains($name, 'sport')) {
            return 'sports';
        } elseif (str_contains($name, 'book')) {
            return 'books';
        } elseif (str_contains($name, 'home') || str_contains($name, 'decor')) {
            return 'home';
        } elseif (str_contains($name, 'auto') || str_contains($name, 'part')) {
            return 'automotive';
        } elseif (str_contains($name, 'pharma') || str_contains($name, 'health')) {
            return 'pharmacy';
        } else {
            return 'general';
        }
    }

    private function seedSuppliersByType(Company $company, string $companyType): array
    {
        $suppliers = $this->getSuppliersByType($companyType);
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

        $this->command->info("  📦 Created " . count($createdSuppliers) . " suppliers for {$companyType} business");
        return $createdSuppliers;
    }

    private function getSuppliersByType(string $companyType): array
    {
        $suppliers = [
            'technology' => [
                [
                    'name' => 'Tech Distributors Kenya',
                    'contact_person' => 'James Mwangi',
                    'email' => 'orders@techdist.co.ke',
                    'phone' => '+254 700 111111',
                    'address' => 'Industrial Area, Nairobi',
                    'payment_terms' => 'Net 30',
                    'is_active' => true,
                ],
                [
                    'name' => 'Electronics Wholesale Ltd',
                    'contact_person' => 'Mary Wanjiku',
                    'email' => 'sales@electronicswholesale.co.ke',
                    'phone' => '+254 700 222222',
                    'address' => 'Eastleigh, Nairobi',
                    'payment_terms' => 'Net 15',
                    'is_active' => true,
                ],
            ],
            'retail' => [
                [
                    'name' => 'Retail Supply Chain',
                    'contact_person' => 'Ahmed Hassan',
                    'email' => 'orders@retailsupply.co.ke',
                    'phone' => '+254 700 333333',
                    'address' => 'Mombasa Port',
                    'payment_terms' => 'Net 20',
                    'is_active' => true,
                ],
                [
                    'name' => 'General Merchandise Ltd',
                    'contact_person' => 'Fatma Ali',
                    'email' => 'sales@generalmerch.co.ke',
                    'phone' => '+254 700 444444',
                    'address' => 'Mombasa CBD',
                    'payment_terms' => 'Net 30',
                    'is_active' => true,
                ],
            ],
            'fashion' => [
                [
                    'name' => 'Fashion Forward Suppliers',
                    'contact_person' => 'Grace Akinyi',
                    'email' => 'orders@fashionsuppliers.co.ke',
                    'phone' => '+254 700 555555',
                    'address' => 'Kisumu Industrial Area',
                    'payment_terms' => 'Net 15',
                    'is_active' => true,
                ],
                [
                    'name' => 'Textile Importers Ltd',
                    'contact_person' => 'Peter Ochieng',
                    'email' => 'sales@textileimporters.co.ke',
                    'phone' => '+254 700 666666',
                    'address' => 'Kisumu CBD',
                    'payment_terms' => 'Net 30',
                    'is_active' => true,
                ],
            ],
            'food' => [
                [
                    'name' => 'Fresh Produce Suppliers',
                    'contact_person' => 'Jane Muthoni',
                    'email' => 'orders@freshproduce.co.ke',
                    'phone' => '+254 700 777777',
                    'address' => 'Eldoret Market',
                    'payment_terms' => 'Net 7',
                    'is_active' => true,
                ],
                [
                    'name' => 'Food Distribution Ltd',
                    'contact_person' => 'Brian Kiprop',
                    'email' => 'sales@fooddist.co.ke',
                    'phone' => '+254 700 888888',
                    'address' => 'Eldoret CBD',
                    'payment_terms' => 'Net 15',
                    'is_active' => true,
                ],
            ],
            'sports' => [
                [
                    'name' => 'Sports Equipment Suppliers',
                    'contact_person' => 'Kevin Mwangi',
                    'email' => 'orders@sportsequipment.co.ke',
                    'phone' => '+254 700 999999',
                    'address' => 'Thika Industrial Area',
                    'payment_terms' => 'Net 30',
                    'is_active' => true,
                ],
            ],
            'books' => [
                [
                    'name' => 'Educational Publishers',
                    'contact_person' => 'Ruth Wanjiku',
                    'email' => 'orders@edupublishers.co.ke',
                    'phone' => '+254 700 101010',
                    'address' => 'Meru CBD',
                    'payment_terms' => 'Net 45',
                    'is_active' => true,
                ],
            ],
            'home' => [
                [
                    'name' => 'Home Decor Suppliers',
                    'contact_person' => 'Samuel Kipchoge',
                    'email' => 'orders@homedecorsuppliers.co.ke',
                    'phone' => '+254 700 121212',
                    'address' => 'Kakamega CBD',
                    'payment_terms' => 'Net 30',
                    'is_active' => true,
                ],
            ],
            'automotive' => [
                [
                    'name' => 'Auto Parts Distributors',
                    'contact_person' => 'Wilson Kimani',
                    'email' => 'orders@autopartsdist.co.ke',
                    'phone' => '+254 700 131313',
                    'address' => 'Machakos Industrial Area',
                    'payment_terms' => 'Net 30',
                    'is_active' => true,
                ],
            ],
            'pharmacy' => [
                [
                    'name' => 'Pharmaceutical Suppliers',
                    'contact_person' => 'Dr. Anne Muthoni',
                    'email' => 'orders@pharmasuppliers.co.ke',
                    'phone' => '+254 700 141414',
                    'address' => 'Nyeri CBD',
                    'payment_terms' => 'Net 15',
                    'is_active' => true,
                ],
            ],
        ];

        return $suppliers[$companyType] ?? $suppliers['general'] ?? [];
    }

    private function seedProductsByType(Company $company, array $taxCategories, string $companyType): array
    {
        $products = $this->getProductsByType($companyType, $taxCategories);
        $createdProducts = [];
        
        foreach ($products as $productData) {
            // Make SKU unique by prefixing with company identifier
            $companyPrefix = strtoupper(substr($company->name, 0, 3)); // e.g., TEC for TechCorp Solutions
            $uniqueSku = $companyPrefix . '-' . $productData['sku'];
            
            $product = Product::firstOrCreate(
                [
                    'company_id' => $company->id,
                    'sku' => $uniqueSku,
                ],
                array_merge($productData, [
                    'company_id' => $company->id,
                    'sku' => $uniqueSku,
                    'is_active' => true,
                ])
            );
            $createdProducts[] = $product;
        }

        $this->command->info("  🛍️ Created " . count($createdProducts) . " products for {$companyType} business");
        return $createdProducts;
    }

    private function getProductsByType(string $companyType, array $taxCategories): array
    {
        $standardTax = $taxCategories[0] ?? null;
        $zeroTax = $taxCategories[1] ?? null;
        
        $products = [
            'technology' => [
                [
                    'sku' => 'LAPTOP-DELL-15',
                    'barcode' => '1234567890101',
                    'name' => 'Dell Inspiron 15 Laptop',
                    'description' => '15.6" Dell Inspiron laptop with Intel i5 processor',
                    'unit' => 'piece',
                    'tax_category_id' => $standardTax?->id,
                ],
                [
                    'sku' => 'MOUSE-WIRELESS',
                    'barcode' => '1234567890102',
                    'name' => 'Wireless Optical Mouse',
                    'description' => 'Ergonomic wireless mouse with USB receiver',
                    'unit' => 'piece',
                    'tax_category_id' => $standardTax?->id,
                ],
                [
                    'sku' => 'KEYBOARD-MECHANICAL',
                    'barcode' => '1234567890103',
                    'name' => 'Mechanical Gaming Keyboard',
                    'description' => 'RGB backlit mechanical keyboard',
                    'unit' => 'piece',
                    'tax_category_id' => $standardTax?->id,
                ],
                [
                    'sku' => 'MONITOR-24INCH',
                    'barcode' => '1234567890104',
                    'name' => '24" LED Monitor',
                    'description' => 'Full HD 24-inch LED monitor',
                    'unit' => 'piece',
                    'tax_category_id' => $standardTax?->id,
                ],
                [
                    'sku' => 'USB-CABLE',
                    'barcode' => '1234567890105',
                    'name' => 'USB-C to USB-A Cable',
                    'description' => 'High-speed data transfer cable',
                    'unit' => 'piece',
                    'tax_category_id' => $standardTax?->id,
                ],
            ],
            'retail' => [
                [
                    'sku' => 'COKE-500ML',
                    'barcode' => '1234567890201',
                    'name' => 'Coca Cola 500ml',
                    'description' => 'Refreshing Coca Cola soft drink',
                    'unit' => 'bottle',
                    'tax_category_id' => $standardTax?->id,
                ],
                [
                    'sku' => 'BREAD-WHITE',
                    'barcode' => '1234567890202',
                    'name' => 'White Bread Loaf',
                    'description' => 'Fresh white bread loaf',
                    'unit' => 'loaf',
                    'tax_category_id' => $zeroTax?->id,
                ],
                [
                    'sku' => 'MILK-FRESH-1L',
                    'barcode' => '1234567890203',
                    'name' => 'Fresh Milk 1L',
                    'description' => 'Fresh whole milk',
                    'unit' => 'liter',
                    'tax_category_id' => $zeroTax?->id,
                ],
                [
                    'sku' => 'RICE-BASMATI-5KG',
                    'barcode' => '1234567890204',
                    'name' => 'Basmati Rice 5kg',
                    'description' => 'Premium basmati rice',
                    'unit' => 'bag',
                    'tax_category_id' => $zeroTax?->id,
                ],
                [
                    'sku' => 'SOAP-DETERGENT',
                    'barcode' => '1234567890205',
                    'name' => 'Laundry Detergent 2kg',
                    'description' => 'Concentrated laundry detergent',
                    'unit' => 'box',
                    'tax_category_id' => $standardTax?->id,
                ],
            ],
            'fashion' => [
                [
                    'sku' => 'TSHIRT-COTTON-M',
                    'barcode' => '1234567890301',
                    'name' => 'Cotton T-Shirt (Medium)',
                    'description' => 'Comfortable cotton t-shirt',
                    'unit' => 'piece',
                    'tax_category_id' => $standardTax?->id,
                ],
                [
                    'sku' => 'JEANS-DENIM-32',
                    'barcode' => '1234567890302',
                    'name' => 'Denim Jeans (Size 32)',
                    'description' => 'Classic blue denim jeans',
                    'unit' => 'piece',
                    'tax_category_id' => $standardTax?->id,
                ],
                [
                    'sku' => 'DRESS-CASUAL-S',
                    'barcode' => '1234567890303',
                    'name' => 'Casual Dress (Small)',
                    'description' => 'Elegant casual dress',
                    'unit' => 'piece',
                    'tax_category_id' => $standardTax?->id,
                ],
                [
                    'sku' => 'SHOES-SNEAKERS-8',
                    'barcode' => '1234567890304',
                    'name' => 'Running Sneakers (Size 8)',
                    'description' => 'Comfortable running shoes',
                    'unit' => 'pair',
                    'tax_category_id' => $standardTax?->id,
                ],
                [
                    'sku' => 'JACKET-DENIM-L',
                    'barcode' => '1234567890305',
                    'name' => 'Denim Jacket (Large)',
                    'description' => 'Classic denim jacket',
                    'unit' => 'piece',
                    'tax_category_id' => $standardTax?->id,
                ],
            ],
            'food' => [
                [
                    'sku' => 'BANANAS-FRESH',
                    'barcode' => '1234567890401',
                    'name' => 'Fresh Bananas (1kg)',
                    'description' => 'Fresh ripe bananas',
                    'unit' => 'kg',
                    'tax_category_id' => $zeroTax?->id,
                ],
                [
                    'sku' => 'TOMATOES-FRESH',
                    'barcode' => '1234567890402',
                    'name' => 'Fresh Tomatoes (1kg)',
                    'description' => 'Fresh red tomatoes',
                    'unit' => 'kg',
                    'tax_category_id' => $zeroTax?->id,
                ],
                [
                    'sku' => 'ONIONS-FRESH',
                    'barcode' => '1234567890403',
                    'name' => 'Fresh Onions (1kg)',
                    'description' => 'Fresh white onions',
                    'unit' => 'kg',
                    'tax_category_id' => $zeroTax?->id,
                ],
                [
                    'sku' => 'CARROTS-FRESH',
                    'barcode' => '1234567890404',
                    'name' => 'Fresh Carrots (1kg)',
                    'description' => 'Fresh orange carrots',
                    'unit' => 'kg',
                    'tax_category_id' => $zeroTax?->id,
                ],
                [
                    'sku' => 'CABBAGE-FRESH',
                    'barcode' => '1234567890405',
                    'name' => 'Fresh Cabbage (1pc)',
                    'description' => 'Fresh green cabbage',
                    'unit' => 'piece',
                    'tax_category_id' => $zeroTax?->id,
                ],
            ],
            'sports' => [
                [
                    'sku' => 'FOOTBALL-SIZE5',
                    'barcode' => '1234567890501',
                    'name' => 'Football Size 5',
                    'description' => 'Official size 5 football',
                    'unit' => 'piece',
                    'tax_category_id' => $standardTax?->id,
                ],
                [
                    'sku' => 'BASKETBALL-SIZE7',
                    'barcode' => '1234567890502',
                    'name' => 'Basketball Size 7',
                    'description' => 'Official size 7 basketball',
                    'unit' => 'piece',
                    'tax_category_id' => $standardTax?->id,
                ],
                [
                    'sku' => 'RUNNING-SHOES-9',
                    'barcode' => '1234567890503',
                    'name' => 'Running Shoes (Size 9)',
                    'description' => 'Professional running shoes',
                    'unit' => 'pair',
                    'tax_category_id' => $standardTax?->id,
                ],
                [
                    'sku' => 'GYM-SHORTS-M',
                    'barcode' => '1234567890504',
                    'name' => 'Gym Shorts (Medium)',
                    'description' => 'Comfortable gym shorts',
                    'unit' => 'piece',
                    'tax_category_id' => $standardTax?->id,
                ],
                [
                    'sku' => 'TENNIS-RACKET',
                    'barcode' => '1234567890505',
                    'name' => 'Tennis Racket',
                    'description' => 'Professional tennis racket',
                    'unit' => 'piece',
                    'tax_category_id' => $standardTax?->id,
                ],
            ],
            'books' => [
                [
                    'sku' => 'NOVEL-FICTION-001',
                    'barcode' => '1234567890601',
                    'name' => 'Best Selling Novel',
                    'description' => 'Popular fiction novel',
                    'unit' => 'piece',
                    'tax_category_id' => $zeroTax?->id,
                ],
                [
                    'sku' => 'TEXTBOOK-MATH-GR8',
                    'barcode' => '1234567890602',
                    'name' => 'Mathematics Grade 8',
                    'description' => 'Grade 8 mathematics textbook',
                    'unit' => 'piece',
                    'tax_category_id' => $zeroTax?->id,
                ],
                [
                    'sku' => 'NOTEBOOK-A4-200P',
                    'barcode' => '1234567890603',
                    'name' => 'A4 Notebook 200 Pages',
                    'description' => 'Spiral bound A4 notebook',
                    'unit' => 'piece',
                    'tax_category_id' => $standardTax?->id,
                ],
                [
                    'sku' => 'PEN-BLUE-BOX50',
                    'barcode' => '1234567890604',
                    'name' => 'Blue Ink Pens (Box of 50)',
                    'description' => 'Standard blue ballpoint pens',
                    'unit' => 'box',
                    'tax_category_id' => $standardTax?->id,
                ],
                [
                    'sku' => 'DICTIONARY-ENGLISH',
                    'barcode' => '1234567890605',
                    'name' => 'English Dictionary',
                    'description' => 'Comprehensive English dictionary',
                    'unit' => 'piece',
                    'tax_category_id' => $zeroTax?->id,
                ],
            ],
            'home' => [
                [
                    'sku' => 'CURTAINS-COTTON',
                    'barcode' => '1234567890701',
                    'name' => 'Cotton Curtains (Set of 2)',
                    'description' => 'Elegant cotton curtains',
                    'unit' => 'set',
                    'tax_category_id' => $standardTax?->id,
                ],
                [
                    'sku' => 'CUSHION-COVER-50CM',
                    'barcode' => '1234567890702',
                    'name' => 'Cushion Cover 50cm',
                    'description' => 'Decorative cushion cover',
                    'unit' => 'piece',
                    'tax_category_id' => $standardTax?->id,
                ],
                [
                    'sku' => 'VASE-CERAMIC-LARGE',
                    'barcode' => '1234567890703',
                    'name' => 'Large Ceramic Vase',
                    'description' => 'Decorative ceramic vase',
                    'unit' => 'piece',
                    'tax_category_id' => $standardTax?->id,
                ],
                [
                    'sku' => 'CANDLE-SCENTED',
                    'barcode' => '1234567890704',
                    'name' => 'Scented Candle',
                    'description' => 'Aromatherapy scented candle',
                    'unit' => 'piece',
                    'tax_category_id' => $standardTax?->id,
                ],
                [
                    'sku' => 'PICTURE-FRAME-A4',
                    'barcode' => '1234567890705',
                    'name' => 'A4 Picture Frame',
                    'description' => 'Wooden A4 picture frame',
                    'unit' => 'piece',
                    'tax_category_id' => $standardTax?->id,
                ],
            ],
            'automotive' => [
                [
                    'sku' => 'OIL-FILTER-001',
                    'barcode' => '1234567890801',
                    'name' => 'Engine Oil Filter',
                    'description' => 'High-quality engine oil filter',
                    'unit' => 'piece',
                    'tax_category_id' => $standardTax?->id,
                ],
                [
                    'sku' => 'BRAKE-PADS-FRONT',
                    'barcode' => '1234567890802',
                    'name' => 'Front Brake Pads',
                    'description' => 'Ceramic front brake pads',
                    'unit' => 'set',
                    'tax_category_id' => $standardTax?->id,
                ],
                [
                    'sku' => 'SPARK-PLUG-SET4',
                    'barcode' => '1234567890803',
                    'name' => 'Spark Plugs (Set of 4)',
                    'description' => 'Iridium spark plugs',
                    'unit' => 'set',
                    'tax_category_id' => $standardTax?->id,
                ],
                [
                    'sku' => 'AIR-FILTER-ENGINE',
                    'barcode' => '1234567890804',
                    'name' => 'Engine Air Filter',
                    'description' => 'High-flow air filter',
                    'unit' => 'piece',
                    'tax_category_id' => $standardTax?->id,
                ],
                [
                    'sku' => 'WIPER-BLADE-24INCH',
                    'barcode' => '1234567890805',
                    'name' => 'Wiper Blade 24 inch',
                    'description' => 'Rubber wiper blade',
                    'unit' => 'piece',
                    'tax_category_id' => $standardTax?->id,
                ],
            ],
            'pharmacy' => [
                [
                    'sku' => 'PARACETAMOL-500MG',
                    'barcode' => '1234567890901',
                    'name' => 'Paracetamol 500mg (100 tablets)',
                    'description' => 'Pain relief tablets',
                    'unit' => 'pack',
                    'tax_category_id' => $zeroTax?->id,
                ],
                [
                    'sku' => 'VITAMIN-C-1000MG',
                    'barcode' => '1234567890902',
                    'name' => 'Vitamin C 1000mg (60 tablets)',
                    'description' => 'Immune system support',
                    'unit' => 'bottle',
                    'tax_category_id' => $zeroTax?->id,
                ],
                [
                    'sku' => 'BANDAGE-ELASTIC',
                    'barcode' => '1234567890903',
                    'name' => 'Elastic Bandage 5cm',
                    'description' => 'Medical elastic bandage',
                    'unit' => 'roll',
                    'tax_category_id' => $zeroTax?->id,
                ],
                [
                    'sku' => 'THERMOMETER-DIGITAL',
                    'barcode' => '1234567890904',
                    'name' => 'Digital Thermometer',
                    'description' => 'Fast-reading digital thermometer',
                    'unit' => 'piece',
                    'tax_category_id' => $standardTax?->id,
                ],
                [
                    'sku' => 'FIRST-AID-KIT',
                    'barcode' => '1234567890905',
                    'name' => 'First Aid Kit',
                    'description' => 'Complete first aid kit',
                    'unit' => 'kit',
                    'tax_category_id' => $standardTax?->id,
                ],
            ],
        ];

        return $products[$companyType] ?? $products['retail'] ?? [];
    }

    private function seedSupplyCategoriesByType(Company $company, string $companyType): array
    {
        $categories = $this->getSupplyCategoriesByType($companyType);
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

        $this->command->info("  📁 Created " . count($createdCategories) . " supply categories for {$companyType} business");
        return $createdCategories;
    }

    private function getSupplyCategoriesByType(string $companyType): array
    {
        $categories = [
            'technology' => [
                ['name' => 'IT Equipment', 'description' => 'Computers, servers, and IT hardware'],
                ['name' => 'Office Supplies', 'description' => 'General office supplies and stationery'],
                ['name' => 'Networking Equipment', 'description' => 'Routers, switches, and networking gear'],
            ],
            'retail' => [
                ['name' => 'General Merchandise', 'description' => 'General retail supplies'],
                ['name' => 'Packaging Materials', 'description' => 'Boxes, bags, and packaging supplies'],
                ['name' => 'Cleaning Supplies', 'description' => 'Store cleaning and maintenance supplies'],
            ],
            'fashion' => [
                ['name' => 'Display Equipment', 'description' => 'Mannequins, hangers, and display items'],
                ['name' => 'Packaging Materials', 'description' => 'Gift boxes and shopping bags'],
                ['name' => 'Store Supplies', 'description' => 'General store supplies'],
            ],
            'food' => [
                ['name' => 'Fresh Produce Supplies', 'description' => 'Containers and packaging for fresh produce'],
                ['name' => 'Refrigeration Equipment', 'description' => 'Coolers and refrigeration supplies'],
                ['name' => 'Food Safety Supplies', 'description' => 'Food safety and hygiene supplies'],
            ],
            'sports' => [
                ['name' => 'Sports Equipment', 'description' => 'Sports gear and equipment'],
                ['name' => 'Display Equipment', 'description' => 'Sports display and storage equipment'],
                ['name' => 'Maintenance Supplies', 'description' => 'Equipment maintenance supplies'],
            ],
            'books' => [
                ['name' => 'Educational Materials', 'description' => 'Educational supplies and materials'],
                ['name' => 'Office Supplies', 'description' => 'General office supplies'],
                ['name' => 'Display Equipment', 'description' => 'Bookshelves and display equipment'],
            ],
            'home' => [
                ['name' => 'Home Decor Supplies', 'description' => 'Home decoration supplies'],
                ['name' => 'Display Equipment', 'description' => 'Showroom display equipment'],
                ['name' => 'Packaging Materials', 'description' => 'Gift wrapping and packaging'],
            ],
            'automotive' => [
                ['name' => 'Auto Parts', 'description' => 'Automotive parts and accessories'],
                ['name' => 'Tools & Equipment', 'description' => 'Automotive tools and equipment'],
                ['name' => 'Safety Equipment', 'description' => 'Safety gear and equipment'],
            ],
            'pharmacy' => [
                ['name' => 'Medical Supplies', 'description' => 'Medical and pharmaceutical supplies'],
                ['name' => 'Safety Equipment', 'description' => 'Medical safety equipment'],
                ['name' => 'Storage Equipment', 'description' => 'Medical storage and refrigeration'],
            ],
        ];

        return $categories[$companyType] ?? $categories['retail'] ?? [];
    }

    private function seedSuppliesByType(Company $company, array $categories, string $companyType): array
    {
        $supplies = $this->getSuppliesByType($companyType, $categories);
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

        $this->command->info("  📦 Created " . count($createdSupplies) . " supplies for {$companyType} business");
        return $createdSupplies;
    }

    private function getSuppliesByType(string $companyType, array $categories): array
    {
        $supplies = [
            'technology' => [
                [
                    'name' => 'A4 White Paper (500 sheets)',
                    'description' => 'High quality A4 printing paper',
                    'unit' => 'ream',
                    'cost_price' => 450.00,
                    'quantity_on_hand' => 25,
                    'reorder_level' => 10,
                    'supply_category_id' => $categories[1]->id ?? null,
                ],
                [
                    'name' => 'USB Cables (Pack of 10)',
                    'description' => 'USB-A to USB-C cables',
                    'unit' => 'pack',
                    'cost_price' => 1200.00,
                    'quantity_on_hand' => 15,
                    'reorder_level' => 5,
                    'supply_category_id' => $categories[0]->id ?? null,
                ],
            ],
            'retail' => [
                [
                    'name' => 'Shopping Bags (Pack of 100)',
                    'description' => 'Plastic shopping bags',
                    'unit' => 'pack',
                    'cost_price' => 300.00,
                    'quantity_on_hand' => 20,
                    'reorder_level' => 10,
                    'supply_category_id' => $categories[1]->id ?? null,
                ],
                [
                    'name' => 'Price Tags (Pack of 500)',
                    'description' => 'Self-adhesive price tags',
                    'unit' => 'pack',
                    'cost_price' => 250.00,
                    'quantity_on_hand' => 30,
                    'reorder_level' => 15,
                    'supply_category_id' => $categories[0]->id ?? null,
                ],
            ],
            'fashion' => [
                [
                    'name' => 'Clothing Hangers (Pack of 50)',
                    'description' => 'Plastic clothing hangers',
                    'unit' => 'pack',
                    'cost_price' => 800.00,
                    'quantity_on_hand' => 20,
                    'reorder_level' => 10,
                    'supply_category_id' => $categories[0]->id ?? null,
                ],
                [
                    'name' => 'Gift Boxes (Pack of 20)',
                    'description' => 'Elegant gift boxes',
                    'unit' => 'pack',
                    'cost_price' => 600.00,
                    'quantity_on_hand' => 15,
                    'reorder_level' => 8,
                    'supply_category_id' => $categories[1]->id ?? null,
                ],
            ],
            'food' => [
                [
                    'name' => 'Produce Bags (Pack of 100)',
                    'description' => 'Biodegradable produce bags',
                    'unit' => 'pack',
                    'cost_price' => 400.00,
                    'quantity_on_hand' => 25,
                    'reorder_level' => 12,
                    'supply_category_id' => $categories[0]->id ?? null,
                ],
                [
                    'name' => 'Food Safety Gloves (Box of 100)',
                    'description' => 'Disposable food safety gloves',
                    'unit' => 'box',
                    'cost_price' => 500.00,
                    'quantity_on_hand' => 20,
                    'reorder_level' => 10,
                    'supply_category_id' => $categories[2]->id ?? null,
                ],
            ],
            'sports' => [
                [
                    'name' => 'Sports Equipment Cleaner',
                    'description' => 'Multi-purpose sports equipment cleaner',
                    'unit' => 'bottle',
                    'cost_price' => 350.00,
                    'quantity_on_hand' => 15,
                    'reorder_level' => 8,
                    'supply_category_id' => $categories[2]->id ?? null,
                ],
            ],
            'books' => [
                [
                    'name' => 'Book Labels (Pack of 100)',
                    'description' => 'Self-adhesive book labels',
                    'unit' => 'pack',
                    'cost_price' => 200.00,
                    'quantity_on_hand' => 30,
                    'reorder_level' => 15,
                    'supply_category_id' => $categories[1]->id ?? null,
                ],
            ],
            'home' => [
                [
                    'name' => 'Display Stands (Set of 5)',
                    'description' => 'Adjustable display stands',
                    'unit' => 'set',
                    'cost_price' => 1500.00,
                    'quantity_on_hand' => 10,
                    'reorder_level' => 5,
                    'supply_category_id' => $categories[1]->id ?? null,
                ],
            ],
            'automotive' => [
                [
                    'name' => 'Safety Gloves (Box of 50)',
                    'description' => 'Heavy-duty safety gloves',
                    'unit' => 'box',
                    'cost_price' => 800.00,
                    'quantity_on_hand' => 20,
                    'reorder_level' => 10,
                    'supply_category_id' => $categories[2]->id ?? null,
                ],
            ],
            'pharmacy' => [
                [
                    'name' => 'Prescription Bags (Pack of 100)',
                    'description' => 'Paper prescription bags',
                    'unit' => 'pack',
                    'cost_price' => 300.00,
                    'quantity_on_hand' => 25,
                    'reorder_level' => 12,
                    'supply_category_id' => $categories[0]->id ?? null,
                ],
            ],
        ];

        return $supplies[$companyType] ?? $supplies['retail'] ?? [];
    }

    private function seedSalesByType(Company $company, $branches, array $products, string $companyType): void
    {
        $users = User::where('company_id', $company->id)->get();
        if ($users->isEmpty()) return;

        $statuses = ['completed', 'pending'];
        
        // Create different number of sales based on company type
        $saleCounts = [
            'technology' => 15,
            'retail' => 25,
            'fashion' => 20,
            'food' => 30,
            'sports' => 12,
            'books' => 18,
            'home' => 15,
            'automotive' => 10,
            'pharmacy' => 22,
        ];
        
        $saleCount = $saleCounts[$companyType] ?? 15;
        
        for ($i = 0; $i < $saleCount; $i++) {
            $branch = $branches->random();
            $user = $users->random();
            $status = $statuses[array_rand($statuses)];
            
            // Generate realistic prices based on company type
            $baseAmount = $this->getBaseAmountByType($companyType);
            $subtotal = rand($baseAmount['min'], $baseAmount['max']) / 100;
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

            // Add 1-3 items to each sale (but not more than available)
            $maxItems = min(3, count($products));
            $itemCount = rand(1, $maxItems);
            $selectedProducts = collect($products)->random($itemCount);
            
            foreach ($selectedProducts as $product) {
                $quantity = rand(1, 3);
                $unitPrice = $this->getUnitPriceByType($companyType);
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
                    'original_price' => $unitPrice,
                    'discount_amount' => $itemDiscount,
                    'cost_price' => $itemCost,
                    'profit_amount' => $itemProfit,
                ]);
            }
        }

        $this->command->info("  💳 Created {$saleCount} sales transactions for {$companyType} business");
    }

    private function getBaseAmountByType(string $companyType): array
    {
        $amounts = [
            'technology' => ['min' => 5000, 'max' => 50000], // High-value tech items
            'retail' => ['min' => 200, 'max' => 5000],      // General retail
            'fashion' => ['min' => 1000, 'max' => 15000],    // Fashion items
            'food' => ['min' => 100, 'max' => 2000],        // Food items
            'sports' => ['min' => 2000, 'max' => 25000],    // Sports equipment
            'books' => ['min' => 300, 'max' => 3000],       // Books and stationery
            'home' => ['min' => 1500, 'max' => 20000],      // Home decor
            'automotive' => ['min' => 3000, 'max' => 40000], // Auto parts
            'pharmacy' => ['min' => 200, 'max' => 8000],    // Medical supplies
        ];

        return $amounts[$companyType] ?? $amounts['retail'];
    }

    private function getUnitPriceByType(string $companyType): float
    {
        $prices = [
            'technology' => rand(2000, 20000) / 100,
            'retail' => rand(50, 2000) / 100,
            'fashion' => rand(500, 5000) / 100,
            'food' => rand(30, 500) / 100,
            'sports' => rand(1000, 8000) / 100,
            'books' => rand(100, 1000) / 100,
            'home' => rand(800, 6000) / 100,
            'automotive' => rand(1500, 12000) / 100,
            'pharmacy' => rand(50, 2000) / 100,
        ];

        return $prices[$companyType] ?? rand(50, 2000) / 100;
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
            [
                'name' => 'Central Kenya Suppliers',
                'contact_person' => 'Mary Wanjiku',
                'email' => 'info@centralkenya.co.ke',
                'phone' => '+254 700 345678',
                'address' => 'Thika Road, Nairobi',
                'payment_terms' => 'Net 45',
                'is_active' => true,
            ],
            [
                'name' => 'Western Region Wholesale',
                'contact_person' => 'Peter Ochieng',
                'email' => 'orders@westernwholesale.co.ke',
                'phone' => '+254 700 456789',
                'address' => 'Kisumu Industrial Area',
                'payment_terms' => 'Net 30',
                'is_active' => true,
            ],
            [
                'name' => 'Rift Valley Distributors',
                'contact_person' => 'Sarah Chebet',
                'email' => 'sales@riftvalley.co.ke',
                'phone' => '+254 700 567890',
                'address' => 'Nakuru CBD',
                'payment_terms' => 'Net 20',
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
            ['name' => 'Packaging Materials', 'description' => 'Boxes, bags, and packaging supplies'],
            ['name' => 'Security Equipment', 'description' => 'CCTV, alarms, and security systems'],
            ['name' => 'IT Equipment', 'description' => 'Computers, printers, and IT accessories'],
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
            // Office Supplies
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
                'name' => 'Stapler with Staples',
                'description' => 'Heavy duty stapler with 1000 staples',
                'unit' => 'piece',
                'cost_price' => 1200.00,
                'quantity_on_hand' => 8,
                'reorder_level' => 3,
                'supply_category_id' => $categories[0]->id,
            ],
            // Cleaning Supplies
            [
                'name' => 'Multi-Purpose Cleaner 5L',
                'description' => 'All-purpose cleaning solution',
                'unit' => 'bottle',
                'cost_price' => 350.00,
                'quantity_on_hand' => 20,
                'reorder_level' => 8,
                'supply_category_id' => $categories[1]->id,
            ],
            [
                'name' => 'Paper Towels (Pack of 12)',
                'description' => 'Absorbent paper towels for cleaning',
                'unit' => 'pack',
                'cost_price' => 600.00,
                'quantity_on_hand' => 12,
                'reorder_level' => 5,
                'supply_category_id' => $categories[1]->id,
            ],
            // Packaging Materials
            [
                'name' => 'Cardboard Boxes (Small)',
                'description' => 'Small cardboard boxes for packaging',
                'unit' => 'piece',
                'cost_price' => 25.00,
                'quantity_on_hand' => 100,
                'reorder_level' => 30,
                'supply_category_id' => $categories[2]->id,
            ],
            [
                'name' => 'Bubble Wrap (10m roll)',
                'description' => 'Protective bubble wrap for fragile items',
                'unit' => 'roll',
                'cost_price' => 400.00,
                'quantity_on_hand' => 15,
                'reorder_level' => 5,
                'supply_category_id' => $categories[2]->id,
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
            [
                'code' => 'EXEMPT',
                'rate_percent' => 0.0,
                'description' => 'Exempt from VAT',
            ],
            [
                'code' => 'REDUCED',
                'rate_percent' => 8.0,
                'description' => 'Reduced VAT rate (8%)',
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
            // Food & Beverages
            [
                'sku' => 'COKE-500ML',
                'barcode' => '1234567890123',
                'barcode_type' => 'ean13',
                'name' => 'Coca Cola 500ml',
                'description' => 'Refreshing Coca Cola soft drink',
                'unit' => 'bottle',
                'tax_category_id' => $taxCategories[0]->id, // Standard VAT
            ],
            [
                'sku' => 'PEPSI-500ML',
                'barcode' => '1234567890124',
                'barcode_type' => 'ean13',
                'name' => 'Pepsi Cola 500ml',
                'description' => 'Classic Pepsi soft drink',
                'unit' => 'bottle',
                'tax_category_id' => $taxCategories[0]->id,
            ],
            [
                'sku' => 'BREAD-WHITE',
                'barcode' => '1234567890125',
                'barcode_type' => 'code128',
                'name' => 'White Bread Loaf',
                'description' => 'Fresh white bread loaf',
                'unit' => 'loaf',
                'tax_category_id' => $taxCategories[1]->id, // Zero VAT
            ],
            [
                'sku' => 'MILK-FRESH-1L',
                'barcode' => '1234567890126',
                'barcode_type' => 'ean13',
                'name' => 'Fresh Milk 1L',
                'description' => 'Fresh whole milk',
                'unit' => 'liter',
                'tax_category_id' => $taxCategories[1]->id,
            ],
            [
                'sku' => 'RICE-BASMATI-5KG',
                'barcode' => '1234567890127',
                'barcode_type' => 'ean13',
                'name' => 'Basmati Rice 5kg',
                'description' => 'Premium basmati rice',
                'unit' => 'bag',
                'tax_category_id' => $taxCategories[1]->id,
            ],
            // Electronics
            [
                'sku' => 'PHONE-SAMSUNG-A54',
                'barcode' => '1234567890128',
                'barcode_type' => 'ean13',
                'name' => 'Samsung Galaxy A54',
                'description' => 'Latest Samsung smartphone',
                'unit' => 'piece',
                'tax_category_id' => $taxCategories[0]->id,
            ],
            [
                'sku' => 'EARPHONES-WIRELESS',
                'barcode' => '1234567890129',
                'barcode_type' => 'ean13',
                'name' => 'Wireless Bluetooth Earphones',
                'description' => 'High-quality wireless earphones',
                'unit' => 'pair',
                'tax_category_id' => $taxCategories[0]->id,
            ],
            [
                'sku' => 'CHARGER-USB-C',
                'barcode' => '1234567890130',
                'barcode_type' => 'code128',
                'name' => 'USB-C Fast Charger',
                'description' => 'Fast charging USB-C cable',
                'unit' => 'piece',
                'tax_category_id' => $taxCategories[0]->id,
            ],
            // Clothing
            [
                'sku' => 'TSHIRT-COTTON-M',
                'barcode' => '1234567890131',
                'barcode_type' => 'code128',
                'name' => 'Cotton T-Shirt (Medium)',
                'description' => 'Comfortable cotton t-shirt',
                'unit' => 'piece',
                'tax_category_id' => $taxCategories[0]->id,
            ],
            [
                'sku' => 'JEANS-DENIM-32',
                'barcode' => '1234567890132',
                'barcode_type' => 'code128',
                'name' => 'Denim Jeans (Size 32)',
                'description' => 'Classic blue denim jeans',
                'unit' => 'piece',
                'tax_category_id' => $taxCategories[0]->id,
            ],
            // Books & Stationery
            [
                'sku' => 'BOOK-NOVEL-001',
                'barcode' => '1234567890133',
                'barcode_type' => 'ean13',
                'name' => 'Best Selling Novel',
                'description' => 'Popular fiction novel',
                'unit' => 'piece',
                'tax_category_id' => $taxCategories[2]->id, // Exempt
            ],
            [
                'sku' => 'NOTEBOOK-A4-200P',
                'barcode' => '1234567890134',
                'barcode_type' => 'code128',
                'name' => 'A4 Notebook 200 Pages',
                'description' => 'Spiral bound A4 notebook',
                'unit' => 'piece',
                'tax_category_id' => $taxCategories[0]->id,
            ],
            // Health & Beauty
            [
                'sku' => 'SHAMPOO-ANTI-DANDRUFF',
                'barcode' => '1234567890135',
                'barcode_type' => 'ean13',
                'name' => 'Anti-Dandruff Shampoo 400ml',
                'description' => 'Medicated anti-dandruff shampoo',
                'unit' => 'bottle',
                'tax_category_id' => $taxCategories[0]->id,
            ],
            [
                'sku' => 'TOOTHPASTE-FLUORIDE',
                'barcode' => '1234567890136',
                'barcode_type' => 'ean13',
                'name' => 'Fluoride Toothpaste 150g',
                'description' => 'Fluoride enriched toothpaste',
                'unit' => 'tube',
                'tax_category_id' => $taxCategories[0]->id,
            ],
            // Home & Garden
            [
                'sku' => 'DETERGENT-LIQUID-2L',
                'barcode' => '1234567890137',
                'barcode_type' => 'ean13',
                'name' => 'Liquid Detergent 2L',
                'description' => 'Concentrated liquid laundry detergent',
                'unit' => 'bottle',
                'tax_category_id' => $taxCategories[0]->id,
            ],
            [
                'sku' => 'SOAP-BAR-100G',
                'barcode' => '1234567890138',
                'barcode_type' => 'code128',
                'name' => 'Bar Soap 100g',
                'description' => 'Moisturizing bar soap',
                'unit' => 'bar',
                'tax_category_id' => $taxCategories[0]->id,
            ],
        ];

        $createdProducts = [];
        foreach ($products as $productData) {
            // Make SKU unique by prefixing with company identifier
            $companyPrefix = strtoupper(substr($company->name, 0, 3)); // e.g., TEC for TechCorp Solutions
            $uniqueSku = $companyPrefix . '-' . $productData['sku'];
            
            $product = Product::firstOrCreate(
                [
                    'company_id' => $company->id,
                    'sku' => $uniqueSku,
                ],
                array_merge($productData, [
                    'company_id' => $company->id,
                    'sku' => $uniqueSku,
                    'is_active' => true,
                ])
            );
            $createdProducts[] = $product;
        }

        $this->command->info("  🛍️ Created " . count($createdProducts) . " products");
        return $createdProducts;
    }

    private function seedProductImages(array $products): void
    {
        $imageUrls = [
            'https://images.unsplash.com/photo-1581636625402-29b2a704ef13?w=400',
            'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=400',
            'https://images.unsplash.com/photo-1509440159596-0249088772ff?w=400',
            'https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?w=400',
            'https://images.unsplash.com/photo-1586201375761-83865001e31c?w=400',
            'https://images.unsplash.com/photo-1560472354-b33ff0c44a43?w=400',
            'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=400',
            'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=400',
        ];

        foreach ($products as $index => $product) {
            // Add 1-2 images per product
            $imageCount = rand(1, 2);
            for ($j = 0; $j < $imageCount; $j++) {
                $imageIndex = ($index + $j) % count($imageUrls);
                ProductImage::firstOrCreate(
                    [
                        'product_id' => $product->id,
                        'url' => $imageUrls[$imageIndex],
                    ],
                    [
                        'product_id' => $product->id,
                        'url' => $imageUrls[$imageIndex],
                        'is_main' => $j === 0,
                    ]
                );
            }
        }

        $this->command->info("  📸 Added comprehensive product images");
    }

    private function seedProductBranchPrices(array $products, $branches): void
    {
        foreach ($products as $product) {
            foreach ($branches as $branch) {
                // Generate realistic prices with some variation between branches
                $basePrice = rand(50, 2000); // Base price in cents
                $branchMultiplier = $branch->name === 'Main Branch' ? 1.0 : (rand(95, 105) / 100);
                $price = round($basePrice * $branchMultiplier);

                ProductBranchPrice::firstOrCreate(
                    [
                        'product_id' => $product->id,
                        'branch_id' => $branch->id,
                    ],
                    [
                        'product_id' => $product->id,
                        'branch_id' => $branch->id,
                        'selling_price' => $price / 100, // Convert to decimal
                        'cost_price' => ($price * 0.6) / 100, // 60% of selling price
                        'effective_from' => Carbon::now()->subDays(rand(1, 30)),
                        'price_type' => 'standard',
                    ]
                );
            }
        }

        $this->command->info("  💰 Created branch-specific pricing");
    }

    private function seedPriceTiers(Company $company): array
    {
        $tiers = [
            [
                'name' => 'Retail',
                'description' => 'Standard retail pricing',
            ],
            [
                'name' => 'Wholesale',
                'description' => 'Wholesale pricing for bulk orders',
            ],
            [
                'name' => 'VIP',
                'description' => 'VIP customer pricing',
            ],
        ];

        $createdTiers = [];
        foreach ($tiers as $tierData) {
            $tier = PriceTier::firstOrCreate(
                [
                    'company_id' => $company->id,
                    'name' => $tierData['name'],
                ],
                array_merge($tierData, ['company_id' => $company->id])
            );
            $createdTiers[] = $tier;
        }

        $this->command->info("  📊 Created " . count($createdTiers) . " price tiers");
        return $createdTiers;
    }

    private function seedProductPriceTiers(array $products, array $priceTiers): void
    {
        foreach ($products as $product) {
            foreach ($priceTiers as $tier) {
                ProductPriceTier::firstOrCreate(
                    [
                        'product_id' => $product->id,
                        'price_tier_id' => $tier->id,
                    ],
                    [
                        'product_id' => $product->id,
                        'price_tier_id' => $tier->id,
                        'selling_price' => rand(100, 2000) / 100, // Random price between 1 and 20
                        'min_quantity' => 1,
                        'effective_from' => Carbon::now()->subDays(rand(1, 30)),
                        'is_active' => true,
                    ]
                );
            }
        }

        $this->command->info("  💵 Created product price tiers");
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
                        'company_id' => $product->company_id,
                        'product_id' => $product->id,
                        'branch_id' => $branch->id,
                        'qty_on_hand' => $quantity,
                        'qty_reserved' => rand(0, min(5, $quantity)),
                        'average_cost' => rand(10, 500) / 100,
                    ]
                );
            }
        }

        $this->command->info("  📦 Created branch stock levels");
    }

    private function seedStockMovements(array $products, $branches): void
    {
        $movementTypes = ['addition', 'sale', 'adjustment'];
        
        foreach ($products as $product) {
            foreach ($branches as $branch) {
                // Create 5-8 stock movements per product per branch
                $movementCount = rand(5, 8);
                
                for ($i = 0; $i < $movementCount; $i++) {
                    $type = $movementTypes[array_rand($movementTypes)];
                    $quantity = rand(1, 50);
                    $cost = rand(10, 500) / 100;

                    StockMovement::create([
                        'product_id' => $product->id,
                        'branch_id' => $branch->id,
                        'type' => $type,
                        'quantity' => $type === 'subtraction' || $type === 'sale' ? -$quantity : $quantity,
                        'previous_qty' => rand(0, 100),
                        'new_qty' => rand(0, 100),
                        'user_id' => User::where('company_id', $product->company_id)->first()->id,
                        'created_at' => Carbon::now()->subDays(rand(1, 90)),
                    ]);
                }
            }
        }

        $this->command->info("  📈 Created comprehensive stock movement history");
    }

    private function seedPurchaseOrders(Company $company, array $suppliers, $branches): void
    {
        $statuses = ['pending', 'received', 'cancelled'];
        
        foreach ($suppliers as $supplier) {
            // Create 2-4 purchase orders per supplier
            $orderCount = rand(2, 4);
            
            for ($i = 0; $i < $orderCount; $i++) {
                $branch = $branches->random();
                $status = $statuses[array_rand($statuses)];
                
                $purchaseOrder = PurchaseOrder::create([
                    'company_id' => $company->id,
                    'supplier_id' => $supplier->id,
                    'branch_id' => $branch->id,
                    'order_number' => 'PO-' . strtoupper(substr(md5(uniqid()), 0, 8)),
                    'order_date' => Carbon::now()->subDays(rand(1, 60)),
                    'expected_delivery_date' => Carbon::now()->addDays(rand(1, 30)),
                    'status' => $status,
                    'subtotal' => rand(5000, 50000) / 100,
                    'tax_amount' => rand(500, 5000) / 100,
                    'total_amount' => rand(5500, 55000) / 100,
                    'notes' => 'Purchase order for ' . $supplier->name,
                ]);

                // Add 2-5 items to each purchase order
                $itemCount = rand(2, 5);
                $selectedProducts = $products->random(min($itemCount, $products->count()));
                foreach ($selectedProducts as $product) {
                    $quantity = rand(10, 100);
                    $unitPrice = rand(50, 1000) / 100;
                    $totalPrice = $unitPrice * $quantity;
                    
                    PurchaseOrderItem::create([
                        'purchase_order_id' => $purchaseOrder->id,
                        'product_id' => $product->id,
                        'quantity' => $quantity,
                        'unit_cost' => $unitPrice,
                        'total_cost' => $totalPrice,
                        'received_quantity' => rand(0, $quantity),
                        'notes' => 'Auto-generated purchase order item',
                    ]);
                }
            }
        }

        $this->command->info("  📋 Created purchase orders");
    }

    private function seedDiscountRules(Company $company): void
    {
        $rules = [
            [
                'name' => 'Bulk Discount',
                'description' => '10% discount for orders over 1000 KES',
                'type' => 'percentage',
                'value' => 10.0,
                'min_amount' => 1000.0,
                'valid_from' => Carbon::now()->subDays(30),
                'valid_to' => Carbon::now()->addDays(30),
                'is_active' => true,
            ],
            [
                'name' => 'Student Discount',
                'description' => '5% discount for students',
                'type' => 'percentage',
                'value' => 5.0,
                'min_amount' => 0.0,
                'valid_from' => Carbon::now()->subDays(30),
                'valid_to' => Carbon::now()->addDays(30),
                'is_active' => true,
            ],
            [
                'name' => 'Senior Citizen Discount',
                'description' => '15% discount for senior citizens',
                'type' => 'percentage',
                'value' => 15.0,
                'min_amount' => 0.0,
                'valid_from' => Carbon::now()->subDays(30),
                'valid_to' => Carbon::now()->addDays(30),
                'is_active' => true,
            ],
        ];

        foreach ($rules as $ruleData) {
            DiscountRule::firstOrCreate(
                [
                    'company_id' => $company->id,
                    'name' => $ruleData['name'],
                ],
                array_merge($ruleData, [
                    'company_id' => $company->id,
                    'valid_from' => Carbon::now()->subDays(30),
                    'valid_to' => Carbon::now()->addDays(30),
                ])
            );
        }

        $this->command->info("  🎯 Created discount rules");
    }

    private function seedPromotions(Company $company): void
    {
        $promotions = [
            [
                'name' => 'Black Friday Sale',
                'description' => '50% off on all electronics',
                'valid_from' => Carbon::now()->subDays(30),
                'valid_to' => Carbon::now()->addDays(30),
                'is_active' => true,
            ],
            [
                'name' => 'Buy 2 Get 1 Free',
                'description' => 'Buy 2 items get 1 free on clothing',
                'valid_from' => Carbon::now()->subDays(15),
                'valid_to' => Carbon::now()->addDays(15),
                'is_active' => true,
            ],
            [
                'name' => 'Weekend Special',
                'description' => '20% off on weekends',
                'valid_from' => Carbon::now()->subDays(7),
                'valid_to' => Carbon::now()->addDays(7),
                'is_active' => true,
            ],
        ];

        foreach ($promotions as $promotionData) {
            Promotion::firstOrCreate(
                [
                    'company_id' => $company->id,
                    'name' => $promotionData['name'],
                ],
                array_merge($promotionData, ['company_id' => $company->id])
            );
        }

        $this->command->info("  🎉 Created promotions");
    }

    private function seedProductBundles(Company $company, array $products): void
    {
        if (count($products) < 3) return;

        $bundles = [
            [
                'name' => 'Electronics Starter Pack',
                'description' => 'Phone + Earphones + Charger bundle',
                'bundle_price' => 150.0,
                'valid_from' => Carbon::now()->subDays(30),
                'valid_to' => Carbon::now()->addDays(30),
                'is_active' => true,
            ],
            [
                'name' => 'Home Essentials',
                'description' => 'Detergent + Soap + Shampoo bundle',
                'bundle_price' => 100.0,
                'valid_from' => Carbon::now()->subDays(30),
                'valid_to' => Carbon::now()->addDays(30),
                'is_active' => true,
            ],
        ];

        foreach ($bundles as $bundleData) {
            $bundle = ProductBundle::firstOrCreate(
                [
                    'company_id' => $company->id,
                    'name' => $bundleData['name'],
                ],
                array_merge($bundleData, ['company_id' => $company->id])
            );

            // Add 3 random products to each bundle
            $selectedProducts = array_slice($products, 0, 3);
            foreach ($selectedProducts as $index => $product) {
                BundleItem::create([
                    'bundle_id' => $bundle->id,
                    'product_id' => $product->id,
                    'quantity' => (float)($index + 1),
                ]);
            }
        }

        $this->command->info("  📦 Created product bundles");
    }

    private function seedSales(Company $company, $branches, array $products): void
    {
        $users = User::where('company_id', $company->id)->get();
        if ($users->isEmpty()) return;

        $statuses = ['completed', 'pending', 'cancelled'];
        
        // Create 20-50 sales per company
        $saleCount = rand(20, 50);
        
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
                'created_at' => Carbon::now()->subDays(rand(1, 90)),
            ]);

            // Add 1-5 items to each sale (but not more than available)
            $maxItems = min(5, count($products));
            $itemCount = rand(1, $maxItems);
            $selectedProducts = $products->random($itemCount);
            
            foreach ($selectedProducts as $product) {
                $quantity = rand(1, 5);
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
                    'original_price' => $unitPrice,
                    'discount_amount' => $itemDiscount,
                    'cost_price' => $itemCost,
                    'profit_amount' => $itemProfit,
                ]);
            }
        }

        $this->command->info("  💳 Created sales transactions");
    }

    private function seedDiscountRulesByType(Company $company, string $companyType): void
    {
        $rules = $this->getDiscountRulesByType($companyType);
        
        foreach ($rules as $ruleData) {
            DiscountRule::firstOrCreate(
                [
                    'company_id' => $company->id,
                    'name' => $ruleData['name'],
                ],
                array_merge($ruleData, [
                    'company_id' => $company->id,
                    'valid_from' => Carbon::now()->subDays(30),
                    'valid_to' => Carbon::now()->addDays(30),
                ])
            );
        }

        $this->command->info("  🎯 Created discount rules for {$companyType} business");
    }

    private function getDiscountRulesByType(string $companyType): array
    {
        $rules = [
            'technology' => [
                [
                    'name' => 'Bulk Tech Discount',
                    'description' => '15% discount for orders over 20,000 KES',
                    'type' => 'percentage',
                    'value' => 15.0,
                    'min_amount' => 20000.0,
                    'is_active' => true,
                ],
                [
                    'name' => 'Student Tech Discount',
                    'description' => '10% discount for students',
                    'type' => 'percentage',
                    'value' => 10.0,
                    'min_amount' => 0.0,
                    'is_active' => true,
                ],
            ],
            'retail' => [
                [
                    'name' => 'Bulk Retail Discount',
                    'description' => '10% discount for orders over 1000 KES',
                    'type' => 'percentage',
                    'value' => 10.0,
                    'min_amount' => 1000.0,
                    'is_active' => true,
                ],
                [
                    'name' => 'Loyalty Discount',
                    'description' => '5% discount for loyal customers',
                    'type' => 'percentage',
                    'value' => 5.0,
                    'min_amount' => 0.0,
                    'is_active' => true,
                ],
            ],
            'fashion' => [
                [
                    'name' => 'Fashion Bundle Discount',
                    'description' => '20% discount when buying 3+ items',
                    'type' => 'percentage',
                    'value' => 20.0,
                    'min_amount' => 0.0,
                    'is_active' => true,
                ],
                [
                    'name' => 'Seasonal Fashion Sale',
                    'description' => '30% off seasonal items',
                    'type' => 'percentage',
                    'value' => 30.0,
                    'min_amount' => 0.0,
                    'is_active' => true,
                ],
            ],
            'food' => [
                [
                    'name' => 'Fresh Produce Discount',
                    'description' => '5% discount on fresh produce',
                    'type' => 'percentage',
                    'value' => 5.0,
                    'min_amount' => 0.0,
                    'is_active' => true,
                ],
                [
                    'name' => 'Early Bird Discount',
                    'description' => '10% discount before 10 AM',
                    'type' => 'percentage',
                    'value' => 10.0,
                    'min_amount' => 0.0,
                    'is_active' => true,
                ],
            ],
            'sports' => [
                [
                    'name' => 'Team Sports Discount',
                    'description' => '15% discount for team purchases',
                    'type' => 'percentage',
                    'value' => 15.0,
                    'min_amount' => 5000.0,
                    'is_active' => true,
                ],
            ],
            'books' => [
                [
                    'name' => 'Educational Discount',
                    'description' => '10% discount for educational materials',
                    'type' => 'percentage',
                    'value' => 10.0,
                    'min_amount' => 0.0,
                    'is_active' => true,
                ],
            ],
            'home' => [
                [
                    'name' => 'Home Decor Bundle',
                    'description' => '25% discount on home decor bundles',
                    'type' => 'percentage',
                    'value' => 25.0,
                    'min_amount' => 3000.0,
                    'is_active' => true,
                ],
            ],
            'automotive' => [
                [
                    'name' => 'Mechanic Discount',
                    'description' => '20% discount for certified mechanics',
                    'type' => 'percentage',
                    'value' => 20.0,
                    'min_amount' => 0.0,
                    'is_active' => true,
                ],
            ],
            'pharmacy' => [
                [
                    'name' => 'Senior Citizen Discount',
                    'description' => '15% discount for senior citizens',
                    'type' => 'percentage',
                    'value' => 15.0,
                    'min_amount' => 0.0,
                    'is_active' => true,
                ],
                [
                    'name' => 'Prescription Discount',
                    'description' => '10% discount on prescription medications',
                    'type' => 'percentage',
                    'value' => 10.0,
                    'min_amount' => 0.0,
                    'is_active' => true,
                ],
            ],
        ];

        return $rules[$companyType] ?? $rules['retail'] ?? [];
    }

    private function seedPromotionsByType(Company $company, string $companyType): void
    {
        $promotions = $this->getPromotionsByType($companyType);
        
        foreach ($promotions as $promotionData) {
            Promotion::firstOrCreate(
                [
                    'company_id' => $company->id,
                    'name' => $promotionData['name'],
                ],
                array_merge($promotionData, ['company_id' => $company->id])
            );
        }

        $this->command->info("  🎉 Created promotions for {$companyType} business");
    }

    private function getPromotionsByType(string $companyType): array
    {
        $promotions = [
            'technology' => [
                [
                    'name' => 'Tech Black Friday Sale',
                    'description' => '50% off on all electronics',
                    'valid_from' => Carbon::now()->subDays(30),
                    'valid_to' => Carbon::now()->addDays(30),
                    'is_active' => true,
                ],
                [
                    'name' => 'Back to School Tech',
                    'description' => '20% off laptops and tablets',
                    'valid_from' => Carbon::now()->subDays(15),
                    'valid_to' => Carbon::now()->addDays(15),
                    'is_active' => true,
                ],
            ],
            'retail' => [
                [
                    'name' => 'Weekend Special',
                    'description' => '20% off on weekends',
                    'valid_from' => Carbon::now()->subDays(7),
                    'valid_to' => Carbon::now()->addDays(7),
                    'is_active' => true,
                ],
            ],
            'fashion' => [
                [
                    'name' => 'Fashion Week Sale',
                    'description' => '40% off all clothing',
                    'valid_from' => Carbon::now()->subDays(10),
                    'valid_to' => Carbon::now()->addDays(10),
                    'is_active' => true,
                ],
            ],
            'food' => [
                [
                    'name' => 'Fresh Produce Week',
                    'description' => '15% off all fresh produce',
                    'valid_from' => Carbon::now()->subDays(5),
                    'valid_to' => Carbon::now()->addDays(5),
                    'is_active' => true,
                ],
            ],
            'sports' => [
                [
                    'name' => 'Sports Equipment Sale',
                    'description' => '30% off all sports equipment',
                    'valid_from' => Carbon::now()->subDays(20),
                    'valid_to' => Carbon::now()->addDays(20),
                    'is_active' => true,
                ],
            ],
            'books' => [
                [
                    'name' => 'Book Fair Special',
                    'description' => '25% off all books',
                    'valid_from' => Carbon::now()->subDays(14),
                    'valid_to' => Carbon::now()->addDays(14),
                    'is_active' => true,
                ],
            ],
            'home' => [
                [
                    'name' => 'Home Makeover Sale',
                    'description' => '35% off home decor items',
                    'valid_from' => Carbon::now()->subDays(12),
                    'valid_to' => Carbon::now()->addDays(12),
                    'is_active' => true,
                ],
            ],
            'automotive' => [
                [
                    'name' => 'Auto Parts Clearance',
                    'description' => '40% off selected auto parts',
                    'valid_from' => Carbon::now()->subDays(25),
                    'valid_to' => Carbon::now()->addDays(25),
                    'is_active' => true,
                ],
            ],
            'pharmacy' => [
                [
                    'name' => 'Health Awareness Month',
                    'description' => '20% off vitamins and supplements',
                    'valid_from' => Carbon::now()->subDays(18),
                    'valid_to' => Carbon::now()->addDays(18),
                    'is_active' => true,
                ],
            ],
        ];

        return $promotions[$companyType] ?? $promotions['retail'] ?? [];
    }

    private function seedProductBundlesByType(Company $company, array $products, string $companyType): void
    {
        if (count($products) < 3) return;

        $bundles = $this->getProductBundlesByType($companyType);
        
        foreach ($bundles as $bundleData) {
            $bundle = ProductBundle::firstOrCreate(
                [
                    'company_id' => $company->id,
                    'name' => $bundleData['name'],
                ],
                array_merge($bundleData, ['company_id' => $company->id])
            );

            // Add 3 random products to each bundle
            $selectedProducts = array_slice($products, 0, 3);
            foreach ($selectedProducts as $index => $product) {
                BundleItem::create([
                    'bundle_id' => $bundle->id,
                    'product_id' => $product->id,
                    'quantity' => (float)($index + 1),
                ]);
            }
        }

        $this->command->info("  📦 Created product bundles for {$companyType} business");
    }

    private function getProductBundlesByType(string $companyType): array
    {
        $bundles = [
            'technology' => [
                [
                    'name' => 'Tech Starter Pack',
                    'description' => 'Laptop + Mouse + Keyboard bundle',
                    'bundle_price' => 150.0,
                'valid_from' => Carbon::now()->subDays(30),
                'valid_to' => Carbon::now()->addDays(30),
                    'is_active' => true,
                ],
            ],
            'retail' => [
                [
                    'name' => 'Daily Essentials',
                    'description' => 'Bread + Milk + Rice bundle',
                    'bundle_price' => 100.0,
                'valid_from' => Carbon::now()->subDays(30),
                'valid_to' => Carbon::now()->addDays(30),
                    'is_active' => true,
                ],
            ],
            'fashion' => [
                [
                    'name' => 'Complete Outfit',
                    'description' => 'T-shirt + Jeans + Shoes bundle',
                    'bundle_price' => 200.0,
                    'valid_from' => Carbon::now()->subDays(30),
                    'valid_to' => Carbon::now()->addDays(30),
                    'is_active' => true,
                ],
            ],
            'food' => [
                [
                    'name' => 'Fresh Vegetable Pack',
                    'description' => 'Tomatoes + Onions + Carrots bundle',
                    'bundle_price' => 120.0,
                    'valid_from' => Carbon::now()->subDays(30),
                    'valid_to' => Carbon::now()->addDays(30),
                    'is_active' => true,
                ],
            ],
            'sports' => [
                [
                    'name' => 'Sports Starter Kit',
                    'description' => 'Football + Basketball + Shoes bundle',
                    'bundle_price' => 180.0,
                    'valid_from' => Carbon::now()->subDays(30),
                    'valid_to' => Carbon::now()->addDays(30),
                    'is_active' => true,
                ],
            ],
            'books' => [
                [
                    'name' => 'Student Pack',
                    'description' => 'Textbook + Notebook + Pens bundle',
                    'bundle_price' => 150.0,
                'valid_from' => Carbon::now()->subDays(30),
                'valid_to' => Carbon::now()->addDays(30),
                    'is_active' => true,
                ],
            ],
            'home' => [
                [
                    'name' => 'Home Decor Set',
                    'description' => 'Curtains + Cushions + Vase bundle',
                    'bundle_price' => 220.0,
                    'valid_from' => Carbon::now()->subDays(30),
                    'valid_to' => Carbon::now()->addDays(30),
                    'is_active' => true,
                ],
            ],
            'automotive' => [
                [
                    'name' => 'Maintenance Kit',
                    'description' => 'Oil Filter + Air Filter + Spark Plugs bundle',
                    'bundle_price' => 250.0,
                    'valid_from' => Carbon::now()->subDays(30),
                    'valid_to' => Carbon::now()->addDays(30),
                    'is_active' => true,
                ],
            ],
            'pharmacy' => [
                [
                    'name' => 'Health Essentials',
                    'description' => 'Paracetamol + Vitamins + Thermometer bundle',
                    'bundle_price' => 200.0,
                    'valid_from' => Carbon::now()->subDays(30),
                    'valid_to' => Carbon::now()->addDays(30),
                    'is_active' => true,
                ],
            ],
        ];

        return $bundles[$companyType] ?? $bundles['retail'] ?? [];
    }

    private function seedPurchaseOrdersWithItems(Company $company, array $suppliers, $branches, array $products): void
    {
        $users = User::where('company_id', $company->id)->get();
        if ($users->isEmpty()) return;

        $statuses = ['pending', 'received', 'cancelled'];
        
        // Create 3-5 purchase orders per supplier
        foreach ($suppliers as $supplier) {
            $orderCount = rand(3, 5);
            
            for ($i = 0; $i < $orderCount; $i++) {
                $branch = $branches->random();
                $user = $users->random();
                $status = $statuses[array_rand($statuses)];
                
                $purchaseOrder = PurchaseOrder::create([
                    'company_id' => $company->id,
                    'supplier_id' => $supplier->id,
                    'branch_id' => $branch->id,
                    'po_number' => 'PO-' . strtoupper(substr(md5(uniqid()), 0, 8)),
                    'order_date' => Carbon::now()->subDays(rand(1, 60)),
                    'expected_delivery' => Carbon::now()->addDays(rand(1, 30)),
                    'status' => $status,
                    'total_amount' => rand(5000, 50000) / 100,
                    'notes' => 'Purchase order for ' . $supplier->name,
                    'created_by' => $user->id,
                ]);

                // Add 2-5 items to each purchase order (but not more than available)
                $maxItems = min(5, count($products));
                $itemCount = rand(2, $maxItems);
                $selectedProducts = collect($products)->random($itemCount);
                
                foreach ($selectedProducts as $product) {
                    $quantity = rand(10, 100);
                    $unitPrice = rand(50, 1000) / 100;
                    $totalPrice = $unitPrice * $quantity;

                    PurchaseOrderItem::create([
                        'purchase_order_id' => $purchaseOrder->id,
                        'product_id' => $product->id,
                        'quantity' => $quantity,
                        'unit_cost' => $unitPrice,
                        'total_cost' => $totalPrice,
                        'received_quantity' => rand(0, $quantity),
                        'notes' => 'Auto-generated purchase order item',
                    ]);
                }
            }
        }

        $this->command->info("  📋 Created comprehensive purchase orders with items");
    }

    private function seedProductCostHistory(array $products): void
    {
        foreach ($products as $product) {
            // Create 2-3 cost history entries per product
            $historyCount = rand(2, 3);
            
            for ($i = 0; $i < $historyCount; $i++) {
                \App\Domain\Product\Models\ProductCostHistory::create([
                    'product_id' => $product->id,
                    'branch_id' => null, // Can be null according to migration
                    'cost_price' => rand(50, 1000) / 100,
                    'quantity' => rand(1, 100),
                    'effective_from' => Carbon::now()->subDays(rand(1, 90)),
                    'created_by' => User::where('company_id', $product->company_id)->first()->id,
                ]);
            }
        }

        $this->command->info("  📈 Created product cost history");
    }

    private function seedDiscountApplications(Company $company, $branches): void
    {
        $discountRules = \App\Domain\Discount\Models\DiscountRule::where('company_id', $company->id)->get();
        $sales = \App\Domain\Sales\Models\Sale::where('company_id', $company->id)->get();
        
        if ($discountRules->isEmpty() || $sales->isEmpty()) return;

        foreach ($sales as $sale) {
            // Apply 1-2 discount rules to each sale (but not more than available)
            $maxRules = min(2, $discountRules->count());
            $ruleCount = rand(1, $maxRules);
            $applicableRules = $discountRules->random($ruleCount);
            
            foreach ($applicableRules as $rule) {
                DiscountApplication::create([
                    'sale_id' => $sale->id,
                    'discount_rule_id' => $rule->id,
                    'discount_amount' => rand(50, 500) / 100,
                    'applied_at' => $sale->created_at,
                ]);
            }
        }

        $this->command->info("  🎯 Created discount applications");
    }

    private function seedComprehensiveSales(Company $company, $branches, array $products, string $companyType): void
    {
        $users = User::where('company_id', $company->id)->get();
        if ($users->isEmpty()) return;

        $statuses = ['completed', 'pending', 'cancelled'];
        
        // Create different number of sales based on company type
        $saleCounts = [
            'technology' => 20,
            'retail' => 35,
            'fashion' => 30,
            'food' => 40,
            'sports' => 18,
            'books' => 25,
            'home' => 22,
            'automotive' => 15,
            'pharmacy' => 28,
        ];
        
        $saleCount = $saleCounts[$companyType] ?? 20;
        
        for ($i = 0; $i < $saleCount; $i++) {
            $branch = $branches->random();
            $user = $users->random();
            $status = $statuses[array_rand($statuses)];
            
            // Generate realistic prices based on company type
            $baseAmount = $this->getBaseAmountByType($companyType);
            $subtotal = rand($baseAmount['min'], $baseAmount['max']) / 100;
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
                'created_at' => Carbon::now()->subDays(rand(1, 90)),
            ]);

            // Add 1-5 items to each sale (but not more than available)
            $maxItems = min(5, count($products));
            $itemCount = rand(1, $maxItems);
            $selectedProducts = collect($products)->random($itemCount);
            
            foreach ($selectedProducts as $product) {
                $quantity = rand(1, 5);
                $unitPrice = $this->getUnitPriceByType($companyType);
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
                    'original_price' => $unitPrice,
                    'discount_amount' => $itemDiscount,
                    'cost_price' => $itemCost,
                    'profit_amount' => $itemProfit,
                ]);
            }
        }

        $this->command->info("  💳 Created {$saleCount} comprehensive sales with all items for {$companyType} business");
    }

}
