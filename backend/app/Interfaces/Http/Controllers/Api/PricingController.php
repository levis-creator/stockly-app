<?php

namespace App\Interfaces\Http\Controllers\Api;

use App\Application\Product\Services\PricingService;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PricingController extends Controller
{
    public function __construct(
        private PricingService $pricingService
    ) {}

    public function getPrice(Request $request): JsonResponse
    {
        $request->validate([
            'product_id' => 'required|uuid|exists:products,id',
            'branch_id' => 'nullable|uuid|exists:branches,id',
            'quantity' => 'required|numeric|min:0.01',
            'tier_id' => 'nullable|uuid|exists:price_tiers,id',
        ]);

        try {
            $pricing = $this->pricingService->getApplicablePrice(
                $request->product_id,
                $request->branch_id,
                $request->quantity,
                $request->tier_id
            );

            return response()->json([
                'success' => true,
                'data' => $pricing,
                'message' => 'Price calculated successfully',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }
    }

    public function getAvailableTiers(Request $request): JsonResponse
    {
        $request->validate([
            'product_id' => 'required|uuid|exists:products,id',
            'branch_id' => 'nullable|uuid|exists:branches,id',
            'quantity' => 'required|numeric|min:0.01',
        ]);

        $tiers = $this->pricingService->getAvailableTiers(
            $request->product_id,
            $request->branch_id,
            $request->quantity
        );

        return response()->json([
            'success' => true,
            'data' => $tiers,
            'message' => 'Available price tiers retrieved successfully',
        ]);
    }

    public function calculateProfit(Request $request): JsonResponse
    {
        $request->validate([
            'selling_price' => 'required|numeric|min:0',
            'cost_price' => 'required|numeric|min:0',
            'quantity' => 'required|numeric|min:0.01',
        ]);

        $profit = $this->pricingService->calculateProfit(
            $request->selling_price,
            $request->cost_price,
            $request->quantity
        );

        return response()->json([
            'success' => true,
            'data' => $profit,
            'message' => 'Profit calculated successfully',
        ]);
    }
}
