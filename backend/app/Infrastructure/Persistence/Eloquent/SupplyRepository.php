<?php

namespace App\Infrastructure\Persistence\Eloquent;

use App\Domain\Supply\Models\Supply;
use App\Domain\Supply\Repositories\SupplyRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class SupplyRepository implements SupplyRepositoryInterface
{
    public function findById(string $id): ?Supply
    {
        return Supply::find($id);
    }

    public function findByCompany(string $companyId): Collection
    {
        return Supply::where('company_id', $companyId)->get();
    }

    public function findByBranch(string $branchId): Collection
    {
        return Supply::where('branch_id', $branchId)->get();
    }

    public function create(array $data): Supply
    {
        return Supply::create($data);
    }

    public function update(string $id, array $data): Supply
    {
        $supply = $this->findById($id);
        $supply->update($data);
        return $supply;
    }

    public function delete(string $id): bool
    {
        $supply = $this->findById($id);
        return $supply ? $supply->delete() : false;
    }

    public function getLowStockSupplies(string $companyId): Collection
    {
        return Supply::where('company_id', $companyId)
            ->whereRaw('quantity_on_hand <= reorder_level')
            ->get();
    }

    public function search(string $query): Collection
    {
        return Supply::where('name', 'like', "%{$query}%")
            ->orWhere('description', 'like', "%{$query}%")
            ->get();
    }
}
