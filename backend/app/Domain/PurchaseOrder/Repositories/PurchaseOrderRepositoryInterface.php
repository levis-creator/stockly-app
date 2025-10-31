<?php

namespace App\Domain\PurchaseOrder\Repositories;

use App\Domain\PurchaseOrder\Models\PurchaseOrder;
use Illuminate\Database\Eloquent\Collection;

interface PurchaseOrderRepositoryInterface
{
    public function create(array $data): PurchaseOrder;
    public function findById(string $id): ?PurchaseOrder;
    public function findByCompany(string $companyId): Collection;
    public function findBySupplier(string $supplierId): Collection;
    public function findPendingByCompany(string $companyId): Collection;
    public function update(string $id, array $data): bool;
    public function delete(string $id): bool;
}
