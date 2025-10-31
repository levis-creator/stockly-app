<?php

namespace App\Application\PurchaseOrder\Services;

use App\Application\PurchaseOrder\DTOs\CreatePurchaseOrderDTO;
use App\Application\PurchaseOrder\DTOs\ReceivePurchaseOrderDTO;
use App\Domain\Branch\Models\BranchStock;
use App\Domain\Product\Models\ProductCostHistory;
use App\Domain\PurchaseOrder\Models\PurchaseOrder;
use App\Domain\PurchaseOrder\Models\PurchaseOrderItem;
use App\Domain\PurchaseOrder\Repositories\PurchaseOrderRepositoryInterface;
use App\Domain\Stock\Repositories\StockRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class PurchaseOrderService
{
    public function __construct(
        private PurchaseOrderRepositoryInterface $purchaseOrderRepository,
        private StockRepositoryInterface $stockRepository
    ) {}

    public function createPurchaseOrder(CreatePurchaseOrderDTO $dto): PurchaseOrder
    {
        return DB::transaction(function () use ($dto) {
            // Create the purchase order
            $purchaseOrder = $this->purchaseOrderRepository->create($dto->toArray());

            // Create purchase order items
            foreach ($dto->items as $item) {
                PurchaseOrderItem::create([
                    'purchase_order_id' => $purchaseOrder->id,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'unit_cost' => $item['unit_cost'],
                    'total_cost' => $item['quantity'] * $item['unit_cost'],
                    'notes' => $item['notes'] ?? null,
                ]);
            }

            return $purchaseOrder->load(['items.product', 'supplier', 'branch']);
        });
    }

    public function receivePurchaseOrder(ReceivePurchaseOrderDTO $dto): PurchaseOrder
    {
        return DB::transaction(function () use ($dto) {
            $purchaseOrder = $this->purchaseOrderRepository->findById($dto->purchaseOrderId);

            if (!$purchaseOrder || !$purchaseOrder->isPending()) {
                throw new \Exception('Purchase order not found or not in pending status');
            }

            // Update received quantities and adjust stock
            foreach ($dto->receivedItems as $receivedItem) {
                $poItem = $purchaseOrder->items()->find($receivedItem['item_id']);
                
                if (!$poItem) {
                    continue;
                }

                $receivedQuantity = $receivedItem['received_quantity'];
                
                // Update received quantity
                $poItem->update([
                    'received_quantity' => $poItem->received_quantity + $receivedQuantity
                ]);

                // Adjust stock and update average cost
                $this->stockRepository->adjustStock(
                    $purchaseOrder->branch_id,
                    $poItem->product_id,
                    $receivedQuantity,
                    'addition',
                    $dto->receivedBy
                );

                // Update average cost
                $branchStock = BranchStock::where('branch_id', $purchaseOrder->branch_id)
                    ->where('product_id', $poItem->product_id)
                    ->first();

                if ($branchStock) {
                    $branchStock->updateAverageCost($receivedQuantity, $poItem->unit_cost);
                }

                // Record cost history
                ProductCostHistory::create([
                    'product_id' => $poItem->product_id,
                    'branch_id' => $purchaseOrder->branch_id,
                    'cost_price' => $poItem->unit_cost,
                    'quantity' => $receivedQuantity,
                    'purchase_order_id' => $purchaseOrder->id,
                    'effective_from' => now(),
                    'created_by' => $dto->receivedBy,
                ]);
            }

            // Check if all items are fully received
            $allItemsReceived = $purchaseOrder->items->every(function ($item) {
                return $item->isFullyReceived();
            });

            if ($allItemsReceived) {
                $purchaseOrder->update(['status' => 'received']);
            }

            return $purchaseOrder->fresh(['items.product', 'supplier', 'branch']);
        });
    }

    public function cancelPurchaseOrder(string $id): PurchaseOrder
    {
        $purchaseOrder = $this->purchaseOrderRepository->findById($id);

        if (!$purchaseOrder || !$purchaseOrder->isPending()) {
            throw new \Exception('Purchase order not found or not in pending status');
        }

        $purchaseOrder->update(['status' => 'cancelled']);

        return $purchaseOrder;
    }

    public function getPurchaseOrder(string $id): ?PurchaseOrder
    {
        return $this->purchaseOrderRepository->findById($id);
    }

    public function getPurchaseOrdersByCompany(string $companyId): Collection
    {
        return $this->purchaseOrderRepository->findByCompany($companyId);
    }

    public function getPurchaseOrdersBySupplier(string $supplierId): Collection
    {
        return $this->purchaseOrderRepository->findBySupplier($supplierId);
    }

    public function getPendingPurchaseOrders(string $companyId): Collection
    {
        return $this->purchaseOrderRepository->findPendingByCompany($companyId);
    }
}
