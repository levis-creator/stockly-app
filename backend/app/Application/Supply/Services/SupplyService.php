<?php

namespace App\Application\Supply\Services;

use App\Domain\Supply\Models\Supply;
use App\Domain\Supply\Repositories\SupplyRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class SupplyService
{
    public function __construct(
        private SupplyRepositoryInterface $supplyRepository
    ) {}

    public function createSupply(array $data): Supply
    {
        return $this->supplyRepository->create($data);
    }

    public function updateSupply(string $id, array $data): Supply
    {
        return $this->supplyRepository->update($id, $data);
    }

    public function getSupply(string $id): ?Supply
    {
        return $this->supplyRepository->findById($id);
    }

    public function getSuppliesByCompany(string $companyId): Collection
    {
        return $this->supplyRepository->findByCompany($companyId);
    }

    public function getSuppliesByBranch(string $branchId): Collection
    {
        return $this->supplyRepository->findByBranch($branchId);
    }

    public function searchSupplies(string $query): Collection
    {
        return $this->supplyRepository->search($query);
    }

    public function getLowStockSupplies(string $companyId): Collection
    {
        return $this->supplyRepository->getLowStockSupplies($companyId);
    }

    public function deleteSupply(string $id): bool
    {
        return $this->supplyRepository->delete($id);
    }
}
