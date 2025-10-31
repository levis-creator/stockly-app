<?php

namespace App\Domain\Product\Repositories;

use App\Domain\Product\Models\Product;
use Illuminate\Database\Eloquent\Collection;

interface ProductRepositoryInterface
{
    public function findById(string $id): ?Product;
    public function findAll(): Collection;
    public function findByCompany(string $companyId): Collection;
    public function findByBranch(string $branchId): Collection;
    public function findBySku(string $sku): ?Product;
    public function findByBarcode(string $barcode): ?Product;
    public function create(array $data): Product;
    public function update(string $id, array $data): Product;
    public function delete(string $id): bool;
    public function search(string $query): Collection;
    public function getLowStockProducts(string $companyId, float $threshold = 10): Collection;
}
