# Feature Toggle Troubleshooting Guide

## Issue: Toggles Not Working

If the feature toggles in the Filament admin panel are not working, follow these troubleshooting steps:

## ✅ Fixed Issues

### 1. Form Data Loading Issue
**Problem**: Toggles were not showing current values when editing existing companies.

**Solution**: Added `mutateFormDataBeforeFill()` method to properly load current feature values into the form.

**Files Modified**:
- `app/Interfaces/Filament/Resources/CompanyResource/Pages/EditCompany.php`
- `app/Interfaces/Filament/Resources/CompanyResource/Pages/CreateCompany.php`

### 2. Default Values for New Companies
**Problem**: New companies didn't have default feature values set.

**Solution**: Added default feature values in `mutateFormDataBeforeFill()` for create pages.

## 🔍 Debugging Steps

### Step 1: Check Database
Verify that the `company_features` table exists and has data:

```bash
php artisan db:table company_features
```

### Step 2: Test Backend Functionality
Run this test to verify the backend is working:

```php
// In tinker or a test script
use App\Domain\Company\Models\Company;
use App\Application\Company\Services\FeatureService;

$company = Company::first();
if ($company) {
    echo "Company: " . $company->name . "\n";
    echo "POS enabled: " . (FeatureService::isFeatureEnabled($company->id, FeatureService::FEATURE_POS) ? 'Yes' : 'No') . "\n";
    
    // Test toggling
    $original = FeatureService::isFeatureEnabled($company->id, FeatureService::FEATURE_POS);
    FeatureService::updateOrCreateFeature($company->id, FeatureService::FEATURE_POS, !$original);
    $new = FeatureService::isFeatureEnabled($company->id, FeatureService::FEATURE_POS);
    echo "Toggle test: $original -> $new\n";
    
    // Restore
    FeatureService::updateOrCreateFeature($company->id, FeatureService::FEATURE_POS, $original);
}
```

### Step 3: Check Logs
Look for feature update logs:

```bash
tail -f storage/logs/laravel.log | grep "company features"
```

### Step 4: Debug Features
Use the debug method to check feature data:

```php
use App\Application\Company\Services\FeatureService;
$company = Company::first();
$debug = FeatureService::debugFeatures($company->id);
print_r($debug);
```

## 🛠️ Common Issues & Solutions

### Issue 1: Toggles Show Wrong Values
**Cause**: Form not loading current feature values.

**Solution**: 
1. Clear browser cache
2. Check that `mutateFormDataBeforeFill()` is properly implemented
3. Verify the method is being called

### Issue 2: Changes Not Saving
**Cause**: Form data not being processed correctly.

**Solution**:
1. Check `mutateFormDataBeforeSave()` method
2. Verify `afterSave()` is being called
3. Check logs for errors

### Issue 3: New Companies Don't Have Features
**Cause**: Default features not being seeded.

**Solution**:
1. Run the seeder: `php artisan db:seed --class=CompanyFeatureSeeder`
2. Check `mutateFormDataBeforeFill()` in CreateCompany page

### Issue 4: Database Errors
**Cause**: Migration issues or missing columns.

**Solution**:
1. Check migration: `php artisan migrate:status`
2. Rollback and re-run if needed: `php artisan migrate:rollback --step=1 && php artisan migrate`

## 📋 Verification Checklist

- [ ] `company_features` table exists
- [ ] Migration has been run successfully
- [ ] CompanyFeature model is properly configured
- [ ] FeatureService methods work in isolation
- [ ] EditCompany page has `mutateFormDataBeforeFill()`
- [ ] CreateCompany page has `mutateFormDataBeforeFill()`
- [ ] Both pages have proper save logic
- [ ] No JavaScript errors in browser console
- [ ] Filament form is properly structured

## 🚀 Testing the Fix

1. **Create New Company**:
   - Go to Companies > Create
   - Verify toggles show default values (POS: ON, Supplies: ON, Reports: ON, Barcode: OFF)
   - Save the company
   - Check that features were created in database

2. **Edit Existing Company**:
   - Go to Companies > Edit
   - Verify toggles show current values from database
   - Toggle some features
   - Save the company
   - Verify changes were saved

3. **API Testing**:
   ```bash
   # Test feature checking
   curl -X GET "http://your-app.test/api/companies/{company-id}/features/pos"
   
   # Should return: {"company_id":"...","feature_key":"pos","is_enabled":true}
   ```

## 📞 If Issues Persist

1. Check browser developer tools for JavaScript errors
2. Verify Filament version compatibility
3. Check Laravel logs for any errors
4. Ensure all files are properly saved and cached
5. Try clearing all caches: `php artisan cache:clear && php artisan config:clear && php artisan view:clear`

## 🔧 Manual Database Check

If you need to manually check the database:

```sql
-- Check if features exist for a company
SELECT * FROM company_features WHERE company_id = 'your-company-id';

-- Check all companies and their features
SELECT c.name, cf.feature_key, cf.is_enabled 
FROM companies c 
LEFT JOIN company_features cf ON c.id = cf.company_id 
ORDER BY c.name, cf.feature_key;
```

The toggles should now work correctly in the Filament admin panel!
