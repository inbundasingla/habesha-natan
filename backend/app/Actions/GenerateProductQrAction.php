<?php

declare(strict_types=1);

namespace App\Actions;

use App\Models\Product;
use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Writer\PngWriter;
use Endroid\QrCode\Writer\SvgWriter;

final readonly class GenerateProductQrAction
{
    /**
     * Generate QR code bytes for a product.
     * Payload is the scan sell URL for the product.
     * PNG uses GD (no Imagick required); SVG is vector.
     *
     * @return string Binary content (PNG or SVG)
     */
    public function execute(Product $product, string $format = 'png', int $size = 300): string
    {
        $url = route('scan.sell', $product);

        $writer = $format === 'svg' ? new SvgWriter : new PngWriter;

        $result = Builder::create()
            ->writer($writer)
            ->data($url)
            ->size($size)
            ->build();

        return $result->getString();
    }
}
