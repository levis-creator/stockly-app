<?php

namespace App\Interfaces\Http\Controllers\Api;

use App\Application\Supply\Services\SupplyService;
use App\Http\Controllers\Controller;
use App\Interfaces\Http\Resources\SupplyResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SupplyController extends Controller
{
    public function __construct(
        private SupplyService $supplyService
    ) {}

    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $supplies = $this->supplyService->getSuppliesByCompany($user->company_id);

        return response()->json([
            'success' => true,
            'data' => SupplyResource::collection($supplies),
            'message' => 'Supplies retrieved successfully',
        ]);
    }

    public function show(string $id): JsonResponse
    {
        $supply = $this->supplyService->getSupply($id);

        if (!$supply) {
            return response()->json([
                'success' => false,
                'message' => 'Supply not found',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => new SupplyResource($supply),
            'message' => 'Supply retrieved successfully',
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'unit' => 'required|string|max:50',
            'cost_price' => 'required|numeric|min:0',
            'quantity_on_hand' => 'required|numeric|min:0',
            'reorder_level' => 'required|numeric|min:0',
            'supply_category_id' => 'nullable|uuid|exists:supply_categories,id',
            'is_active' => 'boolean',
        ]);

        $user = $request->user();
        $data = array_merge($request->all(), [
            'company_id' => $user->company_id,
            'branch_id' => $user->branch_id,
        ]);

        $supply = $this->supplyService->createSupply($data);

        return response()->json([
            'success' => true,
            'data' => new SupplyResource($supply),
            'message' => 'Supply created successfully',
        ], 201);
    }

    public function update(Request $request, string $id): JsonResponse
    {
        $request->validate([
            'name' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'unit' => 'sometimes|string|max:50',
            'cost_price' => 'sometimes|numeric|min:0',
            'quantity_on_hand' => 'sometimes|numeric|min:0',
            'reorder_level' => 'sometimes|numeric|min:0',
            'supply_category_id' => 'nullable|uuid|exists:supply_categories,id',
            'is_active' => 'boolean',
        ]);

        $supply = $this->supplyService->updateSupply($id, $request->all());

        return response()->json([
            'success' => true,
            'data' => new SupplyResource($supply),
            'message' => 'Supply updated successfully',
        ]);
    }

    public function destroy(string $id): JsonResponse
    {
        $deleted = $this->supplyService->deleteSupply($id);

        if (!$deleted) {
            return response()->json([
                'success' => false,
                'message' => 'Supply not found',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Supply deleted successfully',
        ]);
    }

    public function search(Request $request): JsonResponse
    {
        $query = $request->get('q');
        
        if (!$query) {
            return response()->json([
                'success' => false,
                'message' => 'Search query is required',
            ], 400);
        }

        $supplies = $this->supplyService->searchSupplies($query);

        return response()->json([
            'success' => true,
            'data' => SupplyResource::collection($supplies),
            'message' => 'Search results retrieved successfully',
        ]);
    }
}
