<?php

namespace App\Domain\Stock\Repositories;

use App\Domain\Stock\Models\BranchStock;
use App\Domain\Stock\Models\StockMovement;
use Illuminate\Database\Eloquent\Collection;

interface StockRepositoryInterface
{
    public function findBranchStock(string $branchId, string $productId): ?BranchStock;
    public function updateBranchStock(string $branchId, string $productId, array $data): BranchStock;
    public function createStockMovement(array $data): StockMovement;
    public function getStockMovements(string $productId = null, string $branchId = null): Collection;
    public function getLowStockItems(string $companyId, float $threshold = 10): Collection;
    public function adjustStock(string $branchId, string $productId, float $quantity, string $type, string $userId): StockMovement;
    public function getStockByBranch(string $branchId): Collection;
    public function getStockByProduct(string $productId): Collection;
}
