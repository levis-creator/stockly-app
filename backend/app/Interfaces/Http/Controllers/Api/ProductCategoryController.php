<?php

namespace App\Interfaces\Http\Controllers\Api;

use App\Domain\Product\Models\ProductCategory;
use App\Http\Controllers\Controller;
use App\Interfaces\Http\Resources\ProductCategoryResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductCategoryController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        $query = ProductCategory::query();
        if ($user->can('view_all_data')) {
            // show all
        } elseif ($user->can('view_company_data')) {
            $query->where('company_id', $user->company_id);
        } else {
            $query->where('company_id', $user->company_id)
                  ->where(function($q) use ($user) {
                      if ($user->branch_id) {
                          $q->where('branch_id', $user->branch_id);
                      }
                  });
        }

        $categories = $query->latest()->get();

        return response()->json([
            'success' => true,
            'data' => ProductCategoryResource::collection($categories),
            'message' => 'Product categories retrieved successfully',
        ]);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $category = ProductCategory::find($id);
        if (!$category) {
            return response()->json([
                'success' => false,
                'message' => 'Product category not found',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => new ProductCategoryResource($category),
            'message' => 'Product category retrieved successfully',
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $user = $request->user();
        $category = ProductCategory::create([
            'company_id' => $user->company_id,
            'branch_id' => $user->branch_id,
            'name' => $request->name,
            'description' => $request->description,
        ]);

        return response()->json([
            'success' => true,
            'data' => new ProductCategoryResource($category),
            'message' => 'Product category created successfully',
        ], 201);
    }

    public function update(Request $request, string $id): JsonResponse
    {
        $request->validate([
            'name' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
        ]);

        $category = ProductCategory::findOrFail($id);
        $category->fill($request->only(['name', 'description']));
        $category->save();

        return response()->json([
            'success' => true,
            'data' => new ProductCategoryResource($category),
            'message' => 'Product category updated successfully',
        ]);
    }

    public function destroy(string $id): JsonResponse
    {
        $category = ProductCategory::find($id);
        if (!$category) {
            return response()->json([
                'success' => false,
                'message' => 'Product category not found',
            ], 404);
        }

        $category->delete();

        return response()->json([
            'success' => true,
            'message' => 'Product category deleted successfully',
        ]);
    }
}


