# Company Feature Toggles Implementation Guide

## Overview

The Stockly Laravel backend now includes company-level feature toggles that allow super admins to enable or disable specific features for each company. This implementation follows DDD/Clean Architecture principles and is fully integrated with Filament admin panel.

## Features Available

- **POS (Point of Sale)**: Enable/disable point of sale functionality
- **Supplies Management**: Enable/disable supplies and inventory management
- **Reports & Analytics**: Enable/disable reporting and analytics features
- **Barcode / QR Scanning**: Enable/disable barcode and QR code scanning functionality

## Database Structure

### Table: `company_features`

```sql
CREATE TABLE company_features (
    id VARCHAR PRIMARY KEY,
    company_id VARCHAR NOT NULL,
    feature_key VARCHAR NOT NULL,
    is_enabled BOOLEAN DEFAULT FALSE,
    created_at DATETIME,
    updated_at DATETIME,
    deleted_at DATETIME,
    
    FOREIGN KEY (company_id) REFERENCES companies(id) ON DELETE CASCADE,
    UNIQUE(company_id, feature_key)
);
```

## Models

### CompanyFeature Model
- Location: `app/Domain/Company/Models/CompanyFeature.php`
- Features: UUID primary key, soft deletes, belongs to Company
- Fillable: `company_id`, `feature_key`, `is_enabled`

### Company Model
- Added relationship: `features()` - HasMany relationship with CompanyFeature

## Service Layer

### FeatureService
- Location: `app/Application/Company/Services/FeatureService.php`
- Provides static methods for feature management

#### Key Methods:

```php
// Check if feature is enabled
FeatureService::isFeatureEnabled($companyId, $featureKey)

// Enable/disable features
FeatureService::enableFeature($companyId, $featureKey)
FeatureService::disableFeature($companyId, $featureKey)

// Update or create feature
FeatureService::updateOrCreateFeature($companyId, $featureKey, $isEnabled)

// Get all features for a company
FeatureService::getCompanyFeatures($companyId)

// Bulk update features
FeatureService::updateCompanyFeatures($companyId, $features)

// Seed default features for new company
FeatureService::seedDefaultFeatures($companyId)
```

#### Feature Constants:
```php
FeatureService::FEATURE_POS = 'pos'
FeatureService::FEATURE_SUPPLIES = 'supplies'
FeatureService::FEATURE_REPORTS = 'reports'
FeatureService::FEATURE_BARCODE_SCANNING = 'barcode_scanning'
```

## Filament Integration

### CompanyResource
- Location: `app/Interfaces/Filament/Resources/CompanyResource.php`
- Added "Feature Toggles" section with toggle components
- Features are organized in a separate section for better UX

### Form Structure:
```php
Forms\Components\Section::make('Feature Toggles')
    ->description('Enable or disable features for this company')
    ->schema([
        Forms\Components\Toggle::make('features.pos')
            ->label('POS (Point of Sale)')
            ->default(fn ($record) => $record ? FeatureService::isFeatureEnabled($record->id, FeatureService::FEATURE_POS) : true),
        
        // ... other feature toggles
    ])
```

### Save Logic:
- **CreateCompany**: Extracts features from form data and saves after company creation
- **EditCompany**: Extracts features from form data and saves after company update
- Default features are seeded for new companies if no features are specified

## API Usage

### FeatureController
- Location: `app/Application/Company/Controllers/FeatureController.php`
- Provides API endpoints for feature checking

#### Example Endpoints:
```php
// Check specific feature
GET /api/companies/{companyId}/features/{featureKey}

// Get all features for company
GET /api/companies/{companyId}/features

// POS feature check
GET /api/companies/{companyId}/pos-check

// Barcode scanning check
GET /api/companies/{companyId}/barcode-scan-check
```

### Middleware
- Location: `app/Http/Middleware/CheckFeature.php`
- Automatically checks if feature is enabled before allowing access

#### Usage in Routes:
```php
Route::middleware(['auth', 'check.feature:pos'])->group(function () {
    // POS routes
});

Route::middleware(['auth', 'check.feature:barcode_scanning'])->group(function () {
    // Barcode scanning routes
});
```

## Usage Examples

### In Controllers:
```php
public function processSale(Request $request, string $companyId)
{
    // Check if POS is enabled
    if (!FeatureService::isFeatureEnabled($companyId, FeatureService::FEATURE_POS)) {
        return response()->json([
            'message' => 'POS feature is disabled for this company'
        ], 403);
    }
    
    // Continue with sale processing
}
```

### In Blade Templates:
```php
@if(FeatureService::isFeatureEnabled($company->id, FeatureService::FEATURE_POS))
    <a href="{{ route('pos.index') }}" class="btn btn-primary">Open POS</a>
@endif
```

### In API Responses:
```php
public function getCompanyInfo(string $companyId)
{
    $features = FeatureService::getCompanyFeatures($companyId);
    
    return response()->json([
        'company' => $company,
        'features' => $features,
        'available_modules' => array_keys(array_filter($features))
    ]);
}
```

## Default Features

When a new company is created, the following default features are enabled:
- POS: `true`
- Supplies: `true`
- Reports: `true`
- Barcode Scanning: `false`

## Seeding

### CompanyFeatureSeeder
- Location: `database/seeders/CompanyFeatureSeeder.php`
- Seeds default features for all existing companies
- Run with: `php artisan db:seed --class=CompanyFeatureSeeder`

## Best Practices

1. **Feature Keys**: Use constants from FeatureService for consistency
2. **Error Handling**: Always check feature status before performing operations
3. **Logging**: Feature changes are logged for auditing
4. **Multi-tenancy**: Features work with branch-less companies
5. **Scalability**: Easy to add new features by adding toggles and constants

## Adding New Features

1. Add feature constant to FeatureService
2. Add toggle to CompanyResource form
3. Update default features in seedDefaultFeatures method
4. Add feature checks in relevant controllers/middleware
5. Update documentation

## Testing

The implementation includes comprehensive testing capabilities:
- Feature status checking
- Feature toggling
- Bulk feature updates
- Default feature seeding

All functionality has been tested and verified to work correctly with the existing Stockly architecture.
