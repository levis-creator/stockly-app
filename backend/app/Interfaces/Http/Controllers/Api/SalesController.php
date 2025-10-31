<?php

namespace App\Interfaces\Http\Controllers\Api;

use App\Application\Sales\DTOs\CreateSaleDTO;
use App\Application\Sales\Services\SalesService;
use App\Http\Controllers\Controller;
use App\Interfaces\Http\Requests\CreateSaleRequest;
use App\Interfaces\Http\Resources\SaleResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SalesController extends Controller
{
    public function __construct(
        private SalesService $salesService
    ) {}

    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        
        if ($user->can('view_all_data')) {
            $sales = $this->salesService->getAllSales();
        } else {
            $sales = $this->salesService->getSalesByCompany($user->company_id);
        }

        return response()->json([
            'success' => true,
            'data' => SaleResource::collection($sales),
            'message' => 'Sales retrieved successfully',
        ]);
    }

    public function show(string $id): JsonResponse
    {
        $sale = $this->salesService->getSale($id);

        if (!$sale) {
            return response()->json([
                'success' => false,
                'message' => 'Sale not found',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => new SaleResource($sale),
            'message' => 'Sale retrieved successfully',
        ]);
    }

    public function store(CreateSaleRequest $request): JsonResponse
    {
        $user = $request->user();
        
        $dto = new CreateSaleDTO(
            companyId: $user->company_id,
            branchId: $user->branch_id,
            userId: $user->id,
            items: $request->items,
            discount: $request->discount ?? 0,
            taxAmount: $request->tax_amount ?? 0,
            status: $request->status ?? 'completed',
        );

        $sale = $this->salesService->createSale($dto);

        return response()->json([
            'success' => true,
            'data' => new SaleResource($sale),
            'message' => 'Sale created successfully',
        ], 201);
    }

    public function cancel(string $id): JsonResponse
    {
        $sale = $this->salesService->cancelSale($id);

        if (!$sale) {
            return response()->json([
                'success' => false,
                'message' => 'Sale not found',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => new SaleResource($sale),
            'message' => 'Sale cancelled successfully',
        ]);
    }

    public function getSalesByDateRange(Request $request): JsonResponse
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
        ]);

        $user = $request->user();
        
        if ($user->can('view_all_data')) {
            $sales = $this->salesService->getSalesByDateRangeAll(
                $request->start_date,
                $request->end_date
            );
        } else {
            $sales = $this->salesService->getSalesByDateRange(
                $user->company_id,
                $request->start_date,
                $request->end_date
            );
        }

        return response()->json([
            'success' => true,
            'data' => SaleResource::collection($sales),
            'message' => 'Sales retrieved successfully',
        ]);
    }
}
