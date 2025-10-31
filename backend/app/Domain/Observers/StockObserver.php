<?php

namespace App\Domain\Observers;

use App\Domain\Sales\Models\Sale;
use App\Domain\Stock\Models\StockMovement;
use App\Domain\Stock\Models\BranchStock;
use Illuminate\Support\Facades\Auth;

class StockObserver
{
    public function created(Sale $sale): void
    {
        if ($sale->isCompleted()) {
            $this->createStockMovements($sale);
        }
    }

    public function updated(Sale $sale): void
    {
        if ($sale->isCompleted()) {
            $this->createStockMovements($sale);
        }
    }

    private function createStockMovements(Sale $sale): void
    {
        foreach ($sale->saleItems as $item) {
            // Find or create branch stock record
            $branchStock = BranchStock::firstOrCreate(
                [
                    'company_id' => $sale->company_id,
                    'branch_id' => $sale->branch_id,
                    'product_id' => $item->product_id,
                ],
                [
                    'qty_on_hand' => 0,
                    'qty_reserved' => 0,
                    'average_cost' => 0,
                ]
            );

            $previousQty = $branchStock->qty_on_hand;
            $newQty = $previousQty - $item->quantity;

            // Update branch stock
            $branchStock->update([
                'qty_on_hand' => $newQty,
            ]);

            // Create stock movement record
            StockMovement::create([
                'product_id' => $item->product_id,
                'branch_id' => $sale->branch_id,
                'type' => 'sale',
                'quantity' => -$item->quantity, // Negative for sale
                'previous_qty' => $previousQty,
                'new_qty' => $newQty,
                'user_id' => Auth::id(),
            ]);
        }
    }
}
