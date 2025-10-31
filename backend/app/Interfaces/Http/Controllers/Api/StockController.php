<?php

namespace App\Interfaces\Http\Controllers\Api;

use App\Application\Stock\Services\StockService;
use App\Http\Controllers\Controller;
use App\Interfaces\Http\Requests\AdjustStockRequest;
use App\Interfaces\Http\Resources\StockMovementResource;
use App\Interfaces\Http\Resources\StockResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class StockController extends Controller
{
    public function __construct(
        private StockService $stockService
    ) {}

    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $branchId = $request->get('branch_id');
        $productId = $request->get('product_id');

        // If both filters provided, get specific stock
        if ($branchId && $productId) {
            $stock = $this->stockService->getBranchStock($branchId, $productId);
            
            if (!$stock) {
                return response()->json([
                    'success' => false,
                    'message' => 'Stock not found',
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => new StockResource($stock->load(['product', 'branch'])),
                'message' => 'Stock retrieved successfully',
            ]);
        }

        // Filter by branch
        if ($branchId) {
            $stock = $this->stockService->getStockByBranch($branchId);
            return response()->json([
                'success' => true,
                'data' => StockResource::collection($stock),
                'message' => 'Stock retrieved successfully',
            ]);
        }

        // Filter by product
        if ($productId) {
            $stock = $this->stockService->getStockByProduct($productId);
            return response()->json([
                'success' => true,
                'data' => StockResource::collection($stock),
                'message' => 'Stock retrieved successfully',
            ]);
        }

        // Get low stock items as default if no filter provided
        // This makes sense for mobile app home screen
        $stock = $this->stockService->getLowStockItems(
            $user->company_id,
            $request->get('threshold', 10)
        );

        return response()->json([
            'success' => true,
            'data' => StockResource::collection($stock->load(['product', 'branch'])),
            'message' => 'Stock retrieved successfully',
        ]);
    }

    public function movements(Request $request): JsonResponse
    {
        $user = $request->user();
        $productId = $request->get('product_id');
        $branchId = $request->get('branch_id', $user->branch_id);

        // Respect company scoping
        $movements = $this->stockService->getStockMovements($productId, $branchId);

        return response()->json([
            'success' => true,
            'data' => StockMovementResource::collection($movements),
            'message' => 'Stock movements retrieved successfully',
        ]);
    }

    public function lowStock(Request $request): JsonResponse
    {
        $user = $request->user();
        $threshold = (float) $request->get('threshold', 10);

        $lowStockItems = $this->stockService->getLowStockItems(
            $user->company_id,
            $threshold
        );

        return response()->json([
            'success' => true,
            'data' => StockResource::collection($lowStockItems->load(['product', 'branch'])),
            'message' => 'Low stock items retrieved successfully',
        ]);
    }

    public function adjust(AdjustStockRequest $request): JsonResponse
    {
        $user = $request->user();
        
        // Verify branch access permissions
        if ($user->branch_id && $request->branch_id !== $user->branch_id) {
            // User is assigned to a branch, but requesting different branch
            // Allow if user has permission to adjust stock across branches
            if (!$user->can('view_company_data')) {
                return response()->json([
                    'success' => false,
                    'message' => 'You can only adjust stock for your assigned branch',
                ], 403);
            }
        }

        $movement = $this->stockService->adjustStock(
            $request->branch_id,
            $request->product_id,
            $request->quantity,
            $request->type
        );

        return response()->json([
            'success' => true,
            'data' => new StockMovementResource($movement->load(['product', 'branch', 'user'])),
            'message' => 'Stock adjusted successfully',
        ], 201);
    }
}

