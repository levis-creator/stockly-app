<!-- 87b8d2a1-d7a6-4281-8a82-e5c5ee6913a6 03b882c8-8045-4df8-8537-c60700d32e9a -->
# Product Variants System Implementation

## Overview

Add attribute-based product variant functionality to the ProductResource form, allowing users to create variants with different attribute combinations (e.g., Color: Red/Blue, Size: S/M/L). Each variant will have its own SKU, barcode, pricing, and inventory tracking.

## Database Structure

### 1. Product Attributes Table

- `product_attributes` table stores attribute types (Color, Size, Material, Style)
- Fields: id, company_id, name, display_name, sort_order, is_active, timestamps
- Scoped by company
- Migration: `2025_10_29_100000_create_product_attributes_table.php`

### 2. Product Attribute Values Table

- `product_attribute_values` table stores specific values (Red, Blue for Color; S, M, L for Size)
- Fields: id, product_attribute_id, value, sort_order, is_active, timestamps
- Belongs to ProductAttribute
- Migration: `2025_10_29_100001_create_product_attribute_values_table.php`

### 3. Product Variants Table

- `product_variants` table stores variant instances
- Fields: id, product_id, company_id, branch_id, sku (unique), barcode (unique, nullable), name, description (nullable), unit, tax_category_id (nullable), is_active, timestamps, soft deletes
- Inherits company_id/branch_id from parent product by default, but can override
- Each variant belongs to one Product
- Migration: `2025_10_29_100002_create_product_variants_table.php`

### 4. Variant Attribute Values Pivot Table

- `product_variant_attribute_values` pivot table links variants to their attribute value combinations
- Fields: id, product_variant_id, product_attribute_value_id, timestamps
- Ensures each variant can have multiple attribute values
- Migration: `2025_10_29_100003_create_product_variant_attribute_values_table.php`

### 5. Product Variant Branch Prices Table

- `product_variant_branch_prices` table for variant-specific pricing per branch
- Fields: id, product_variant_id, branch_id, selling_price, cost_price, price_type, effective_from, effective_to, timestamps
- Same structure as product_branch_prices
- Migration: `2025_10_29_100004_create_product_variant_branch_prices_table.php`

## Models

### ProductAttribute Model

- `app/Domain/Product/Models/ProductAttribute.php` ✅
- Relationships: hasMany ProductAttributeValue, belongsTo Company
- Apply CompanyScope ✅
- Fillable fields: company_id, name, display_name, sort_order, is_active

### ProductAttributeValue Model

- `app/Domain/Product/Models/ProductAttributeValue.php` ✅
- Relationships: belongsTo ProductAttribute, belongsToMany ProductVariant (via pivot)
- Fillable fields: product_attribute_id, value, sort_order, is_active

### ProductVariant Model

- `app/Domain/Product/Models/ProductVariant.php` ✅
- Relationships: belongsTo Product, Company, Branch; hasMany ProductVariantBranchPrice, belongsToMany ProductAttributeValue (via pivot)
- Apply CompanyScope ✅
- Fillable fields: product_id, company_id, branch_id, sku, barcode, name, description, unit, tax_category_id, is_active
- Auto-generate variant name from attribute values ✅ (via `generateNameFromAttributes()` method)

### ProductVariantBranchPrice Model

- `app/Domain/Product/Models/ProductVariantBranchPrice.php` ✅
- Same structure as ProductBranchPrice but for variants
- Relationships: belongsTo ProductVariant, Branch

## Product Model Updates

Update `app/Domain/Product/Models/Product.php`: ✅

- Added `variants(): HasMany` relationship ✅
- Added `hasVariants(): bool` helper method ✅

## Filament Resource Updates

### ProductResource Form

Update `app/Interfaces/Filament/Resources/ProductResource.php`: ✅

- Added new collapsible Section "Product Variants" after the tax_category_id field and before pricing sections ✅
- Section contains:
  - Repeater component for `variants` relationship ✅
  - Each variant item allows:
    - Multi-select for attribute values (shows all available attribute values grouped by attribute type) ✅
    - SKU input (required, unique) ✅
    - Barcode input (optional, unique) ✅
    - Name override (optional, auto-generate from attributes if empty) ✅
    - Description override (optional) ✅
    - Tax category override (optional, inherits from parent) ✅
    - is_active toggle ✅
    - Nested repeater for variant branch prices ✅
  - Use collapsible sections for variant items ✅

### Variant Name Generation

- Auto-generate variant name format: "{Product Name} - {Attribute1 Value} {Attribute2 Value}" ✅
- Example: "T-Shirt - Red Large" if base is "T-Shirt" with Color=Red, Size=Large ✅
- Implemented in `ProductVariant::generateNameFromAttributes()` method ✅
- Handled in `CreateProduct::afterCreate()` and `EditProduct::afterSave()` hooks ✅

## Custom Page Handlers

### CreateProduct Page

- `app/Interfaces/Filament/Resources/ProductResource/Pages/CreateProduct.php` ✅
- Handles attribute value extraction before create ✅
- Syncs attribute values after variant creation ✅
- Auto-generates variant names after attributes are synced ✅
- Ensures company_id and unit are inherited from parent product ✅

### EditProduct Page

- `app/Interfaces/Filament/Resources/ProductResource/Pages/EditProduct.php` ✅
- Loads existing attribute values when editing ✅
- Handles attribute value extraction before save ✅
- Syncs attribute values after variant save ✅
- Auto-generates variant names after attributes are synced ✅
- Ensures company_id and unit are inherited from parent product ✅

## Migrations

1. `create_product_attributes_table.php` ✅ - Product attributes
2. `create_product_attribute_values_table.php` ✅ - Attribute values
3. `create_product_variants_table.php` ✅ - Variant instances
4. `create_product_variant_attribute_values_table.php` ✅ - Variant-attribute pivot
5. `create_product_variant_branch_prices_table.php` ✅ - Variant pricing

All migrations follow existing patterns:

- Use UUIDs for primary keys ✅
- Add company_id foreign keys where needed ✅
- Add appropriate indexes (unique constraints for SKU, barcode) ✅
- Apply CompanyScope pattern ✅

## Additional Considerations

- Variants are optional - products without variants work as before ✅
- SKU validation: ensure variant SKUs are unique across the system (not just per product) ✅ - Handled via unique constraint in migration
- Barcode validation: ensure variant barcodes are unique if provided ✅ - Handled via unique constraint in migration
- Attribute management: Consider adding a separate resource/page for managing attributes globally (future enhancement) ⏳
- Stock tracking: Variants will eventually need their own BranchStock entries (requires SaleItem updates - future phase) ⏳
- Pricing inheritance: Variants can inherit parent product pricing or have completely separate pricing ✅ - Implemented via variant branch prices

## Implementation Status

✅ **COMPLETED** - All core functionality has been implemented:

1. ✅ Create database migrations for product_attributes, product_attribute_values, product_variants, product_variant_attribute_values, and product_variant_branch_prices tables
2. ✅ Create ProductAttribute and ProductAttributeValue models with relationships and CompanyScope
3. ✅ Create ProductVariant and ProductVariantBranchPrice models with all relationships and business logic
4. ✅ Add variants() relationship and helper methods to Product model
5. ✅ Add Product Variants section with Repeater to ProductResource form, including variant fields, attribute value selects, and nested branch prices repeater
6. ✅ Add logic to auto-generate variant names from selected attribute values (e.g., Product - Red Large)

## Usage Instructions

### Setting Up Attributes

Before using variants, you need to create ProductAttributes and ProductAttributeValues. This can be done via:

1. **Database Seeder** (recommended for initial setup):
   ```php
   ProductAttribute::create([
       'company_id' => $companyId,
       'name' => 'color',
       'display_name' => 'Color',
       'sort_order' => 1,
       'is_active' => true,
   ]);
   
   ProductAttributeValue::create([
       'product_attribute_id' => $attributeId,
       'value' => 'Red',
       'sort_order' => 1,
       'is_active' => true,
   ]);
   ```

2. **Future Enhancement**: Create a Filament resource for managing attributes (planned)

### Creating Products with Variants

1. Navigate to Products → Create Product
2. Fill in the base product information (SKU, name, description, etc.)
3. Expand the "Product Variants" section (collapsed by default)
4. Click "Add Variant"
5. For each variant:
   - Select one or more attribute values (e.g., "Color: Red", "Size: Large")
   - Enter a unique SKU for the variant
   - Optionally add barcode, name override, description
   - Configure branch-specific pricing in the nested "Variant Pricing" section
   - Set tax category if different from parent product
6. The variant name will be auto-generated as "{Product Name} - {Attribute Values}" if left empty
7. Save the product

### Editing Products with Variants

1. Navigate to Products → Edit Product
2. Expand the "Product Variants" section
3. Existing variants will show with their attribute values pre-selected
4. Modify variant details, attribute selections, or pricing as needed
5. Add new variants or delete existing ones
6. Save changes

## Technical Notes

- Attribute values are synced after variant save/update using Eloquent's `sync()` method
- Variant names are regenerated after attribute values are synced to ensure consistency
- Company scoping is applied to all variant-related models
- Variants inherit company_id, branch_id, and unit from parent product but can be overridden
- The form uses Filament's relationship repeater which handles nested model saving automatically
- Custom logic in CreateProduct and EditProduct pages handles the many-to-many attribute value relationship

## Files Created/Modified

### New Files
- `database/migrations/2025_10_29_100000_create_product_attributes_table.php`
- `database/migrations/2025_10_29_100001_create_product_attribute_values_table.php`
- `database/migrations/2025_10_29_100002_create_product_variants_table.php`
- `database/migrations/2025_10_29_100003_create_product_variant_attribute_values_table.php`
- `database/migrations/2025_10_29_100004_create_product_variant_branch_prices_table.php`
- `app/Domain/Product/Models/ProductAttribute.php`
- `app/Domain/Product/Models/ProductAttributeValue.php`
- `app/Domain/Product/Models/ProductVariant.php`
- `app/Domain/Product/Models/ProductVariantBranchPrice.php`

### Modified Files
- `app/Domain/Product/Models/Product.php` - Added variants relationship and helper methods
- `app/Interfaces/Filament/Resources/ProductResource.php` - Added variants section to form
- `app/Interfaces/Filament/Resources/ProductResource/Pages/CreateProduct.php` - Added variant handling logic
- `app/Interfaces/Filament/Resources/ProductResource/Pages/EditProduct.php` - Added variant handling logic

