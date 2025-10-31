<?php

namespace App\Interfaces\Http\Controllers\Api;

use App\Application\PurchaseOrder\DTOs\CreatePurchaseOrderDTO;
use App\Application\PurchaseOrder\DTOs\ReceivePurchaseOrderDTO;
use App\Application\PurchaseOrder\Services\PurchaseOrderService;
use App\Http\Controllers\Controller;
use App\Interfaces\Http\Resources\PurchaseOrderResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PurchaseOrderController extends Controller
{
    public function __construct(
        private PurchaseOrderService $purchaseOrderService
    ) {}

    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $purchaseOrders = $this->purchaseOrderService->getPurchaseOrdersByCompany($user->company_id);

        return response()->json([
            'success' => true,
            'data' => PurchaseOrderResource::collection($purchaseOrders),
            'message' => 'Purchase orders retrieved successfully',
        ]);
    }

    public function show(string $id): JsonResponse
    {
        $purchaseOrder = $this->purchaseOrderService->getPurchaseOrder($id);

        if (!$purchaseOrder) {
            return response()->json([
                'success' => false,
                'message' => 'Purchase order not found',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => new PurchaseOrderResource($purchaseOrder),
            'message' => 'Purchase order retrieved successfully',
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'supplier_id' => 'required|uuid|exists:suppliers,id',
            'po_number' => 'required|string|unique:purchase_orders,po_number',
            'order_date' => 'required|date',
            'expected_delivery' => 'nullable|date',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|uuid|exists:products,id',
            'items.*.quantity' => 'required|numeric|min:0.01',
            'items.*.unit_cost' => 'required|numeric|min:0',
            'items.*.notes' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $user = $request->user();
        $dto = new CreatePurchaseOrderDTO(
            companyId: $user->company_id,
            branchId: $user->branch_id,
            supplierId: $request->supplier_id,
            poNumber: $request->po_number,
            orderDate: $request->order_date,
            expectedDelivery: $request->expected_delivery,
            items: $request->items,
            notes: $request->notes,
            createdBy: $user->id,
        );

        $purchaseOrder = $this->purchaseOrderService->createPurchaseOrder($dto);

        return response()->json([
            'success' => true,
            'data' => new PurchaseOrderResource($purchaseOrder),
            'message' => 'Purchase order created successfully',
        ], 201);
    }

    public function receive(Request $request, string $id): JsonResponse
    {
        $request->validate([
            'received_items' => 'required|array|min:1',
            'received_items.*.item_id' => 'required|uuid|exists:purchase_order_items,id',
            'received_items.*.received_quantity' => 'required|numeric|min:0.01',
        ]);

        $user = $request->user();
        $dto = new ReceivePurchaseOrderDTO(
            purchaseOrderId: $id,
            receivedItems: $request->received_items,
            receivedBy: $user->id,
        );

        try {
            $purchaseOrder = $this->purchaseOrderService->receivePurchaseOrder($dto);

            return response()->json([
                'success' => true,
                'data' => new PurchaseOrderResource($purchaseOrder),
                'message' => 'Purchase order received successfully',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }
    }

    public function cancel(string $id): JsonResponse
    {
        try {
            $purchaseOrder = $this->purchaseOrderService->cancelPurchaseOrder($id);

            return response()->json([
                'success' => true,
                'data' => new PurchaseOrderResource($purchaseOrder),
                'message' => 'Purchase order cancelled successfully',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }
    }
}
