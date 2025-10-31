<?php

namespace App\Infrastructure\Persistence\Eloquent;

use App\Domain\Sales\Models\Sale;
use App\Domain\Sales\Repositories\SaleRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class SaleRepository implements SaleRepositoryInterface
{
    public function findById(string $id): ?Sale
    {
        return Sale::with(['saleItems.product', 'user', 'branch'])->find($id);
    }

    public function findByCompany(string $companyId): Collection
    {
        return Sale::where('company_id', $companyId)
            ->with(['saleItems.product', 'user', 'branch'])
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function findByBranch(string $branchId): Collection
    {
        return Sale::where('branch_id', $branchId)
            ->with(['saleItems.product', 'user'])
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function findByUser(string $userId): Collection
    {
        return Sale::where('user_id', $userId)
            ->with(['saleItems.product', 'branch'])
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function create(array $data): Sale
    {
        return Sale::create($data);
    }

    public function update(string $id, array $data): Sale
    {
        $sale = $this->findById($id);
        $sale->update($data);
        return $sale;
    }

    public function delete(string $id): bool
    {
        $sale = $this->findById($id);
        return $sale ? $sale->delete() : false;
    }

    public function getSalesByDateRange(string $companyId, string $startDate, string $endDate): Collection
    {
        return Sale::where('company_id', $companyId)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->with(['saleItems.product', 'user', 'branch'])
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function getTotalSalesByUser(string $userId, string $startDate, string $endDate): float
    {
        return Sale::where('user_id', $userId)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->where('status', 'completed')
            ->sum('total_amount');
    }
}
