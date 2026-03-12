<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Actions\GenerateProductQrAction;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Response as ResponseFacade;

class ProductQrController extends Controller
{
    public function __construct(
        private readonly GenerateProductQrAction $generateQr,
    ) {}

    public function download(Request $request, Product $product): Response
    {
        $format = $request->query('format', 'png');
        $format = in_array($format, ['png', 'svg'], true) ? $format : 'png';

        $content = $this->generateQr->execute($product, $format);
        $mimeType = $format === 'svg' ? 'image/svg+xml' : 'image/png';
        $filename = "product-{$product->sku}-qr.{$format}";

        return ResponseFacade::make($content, 200, [
            'Content-Type' => $mimeType,
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }
}
