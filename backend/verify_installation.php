<?php

/**
 * Stockly Backend Installation Verification Script
 * 
 * This script verifies that all components of the Stockly backend
 * have been properly installed and configured.
 */

echo "🔍 Stockly Backend Installation Verification\n";
echo "==========================================\n\n";

$checks = [];
$errors = [];

// Check 1: Verify required packages
echo "1. Checking required packages...\n";
$requiredPackages = [
    'laravel/sanctum',
    'spatie/laravel-permission', 
    'ramsey/uuid',
    'doctrine/dbal',
    'filament/filament',
    'intervention/image',
    'simplesoftwareio/simple-qrcode'
];

foreach ($requiredPackages as $package) {
    if (file_exists("vendor/{$package}")) {
        $checks[] = "✅ {$package}";
    } else {
        $errors[] = "❌ {$package} - Missing";
    }
}

// Check 2: Verify DDD structure
echo "\n2. Checking DDD folder structure...\n";
$requiredFolders = [
    'app/Domain/Admin/Models',
    'app/Domain/Company/Models',
    'app/Domain/Branch/Models',
    'app/Domain/Product/Models',
    'app/Domain/Supply/Models',
    'app/Domain/Stock/Models',
    'app/Domain/Sales/Models',
    'app/Domain/User/Models',
    'app/Domain/ActivityLog/Models',
    'app/Application/Product/Services',
    'app/Application/Sales/Services',
    'app/Application/Stock/Services',
    'app/Application/Supply/Services',
    'app/Infrastructure/Persistence/Eloquent',
    'app/Infrastructure/Storage',
    'app/Interfaces/Http/Controllers/Api',
    'app/Interfaces/Filament/Resources'
];

foreach ($requiredFolders as $folder) {
    if (is_dir($folder)) {
        $checks[] = "✅ {$folder}";
    } else {
        $errors[] = "❌ {$folder} - Missing";
    }
}

// Check 3: Verify key models exist
echo "\n3. Checking domain models...\n";
$requiredModels = [
    'app/Domain/Admin/Models/Admin.php',
    'app/Domain/Admin/Models/Role.php',
    'app/Domain/Company/Models/Company.php',
    'app/Domain/Branch/Models/Branch.php',
    'app/Domain/User/Models/User.php',
    'app/Domain/Product/Models/Product.php',
    'app/Domain/Supply/Models/Supply.php',
    'app/Domain/Sales/Models/Sale.php',
    'app/Domain/Stock/Models/StockMovement.php',
    'app/Domain/ActivityLog/Models/ActivityLog.php'
];

foreach ($requiredModels as $model) {
    if (file_exists($model)) {
        $checks[] = "✅ " . basename($model);
    } else {
        $errors[] = "❌ " . basename($model) . " - Missing";
    }
}

// Check 4: Verify enum classes
echo "\n4. Checking enum classes...\n";
$requiredEnums = [
    'app/Domain/User/Enums/UserRole.php',
    'app/Domain/Company/Enums/CompanyStatus.php',
    'app/Domain/Branch/Enums/BranchStatus.php',
    'app/Domain/Product/Enums/BarcodeType.php',
    'app/Domain/Sales/Enums/SaleStatus.php',
    'app/Domain/Stock/Enums/StockMovementType.php'
];

foreach ($requiredEnums as $enum) {
    if (file_exists($enum)) {
        $checks[] = "✅ " . basename($enum);
    } else {
        $errors[] = "❌ " . basename($enum) . " - Missing";
    }
}

// Check 5: Verify API controllers
echo "\n5. Checking API controllers...\n";
$requiredControllers = [
    'app/Interfaces/Http/Controllers/Api/AuthController.php',
    'app/Interfaces/Http/Controllers/Api/ProductController.php',
    'app/Interfaces/Http/Controllers/Api/ProductImageController.php',
    'app/Interfaces/Http/Controllers/Api/SalesController.php',
    'app/Interfaces/Http/Controllers/Api/SupplyController.php',
    'app/Interfaces/Http/Controllers/Api/BranchController.php',
    'app/Interfaces/Http/Controllers/Api/NotificationController.php'
];

foreach ($requiredControllers as $controller) {
    if (file_exists($controller)) {
        $checks[] = "✅ " . basename($controller);
    } else {
        $errors[] = "❌ " . basename($controller) . " - Missing";
    }
}

// Check 6: Verify Filament resources
echo "\n6. Checking Filament resources...\n";
$requiredResources = [
    'app/Interfaces/Filament/Resources/AdminResource.php',
    'app/Interfaces/Filament/Resources/RoleResource.php',
    'app/Interfaces/Filament/Resources/CompanyResource.php',
    'app/Interfaces/Filament/Resources/BranchResource.php',
    'app/Interfaces/Filament/Resources/ProductResource.php',
    'app/Interfaces/Filament/Resources/SupplyResource.php',
    'app/Interfaces/Filament/Resources/SaleResource.php',
    'app/Interfaces/Filament/Resources/StockMovementResource.php',
    'app/Interfaces/Filament/Resources/ActivityLogResource.php'
];

foreach ($requiredResources as $resource) {
    if (file_exists($resource)) {
        $checks[] = "✅ " . basename($resource);
    } else {
        $errors[] = "❌ " . basename($resource) . " - Missing";
    }
}

// Check 7: Verify migrations
echo "\n7. Checking database migrations...\n";
$migrationFiles = glob('database/migrations/*.php');
$expectedMigrations = 18; // Based on the plan

if (count($migrationFiles) >= $expectedMigrations) {
    $checks[] = "✅ Database migrations (" . count($migrationFiles) . " files)";
} else {
    $errors[] = "❌ Database migrations - Expected {$expectedMigrations}, found " . count($migrationFiles);
}

// Check 8: Verify seeders
echo "\n8. Checking database seeders...\n";
$requiredSeeders = [
    'database/seeders/RoleSeeder.php',
    'database/seeders/AdminSeeder.php',
    'database/seeders/DemoDataSeeder.php',
    'database/seeders/DatabaseSeeder.php'
];

foreach ($requiredSeeders as $seeder) {
    if (file_exists($seeder)) {
        $checks[] = "✅ " . basename($seeder);
    } else {
        $errors[] = "❌ " . basename($seeder) . " - Missing";
    }
}

// Check 9: Verify configuration files
echo "\n9. Checking configuration...\n";
$configFiles = [
    'config/auth.php',
    'config/database.php',
    'config/filesystems.php',
    'bootstrap/providers.php',
    'routes/api.php'
];

foreach ($configFiles as $config) {
    if (file_exists($config)) {
        $checks[] = "✅ " . basename($config);
    } else {
        $errors[] = "❌ " . basename($config) . " - Missing";
    }
}

// Check 10: Verify storage symlink
echo "\n10. Checking storage configuration...\n";
if (is_link('public/storage')) {
    $checks[] = "✅ Storage symlink exists";
} else {
    $errors[] = "❌ Storage symlink - Run 'php artisan storage:link'";
}

// Summary
echo "\n" . str_repeat("=", 50) . "\n";
echo "📊 VERIFICATION SUMMARY\n";
echo str_repeat("=", 50) . "\n";

echo "\n✅ PASSED CHECKS (" . count($checks) . "):\n";
foreach ($checks as $check) {
    echo "   {$check}\n";
}

if (!empty($errors)) {
    echo "\n❌ FAILED CHECKS (" . count($errors) . "):\n";
    foreach ($errors as $error) {
        echo "   {$error}\n";
    }
}

echo "\n" . str_repeat("=", 50) . "\n";

if (empty($errors)) {
    echo "🎉 SUCCESS! Stockly backend is fully installed and ready!\n\n";
    echo "Next steps:\n";
    echo "1. Run: php artisan migrate\n";
    echo "2. Run: php artisan db:seed\n";
    echo "3. Access admin panel: /admin\n";
    echo "4. Test API endpoints: /api/v1/\n";
} else {
    echo "⚠️  Some components are missing. Please review the errors above.\n";
}

echo str_repeat("=", 50) . "\n";
