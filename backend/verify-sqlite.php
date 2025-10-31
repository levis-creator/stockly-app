<?php

/**
 * Stockly Backend - SQLite Verification Script
 * 
 * This script verifies that the Stockly backend is properly configured
 * to work with SQLite database.
 */

echo "🔍 Stockly Backend - SQLite Verification\n";
echo "======================================\n\n";

// Check if SQLite database file exists
echo "1. Checking SQLite database file...\n";
$dbPath = 'database/database.sqlite';
if (file_exists($dbPath)) {
    $size = filesize($dbPath);
    echo "✅ SQLite database file exists ({$size} bytes)\n";
} else {
    echo "❌ SQLite database file not found at: {$dbPath}\n";
    echo "   Run: touch database/database.sqlite\n";
}

// Check database configuration
echo "\n2. Checking database configuration...\n";
$config = include 'config/database.php';
$defaultConnection = $config['default'] ?? 'unknown';
$sqliteConfig = $config['connections']['sqlite'] ?? null;

if ($defaultConnection === 'sqlite') {
    echo "✅ Default database connection is set to SQLite\n";
} else {
    echo "❌ Default database connection is: {$defaultConnection}\n";
    echo "   Expected: sqlite\n";
}

if ($sqliteConfig && isset($sqliteConfig['database'])) {
    $dbFile = $sqliteConfig['database'];
    echo "✅ SQLite database path configured: {$dbFile}\n";
} else {
    echo "❌ SQLite configuration not found\n";
}

// Check environment configuration
echo "\n3. Checking environment configuration...\n";
if (file_exists('.env')) {
    $envContent = file_get_contents('.env');
    if (strpos($envContent, 'DB_CONNECTION=sqlite') !== false) {
        echo "✅ .env file configured for SQLite\n";
    } else {
        echo "❌ .env file not configured for SQLite\n";
        echo "   Add: DB_CONNECTION=sqlite\n";
    }
} else {
    echo "❌ .env file not found\n";
}

// Check if migrations have been run
echo "\n4. Checking database tables...\n";
try {
    $pdo = new PDO('sqlite:' . $dbPath);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $tables = $pdo->query("SELECT name FROM sqlite_master WHERE type='table'")->fetchAll(PDO::FETCH_COLUMN);
    
    $expectedTables = [
        'admins', 'roles', 'admin_role', 'companies', 'branches', 'users',
        'products', 'product_images', 'product_tax_categories', 'product_branch_prices',
        'branch_stocks', 'supplies', 'supply_categories', 'sales', 'sale_items',
        'stock_movements', 'activity_logs', 'notifications'
    ];
    
    $foundTables = 0;
    foreach ($expectedTables as $table) {
        if (in_array($table, $tables)) {
            $foundTables++;
        }
    }
    
    echo "✅ Found {$foundTables}/" . count($expectedTables) . " expected tables\n";
    
    if ($foundTables === count($expectedTables)) {
        echo "✅ All required tables are present\n";
    } else {
        echo "❌ Some tables are missing. Run: php artisan migrate\n";
    }
    
    // Check if seeders have been run
    $adminCount = $pdo->query("SELECT COUNT(*) FROM admins")->fetchColumn();
    $companyCount = $pdo->query("SELECT COUNT(*) FROM companies")->fetchColumn();
    
    echo "\n5. Checking seeded data...\n";
    if ($adminCount > 0) {
        echo "✅ Admin users found: {$adminCount}\n";
    } else {
        echo "❌ No admin users found. Run: php artisan db:seed\n";
    }
    
    if ($companyCount > 0) {
        echo "✅ Companies found: {$companyCount}\n";
    } else {
        echo "❌ No companies found. Run: php artisan db:seed\n";
    }
    
} catch (PDOException $e) {
    echo "❌ Database connection failed: " . $e->getMessage() . "\n";
    echo "   Make sure the SQLite database file exists and is accessible\n";
}

// Check storage symlink
echo "\n6. Checking storage configuration...\n";
if (is_link('public/storage')) {
    echo "✅ Storage symlink exists\n";
} else {
    echo "❌ Storage symlink not found. Run: php artisan storage:link\n";
}

// Check key files
echo "\n7. Checking key application files...\n";
$keyFiles = [
    'app/Models/User.php',
    'app/Domain/Admin/Models/Admin.php',
    'app/Interfaces/Http/Controllers/Api/AuthController.php',
    'app/Interfaces/Filament/Resources/AdminResource.php',
    'routes/api.php'
];

$foundFiles = 0;
foreach ($keyFiles as $file) {
    if (file_exists($file)) {
        $foundFiles++;
    }
}

echo "✅ Found {$foundFiles}/" . count($keyFiles) . " key application files\n";

// Summary
echo "\n" . str_repeat("=", 50) . "\n";
echo "📊 SQLITE SETUP SUMMARY\n";
echo str_repeat("=", 50) . "\n";

if ($foundTables === count($expectedTables) && $adminCount > 0 && $foundFiles === count($keyFiles)) {
    echo "🎉 SUCCESS! Your Stockly backend is ready with SQLite!\n\n";
    echo "Next steps:\n";
    echo "1. Start the server: php artisan serve\n";
    echo "2. Access admin panel: http://localhost:8000/admin\n";
    echo "3. Test API: http://localhost:8000/api/v1/\n";
    echo "4. Login with: admin@stockly.com / SuperSecure123\n";
} else {
    echo "⚠️  Setup incomplete. Please run the setup commands:\n";
    echo "1. php artisan migrate\n";
    echo "2. php artisan db:seed\n";
    echo "3. php artisan storage:link\n";
}

echo str_repeat("=", 50) . "\n";
