<?php

namespace App\Interfaces\Http\Controllers\Api;

use App\Domain\Branch\Models\Branch;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BranchController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        
        $branches = Branch::where('company_id', $user->company_id)
            ->where('status', 'active')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $branches->map(function ($branch) {
                return [
                    'id' => $branch->id,
                    'name' => $branch->name,
                    'location' => $branch->location,
                    'status' => $branch->status,
                ];
            }),
            'message' => 'Branches retrieved successfully',
        ]);
    }
}
