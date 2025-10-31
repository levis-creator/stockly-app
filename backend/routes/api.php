<?php

use App\Interfaces\Http\Controllers\Api\AuthController;
use App\Interfaces\Http\Controllers\Api\BranchController;
use App\Interfaces\Http\Controllers\Api\DashboardController;
use App\Interfaces\Http\Controllers\Api\NotificationController;
use App\Interfaces\Http\Controllers\Api\PricingController;
use App\Interfaces\Http\Controllers\Api\ProductController;
use App\Interfaces\Http\Controllers\Api\ProductCategoryController;
use App\Interfaces\Http\Controllers\Api\ProductImageController;
use App\Interfaces\Http\Controllers\Api\ProfileController;
use App\Interfaces\Http\Controllers\Api\ProfitAnalyticsController;
use App\Interfaces\Http\Controllers\Api\PurchaseOrderController;
use App\Interfaces\Http\Controllers\Api\SalesController;
use App\Interfaces\Http\Controllers\Api\SettingsController;
use App\Interfaces\Http\Controllers\Api\StockController;
use App\Interfaces\Http\Controllers\Api\SupplyController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    // Authentication routes
    Route::post('/auth/login', [AuthController::class, 'login']);
    
    // Protected routes
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/auth/logout', [AuthController::class, 'logout']);
        Route::get('/auth/me', [AuthController::class, 'me']);
        
        // Dashboard
        Route::get('dashboard/summary', [DashboardController::class, 'summary']);
        
        // Products
        Route::get('products', [ProductController::class, 'index'])->middleware('permission:view_products');
        Route::post('products', [ProductController::class, 'store'])->middleware('feature.permission:create_product');
        Route::get('products/{product}', [ProductController::class, 'show'])->middleware('permission:view_products');
        Route::put('products/{product}', [ProductController::class, 'update'])->middleware('feature.permission:edit_product');
        Route::patch('products/{product}', [ProductController::class, 'update'])->middleware('feature.permission:edit_product');
        Route::delete('products/{product}', [ProductController::class, 'destroy'])->middleware('feature.permission:delete_product');
        Route::get('products/search', [ProductController::class, 'search'])->middleware('permission:view_products');
        Route::get('products/barcode/find', [ProductController::class, 'findByBarcode'])->middleware('permission:view_products');

        // Product Categories
        Route::apiResource('product-categories', ProductCategoryController::class)
            ->middleware([
                'index' => 'permission:view_product_categories',
                'store' => 'feature.permission:create_product_category',
                'show' => 'permission:view_product_categories',
                'update' => 'feature.permission:edit_product_category',
                'destroy' => 'feature.permission:delete_product_category',
            ]);
        
        // Product Images
        Route::post('products/{product}/images', [ProductImageController::class, 'store'])->middleware('feature.permission:edit_product');
        Route::delete('products/{product}/images/{image}', [ProductImageController::class, 'destroy'])->middleware('feature.permission:edit_product');
        Route::put('products/{product}/images/{image}/main', [ProductImageController::class, 'setMain'])->middleware('feature.permission:edit_product');
        
        // Supplies
        Route::apiResource('supplies', SupplyController::class)
            ->middleware([
                'index' => 'permission:view_supplies',
                'store' => 'feature.permission:create_supply',
                'show' => 'permission:view_supplies',
                'update' => 'feature.permission:edit_supply',
                'destroy' => 'feature.permission:delete_supply',
            ]);
        Route::get('supplies/search', [SupplyController::class, 'search'])->middleware('permission:view_supplies');
        
        // Stock Management
        Route::get('stock', [StockController::class, 'index'])->middleware('permission:view_products');
        Route::get('stock/movements', [StockController::class, 'movements'])->middleware('permission:view_products');
        Route::get('stock/low-stock', [StockController::class, 'lowStock'])->middleware('permission:view_products');
        Route::post('stock/adjust', [StockController::class, 'adjust'])->middleware('permission:edit_product');
        
        // Sales
        Route::apiResource('sales', SalesController::class)
            ->only(['index', 'store', 'show'])
            ->middleware([
                'index' => 'permission:view_sales',
                'store' => 'feature.permission:create_sale',
                'show' => 'permission:view_sales',
            ]);
        Route::post('sales/{sale}/cancel', [SalesController::class, 'cancel'])->middleware('feature.permission:edit_sale');
        Route::get('sales/date-range', [SalesController::class, 'getSalesByDateRange'])->middleware('permission:view_sales');
        
        // Purchase Orders
        Route::apiResource('purchase-orders', PurchaseOrderController::class)
            ->only(['index', 'store', 'show'])
            ->middleware([
                'index' => 'permission:view_purchase_orders',
                'store' => 'permission:create_purchase_order',
                'show' => 'permission:view_purchase_orders',
            ]);
        Route::post('purchase-orders/{purchaseOrder}/receive', [PurchaseOrderController::class, 'receive'])->middleware('permission:receive_purchase_order');
        Route::post('purchase-orders/{purchaseOrder}/cancel', [PurchaseOrderController::class, 'cancel'])->middleware('permission:create_purchase_order');
        
        // Pricing
        Route::get('pricing/price', [PricingController::class, 'getPrice'])->middleware('permission:view_products');
        Route::get('pricing/tiers', [PricingController::class, 'getAvailableTiers'])->middleware('permission:view_products');
        Route::post('pricing/profit', [PricingController::class, 'calculateProfit'])->middleware('permission:view_products');
        
        // Profit Analytics
        Route::prefix('analytics')->group(function () {
            Route::get('profit/summary', [ProfitAnalyticsController::class, 'summary'])->middleware('permission:view_profit_analytics');
            Route::get('profit/trends', [ProfitAnalyticsController::class, 'trends'])->middleware('permission:view_profit_analytics');
            Route::get('profit/top-products', [ProfitAnalyticsController::class, 'topProducts'])->middleware('permission:view_profit_analytics');
            Route::get('profit/low-margin-products', [ProfitAnalyticsController::class, 'lowMarginProducts'])->middleware('permission:view_profit_analytics');
            Route::get('profit/products/{product}', [ProfitAnalyticsController::class, 'productProfitability'])->middleware('permission:view_profit_analytics');
            Route::get('profit/branches/{branch}', [ProfitAnalyticsController::class, 'branchProfitability'])->middleware('permission:view_profit_analytics');
        });
        
        // Branches
        Route::get('branches', [BranchController::class, 'index']);
        
        // Notifications
        Route::get('notifications', [NotificationController::class, 'index']);
        Route::get('notifications/unread', [NotificationController::class, 'unread']);
        Route::put('notifications/{notification}/read', [NotificationController::class, 'markAsRead']);
        
        // Profile Management
        Route::get('profile', [ProfileController::class, 'show']);
        Route::put('profile', [ProfileController::class, 'update']);
        Route::post('profile/change-password', [ProfileController::class, 'changePassword']);
        Route::post('profile/avatar', [ProfileController::class, 'uploadAvatar']);
        Route::delete('profile/avatar', [ProfileController::class, 'deleteAvatar']);
        Route::get('profile/preferences', [ProfileController::class, 'getPreferences']);
        Route::put('profile/preferences', [ProfileController::class, 'updatePreferences']);
        
        // User Settings
        Route::get('settings', [SettingsController::class, 'index']);
        Route::get('settings/available', [SettingsController::class, 'available']);
        Route::get('settings/{key}', [SettingsController::class, 'show']);
        Route::put('settings', [SettingsController::class, 'update']);
        Route::put('settings/{key}', [SettingsController::class, 'updateSetting']);
        Route::delete('settings/{key}', [SettingsController::class, 'resetSetting']);
        Route::delete('settings', [SettingsController::class, 'resetAll']);
    });
});
