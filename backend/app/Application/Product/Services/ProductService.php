<?php

namespace App\Application\Product\Services;

use App\Application\Product\DTOs\CreateProductDTO;
use App\Application\Product\DTOs\UpdateProductDTO;
use App\Domain\Product\Models\Product;
use App\Domain\Product\Repositories\ProductRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class ProductService
{
    public function __construct(
        private ProductRepositoryInterface $productRepository
    ) {}

    public function createProduct(CreateProductDTO $dto): Product
    {
        return $this->productRepository->create($dto->toArray());
    }

    public function updateProduct(string $id, UpdateProductDTO $dto): Product
    {
        return $this->productRepository->update($id, $dto->toArray());
    }

    public function getProduct(string $id): ?Product
    {
        return $this->productRepository->findById($id);
    }

    public function getAllProducts(): Collection
    {
        return $this->productRepository->findAll();
    }

    public function getProductsByCompany(string $companyId): Collection
    {
        return $this->productRepository->findByCompany($companyId);
    }

    public function getProductsByBranch(string $branchId): Collection
    {
        return $this->productRepository->findByBranch($branchId);
    }

    public function searchProducts(string $query): Collection
    {
        return $this->productRepository->search($query);
    }

    public function getProductBySku(string $sku): ?Product
    {
        return $this->productRepository->findBySku($sku);
    }

    public function getProductByBarcode(string $barcode): ?Product
    {
        return $this->productRepository->findByBarcode($barcode);
    }

    public function getVariantByBarcode(string $barcode): ?\App\Domain\Product\Models\ProductVariant
    {
        if (method_exists($this->productRepository, 'findVariantByBarcode')) {
            return $this->productRepository->findVariantByBarcode($barcode);
        }
        return null;
    }

    public function deleteProduct(string $id): bool
    {
        return $this->productRepository->delete($id);
    }

    public function getLowStockProducts(string $companyId, float $threshold = 10): Collection
    {
        return $this->productRepository->getLowStockProducts($companyId, $threshold);
    }
}
