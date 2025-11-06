<?php

namespace App\Providers;

use App\Domain\Observers\ActivityLogObserver;
use App\Domain\Observers\CompanyObserver;
use App\Domain\Observers\StockObserver;
use App\Domain\Company\Models\Company;
use App\Domain\Stock\Models\BranchStock;
use App\Domain\Scopes\CompanyScope;
use App\Domain\Scopes\BranchScope;
use Illuminate\Support\ServiceProvider;
use Illuminate\Database\Eloquent\Model;
use Filament\Facades\Filament;
use Filament\Http\Middleware\Authenticate;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Support\Facades\URL;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Force HTTPS for URLs when APP_URL uses HTTPS (e.g., ngrok)
        if (str_starts_with(config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }
        
        // Register global scopes for multi-tenancy
        Model::addGlobalScope(new CompanyScope);
        Model::addGlobalScope(new BranchScope);
        
        // Register observers
        // BranchStock::observe(StockObserver::class); // Removed - observer is for Sale, not BranchStock
        Company::observe(CompanyObserver::class);
        
        // Register activity logging for all models
        $this->registerActivityLogging();
        
        // Fix Filament authentication redirection
        Authenticate::redirectUsing(fn(): string => Filament::getLoginUrl());
        AuthenticationException::redirectUsing(fn(): string => Filament::getLoginUrl());
    }
    
    /**
     * Register activity logging for all models
     */
    protected function registerActivityLogging(): void
    {
        $models = [
            \App\Domain\Company\Models\Company::class,
            \App\Domain\Branch\Models\Branch::class,
            \App\Models\User::class,
            \App\Domain\Product\Models\Product::class,
            \App\Domain\Product\Models\ProductTaxCategory::class,
            \App\Domain\Product\Models\ProductBranchPrice::class,
            \App\Domain\Stock\Models\BranchStock::class,
            \App\Domain\Stock\Models\StockMovement::class,
            \App\Domain\Supply\Models\Supply::class,
            \App\Domain\Supply\Models\SupplyCategory::class,
            \App\Domain\Sales\Models\Sale::class,
            \App\Domain\Sales\Models\SaleItem::class,
        ];
        
        foreach ($models as $model) {
            $model::observe(ActivityLogObserver::class);
        }
    }
}
