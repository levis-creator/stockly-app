<?php

namespace App\Interfaces\Http\Controllers\Api;

use App\Application\Analytics\Services\ProfitAnalyticsService;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProfitAnalyticsController extends Controller
{
    public function __construct(
        private ProfitAnalyticsService $profitAnalyticsService
    ) {}

    public function summary(Request $request): JsonResponse
    {
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');

        $summary = $this->profitAnalyticsService->getProfitSummary($startDate, $endDate);

        return response()->json([
            'success' => true,
            'data' => $summary,
            'message' => 'Profit summary retrieved successfully',
        ]);
    }

    public function trends(Request $request): JsonResponse
    {
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');
        $groupBy = $request->get('group_by', 'day');

        $trends = $this->profitAnalyticsService->getProfitTrends($startDate, $endDate, $groupBy);

        return response()->json([
            'success' => true,
            'data' => $trends,
            'message' => 'Profit trends retrieved successfully',
        ]);
    }

    public function topProducts(Request $request): JsonResponse
    {
        $limit = $request->get('limit', 10);
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');

        $topProducts = $this->profitAnalyticsService->getTopProfitableProducts($limit, $startDate, $endDate);

        return response()->json([
            'success' => true,
            'data' => $topProducts,
            'message' => 'Top profitable products retrieved successfully',
        ]);
    }

    public function lowMarginProducts(Request $request): JsonResponse
    {
        $threshold = $request->get('threshold', 10.0);
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');

        $lowMarginProducts = $this->profitAnalyticsService->getLowMarginProducts($threshold, $startDate, $endDate);

        return response()->json([
            'success' => true,
            'data' => $lowMarginProducts,
            'message' => 'Low margin products retrieved successfully',
        ]);
    }

    public function productProfitability(Request $request, string $productId): JsonResponse
    {
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');

        $profitability = $this->profitAnalyticsService->getProductProfitability($productId, $startDate, $endDate);

        return response()->json([
            'success' => true,
            'data' => $profitability,
            'message' => 'Product profitability retrieved successfully',
        ]);
    }

    public function branchProfitability(Request $request, string $branchId): JsonResponse
    {
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');

        $profitability = $this->profitAnalyticsService->getBranchProfitability($branchId, $startDate, $endDate);

        return response()->json([
            'success' => true,
            'data' => $profitability,
            'message' => 'Branch profitability retrieved successfully',
        ]);
    }
}
