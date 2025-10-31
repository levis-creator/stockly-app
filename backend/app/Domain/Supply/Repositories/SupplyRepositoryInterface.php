<?php

namespace App\Domain\Supply\Repositories;

use App\Domain\Supply\Models\Supply;
use Illuminate\Database\Eloquent\Collection;

interface SupplyRepositoryInterface
{
    public function findById(string $id): ?Supply;
    public function findByCompany(string $companyId): Collection;
    public function findByBranch(string $branchId): Collection;
    public function create(array $data): Supply;
    public function update(string $id, array $data): Supply;
    public function delete(string $id): bool;
    public function getLowStockSupplies(string $companyId): Collection;
    public function search(string $query): Collection;
}
