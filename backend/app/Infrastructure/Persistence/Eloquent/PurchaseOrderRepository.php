<?php

namespace App\Infrastructure\Persistence\Eloquent;

use App\Domain\PurchaseOrder\Models\PurchaseOrder;
use App\Domain\PurchaseOrder\Repositories\PurchaseOrderRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class PurchaseOrderRepository implements PurchaseOrderRepositoryInterface
{
    public function create(array $data): PurchaseOrder
    {
        return PurchaseOrder::create($data);
    }

    public function findById(string $id): ?PurchaseOrder
    {
        return PurchaseOrder::with(['items.product', 'supplier', 'branch', 'createdBy'])->find($id);
    }

    public function findByCompany(string $companyId): Collection
    {
        return PurchaseOrder::with(['items.product', 'supplier', 'branch', 'createdBy'])
            ->where('company_id', $companyId)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function findBySupplier(string $supplierId): Collection
    {
        return PurchaseOrder::with(['items.product', 'supplier', 'branch', 'createdBy'])
            ->where('supplier_id', $supplierId)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function findPendingByCompany(string $companyId): Collection
    {
        return PurchaseOrder::with(['items.product', 'supplier', 'branch', 'createdBy'])
            ->where('company_id', $companyId)
            ->where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function update(string $id, array $data): bool
    {
        return PurchaseOrder::where('id', $id)->update($data) > 0;
    }

    public function delete(string $id): bool
    {
        return PurchaseOrder::where('id', $id)->delete() > 0;
    }
}
