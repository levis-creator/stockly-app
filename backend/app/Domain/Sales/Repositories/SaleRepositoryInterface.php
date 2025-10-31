<?php

namespace App\Domain\Sales\Repositories;

use App\Domain\Sales\Models\Sale;
use Illuminate\Database\Eloquent\Collection;

interface SaleRepositoryInterface
{
    public function findById(string $id): ?Sale;
    public function findByCompany(string $companyId): Collection;
    public function findByBranch(string $branchId): Collection;
    public function findByUser(string $userId): Collection;
    public function create(array $data): Sale;
    public function update(string $id, array $data): Sale;
    public function delete(string $id): bool;
    public function getSalesByDateRange(string $companyId, string $startDate, string $endDate): Collection;
    public function getTotalSalesByUser(string $userId, string $startDate, string $endDate): float;
}
