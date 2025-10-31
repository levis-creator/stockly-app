<?php

namespace App\Interfaces\Http\Controllers\Api;

use App\Application\Product\Services\ProductService;
use App\Domain\Product\Models\Product;
use App\Domain\Product\Models\ProductImage;
use App\Http\Controllers\Controller;
use App\Infrastructure\Storage\ImageStorageService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductImageController extends Controller
{
    public function __construct(
        private ProductService $productService,
        private ImageStorageService $imageStorageService
    ) {}

    public function store(Request $request, string $productId): JsonResponse
    {
        $request->validate([
            'images' => 'required|array|max:5',
            'images.*' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $product = $this->productService->getProduct($productId);
        
        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found',
            ], 404);
        }

        $uploadedImages = [];

        foreach ($request->file('images') as $index => $file) {
            $path = $this->imageStorageService->storeProductImage(
                $file,
                $product->company_id,
                $productId
            );

            $isMain = $index === 0 && $product->images()->count() === 0;

            $image = ProductImage::create([
                'product_id' => $productId,
                'url' => $path,
                'is_main' => $isMain,
            ]);

            $uploadedImages[] = [
                'id' => $image->id,
                'url' => $this->imageStorageService->getImageUrl($path),
                'is_main' => $isMain,
            ];
        }

        return response()->json([
            'success' => true,
            'data' => $uploadedImages,
            'message' => 'Images uploaded successfully',
        ], 201);
    }

    public function destroy(string $productId, string $imageId): JsonResponse
    {
        $image = ProductImage::where('product_id', $productId)
            ->where('id', $imageId)
            ->first();

        if (!$image) {
            return response()->json([
                'success' => false,
                'message' => 'Image not found',
            ], 404);
        }

        $this->imageStorageService->deleteImage($image->url);
        $image->delete();

        return response()->json([
            'success' => true,
            'message' => 'Image deleted successfully',
        ]);
    }

    public function setMain(string $productId, string $imageId): JsonResponse
    {
        $image = ProductImage::where('product_id', $productId)
            ->where('id', $imageId)
            ->first();

        if (!$image) {
            return response()->json([
                'success' => false,
                'message' => 'Image not found',
            ], 404);
        }

        // Remove main flag from all other images
        ProductImage::where('product_id', $productId)
            ->update(['is_main' => false]);

        // Set this image as main
        $image->update(['is_main' => true]);

        return response()->json([
            'success' => true,
            'message' => 'Main image updated successfully',
        ]);
    }
}
