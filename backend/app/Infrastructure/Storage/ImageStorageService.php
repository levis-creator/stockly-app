<?php

namespace App\Infrastructure\Storage;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class ImageStorageService
{
    private ImageManager $imageManager;

    public function __construct()
    {
        $this->imageManager = new ImageManager(new Driver());
    }

    public function storeProductImage(UploadedFile $file, string $companyId, string $productId): string
    {
        $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
        $path = "images/{$companyId}/products/{$productId}/{$filename}";

        // Process and resize image
        $image = $this->imageManager->read($file->getPathname());
        $image->resize(800, 800, function ($constraint) {
            $constraint->aspectRatio();
            $constraint->upsize();
        });

        // Store the processed image
        Storage::disk('public')->put($path, $image->encode());

        return $path;
    }

    public function storeCompanyLogo(UploadedFile $file, string $companyId): string
    {
        $filename = 'logo_' . time() . '.' . $file->getClientOriginalExtension();
        $path = "images/{$companyId}/logo/{$filename}";

        // Process and resize logo
        $image = $this->imageManager->read($file->getPathname());
        $image->resize(300, 300, function ($constraint) {
            $constraint->aspectRatio();
            $constraint->upsize();
        });

        // Store the processed image
        Storage::disk('public')->put($path, $image->encode());

        return $path;
    }

    public function deleteImage(string $path): bool
    {
        return Storage::disk('public')->delete($path);
    }

    public function getImageUrl(string $path): string
    {
        return Storage::disk('public')->url($path);
    }

    public function getImagePath(string $url): string
    {
        return str_replace(Storage::disk('public')->url(''), '', $url);
    }

    /**
     * Store and process an image with specific options
     *
     * @param UploadedFile $file
     * @param string $filename
     * @param array $options Optional processing options: width, height, fit, quality
     * @return string The stored file path
     */
    public function storeAndProcessImage(UploadedFile $file, string $filename, array $options = []): string
    {
        $width = $options['width'] ?? 800;
        $height = $options['height'] ?? 800;
        $fit = $options['fit'] ?? 'contain'; // 'contain' or 'crop'

        // Process and resize image
        $image = $this->imageManager->read($file->getPathname());
        
        if ($fit === 'crop') {
            // For cropping, resize maintaining aspect ratio first, then crop
            $image->resize($width, $height, function ($constraint) {
                $constraint->aspectRatio();
            });
            $image->cover($width, $height);
        } else {
            // For containing, resize maintaining aspect ratio
            $image->resize($width, $height, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            });
        }

        // Store the processed image
        Storage::disk('public')->put($filename, $image->encode());

        return $filename;
    }
}
