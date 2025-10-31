<?php

namespace App\Infrastructure\Storage;

use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\Storage;

class BarcodeService
{
    public function generateQrCode(string $data, int $size = 200): string
    {
        $filename = 'qr_' . uniqid() . '.svg';
        $path = "barcodes/{$filename}";

        $qrCode = QrCode::size($size)
            ->format('svg')
            ->generate($data);

        Storage::disk('public')->put($path, $qrCode);

        return $path;
    }

    public function generateBarcodeImage(string $data, string $type = 'Code128', int $width = 200, int $height = 100): string
    {
        $filename = 'barcode_' . uniqid() . '.png';
        $path = "barcodes/{$filename}";

        // For now, we'll create a simple text-based barcode representation
        // In a real implementation, you would use a barcode generation library
        $barcodeData = "Barcode: {$data} (Type: {$type})";
        
        Storage::disk('public')->put($path, $barcodeData);

        return $path;
    }

    public function getBarcodeUrl(string $path): string
    {
        return Storage::disk('public')->url($path);
    }

    public function deleteBarcode(string $path): bool
    {
        return Storage::disk('public')->delete($path);
    }

    public function generateProductBarcode(string $productId, string $sku): string
    {
        $data = "PROD:{$productId}:{$sku}";
        return $this->generateQrCode($data);
    }
}
