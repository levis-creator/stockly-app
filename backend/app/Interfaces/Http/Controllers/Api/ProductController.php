<?php

namespace App\Interfaces\Http\Controllers\Api;

use App\Application\Product\DTOs\CreateProductDTO;
use App\Application\Product\DTOs\UpdateProductDTO;
use App\Application\Product\Services\ProductService;
use App\Http\Controllers\Controller;
use App\Interfaces\Http\Requests\CreateProductRequest;
use App\Interfaces\Http\Requests\UpdateProductRequest;
use App\Interfaces\Http\Resources\ProductResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function __construct(
        private ProductService $productService
    ) {}

    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        
        if ($user->can('view_all_data')) {
            $products = $this->productService->getAllProducts();
        } else {
            $products = $this->productService->getProductsByCompany($user->company_id);
        }

        return response()->json([
            'success' => true,
            'data' => ProductResource::collection($products),
            'message' => 'Products retrieved successfully',
        ]);
    }

    public function show(string $id): JsonResponse
    {
        $product = $this->productService->getProduct($id);

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => new ProductResource($product),
            'message' => 'Product retrieved successfully',
        ]);
    }

    public function store(CreateProductRequest $request): JsonResponse
    {
        $user = $request->user();
        
        $dto = new CreateProductDTO(
            companyId: $user->company_id,
            branchId: $user->branch_id,
            sku: $request->sku,
            barcode: $request->barcode,
            barcodeType: $request->barcode_type,
            name: $request->name,
            description: $request->description,
            unit: $request->unit,
            taxCategoryId: $request->tax_category_id,
            productCategoryId: $request->product_category_id,
            isActive: $request->is_active ?? true,
        );

        $product = $this->productService->createProduct($dto);

        return response()->json([
            'success' => true,
            'data' => new ProductResource($product),
            'message' => 'Product created successfully',
        ], 201);
    }

    public function update(UpdateProductRequest $request, string $id): JsonResponse
    {
        $dto = new UpdateProductDTO(
            sku: $request->sku,
            barcode: $request->barcode,
            barcodeType: $request->barcode_type,
            name: $request->name,
            description: $request->description,
            unit: $request->unit,
            taxCategoryId: $request->tax_category_id,
            productCategoryId: $request->product_category_id,
            isActive: $request->is_active,
        );

        $product = $this->productService->updateProduct($id, $dto);

        return response()->json([
            'success' => true,
            'data' => new ProductResource($product),
            'message' => 'Product updated successfully',
        ]);
    }

    public function destroy(string $id): JsonResponse
    {
        $deleted = $this->productService->deleteProduct($id);

        if (!$deleted) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Product deleted successfully',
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

        $products = $this->productService->searchProducts($query);

        return response()->json([
            'success' => true,
            'data' => ProductResource::collection($products),
            'message' => 'Search results retrieved successfully',
        ]);
    }

    public function findByBarcode(Request $request): JsonResponse
    {
        $barcode = $request->get('barcode');
        
        if (!$barcode) {
            return response()->json([
                'success' => false,
                'message' => 'Barcode is required',
            ], 400);
        }

        // First, search for product by barcode
        $product = $this->productService->getProductByBarcode($barcode);

        if ($product) {
            return response()->json([
                'success' => true,
                'data' => new ProductResource($product),
                'message' => 'Product found',
            ]);
        }

        // If product not found, search for variant by barcode
        $variant = $this->productService->getVariantByBarcode($barcode);

        if ($variant) {
            return response()->json([
                'success' => true,
                'data' => new \App\Interfaces\Http\Resources\VariantResource($variant),
                'message' => 'Variant found',
            ]);
        }

        // Neither product nor variant found
        return response()->json([
            'success' => false,
            'message' => 'Product or variant not found',
        ], 404);
    }
}
