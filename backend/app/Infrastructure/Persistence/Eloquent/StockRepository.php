<?php

namespace App\Infrastructure\Persistence\Eloquent;

use App\Domain\Stock\Models\BranchStock;
use App\Domain\Stock\Models\StockMovement;
use App\Domain\Stock\Repositories\StockRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class StockRepository implements StockRepositoryInterface
{
    public function findBranchStock(string $branchId, string $productId): ?BranchStock
    {
        return BranchStock::where('branch_id', $branchId)
            ->where('product_id', $productId)
            ->first();
    }

    public function updateBranchStock(string $branchId, string $productId, array $data): BranchStock
    {
        return BranchStock::updateOrCreate(
            [
                'branch_id' => $branchId,
                'product_id' => $productId,
            ],
            $data
        );
    }

    public function createStockMovement(array $data): StockMovement
    {
        return StockMovement::create($data);
    }

    public function getStockMovements(string $productId = null, string $branchId = null): Collection
    {
        $query = StockMovement::with(['product', 'supply', 'branch', 'user']);

        if ($productId) {
            $query->where('product_id', $productId);
        }

        if ($branchId) {
            $query->where('branch_id', $branchId);
        }

        return $query->orderBy('created_at', 'desc')->get();
    }

    public function getLowStockItems(string $companyId, float $threshold = 10): Collection
    {
        return BranchStock::whereHas('company', function ($query) use ($companyId) {
            $query->where('id', $companyId);
        })
        ->where('qty_on_hand', '<=', $threshold)
        ->with(['product', 'branch'])
        ->get();
    }

    public function adjustStock(string $branchId, string $productId, float $quantity, string $type, string $userId): StockMovement
    {
        $branchStock = $this->findBranchStock($branchId, $productId);
        
        if (!$branchStock) {
            $branchStock = BranchStock::create([
                'company_id' => auth()->user()->company_id,
                'branch_id' => $branchId,
                'product_id' => $productId,
                'qty_on_hand' => 0,
                'qty_reserved' => 0,
                'average_cost' => 0,
            ]);
        }

        $previousQty = $branchStock->qty_on_hand;
        $newQty = $previousQty + $quantity;

        $branchStock->update(['qty_on_hand' => $newQty]);

        return $this->createStockMovement([
            'product_id' => $productId,
            'branch_id' => $branchId,
            'type' => $type,
            'quantity' => $quantity,
            'previous_qty' => $previousQty,
            'new_qty' => $newQty,
            'user_id' => $userId,
        ]);
    }

    public function getStockByBranch(string $branchId): Collection
    {
        return BranchStock::where('branch_id', $branchId)
            ->with(['product', 'branch'])
            ->get();
    }

    public function getStockByProduct(string $productId): Collection
    {
        return BranchStock::where('product_id', $productId)
            ->with(['product', 'branch'])
            ->get();
    }
}
