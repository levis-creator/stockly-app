<?php

namespace App\Providers;

use App\Domain\Product\Repositories\ProductRepositoryInterface;
use App\Domain\PurchaseOrder\Repositories\PurchaseOrderRepositoryInterface;
use App\Domain\Sales\Repositories\SaleRepositoryInterface;
use App\Domain\Stock\Repositories\StockRepositoryInterface;
use App\Domain\Supply\Repositories\SupplyRepositoryInterface;
use App\Infrastructure\Persistence\Eloquent\ProductRepository;
use App\Infrastructure\Persistence\Eloquent\PurchaseOrderRepository;
use App\Infrastructure\Persistence\Eloquent\SaleRepository;
use App\Infrastructure\Persistence\Eloquent\StockRepository;
use App\Infrastructure\Persistence\Eloquent\SupplyRepository;
use Illuminate\Support\ServiceProvider;

class DomainServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Repository bindings
        $this->app->bind(ProductRepositoryInterface::class, ProductRepository::class);
        $this->app->bind(PurchaseOrderRepositoryInterface::class, PurchaseOrderRepository::class);
        $this->app->bind(SaleRepositoryInterface::class, SaleRepository::class);
        $this->app->bind(StockRepositoryInterface::class, StockRepository::class);
        $this->app->bind(SupplyRepositoryInterface::class, SupplyRepository::class);
    }

    public function boot(): void
    {
        //
    }
}
