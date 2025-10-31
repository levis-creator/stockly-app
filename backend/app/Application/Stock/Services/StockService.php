<?php

namespace App\Application\Stock\Services;

use App\Domain\Stock\Models\BranchStock;
use App\Domain\Stock\Models\StockMovement;
use App\Domain\Stock\Repositories\StockRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class StockService
{
    public function __construct(
        private StockRepositoryInterface $stockRepository
    ) {}

    public function getBranchStock(string $branchId, string $productId): ?BranchStock
    {
        return $this->stockRepository->findBranchStock($branchId, $productId);
    }

    public function adjustStock(string $branchId, string $productId, float $quantity, string $type): StockMovement
    {
        return $this->stockRepository->adjustStock($branchId, $productId, $quantity, $type, auth()->id());
    }

    public function getStockMovements(string $productId = null, string $branchId = null): Collection
    {
        return $this->stockRepository->getStockMovements($productId, $branchId);
    }

    public function getLowStockItems(string $companyId, float $threshold = 10): Collection
    {
        return $this->stockRepository->getLowStockItems($companyId, $threshold);
    }

    public function updateBranchStock(string $branchId, string $productId, array $data): BranchStock
    {
        return $this->stockRepository->updateBranchStock($branchId, $productId, $data);
    }

    public function createStockMovement(array $data): StockMovement
    {
        return $this->stockRepository->createStockMovement($data);
    }

    public function getStockByBranch(string $branchId): Collection
    {
        return $this->stockRepository->getStockByBranch($branchId);
    }

    public function getStockByProduct(string $productId): Collection
    {
        return $this->stockRepository->getStockByProduct($productId);
    }
}
