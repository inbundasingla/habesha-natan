<?php

declare(strict_types=1);

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductQrDownloadTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_download_product_qr_as_svg(): void
    {
        $admin = $this->createAdmin();
        $product = $this->createProductWithSupplier();

        $response = $this->actingAs($admin)->get(route('admin.product.qr.download', $product).'?format=svg');

        $response->assertOk();
        $response->assertHeader('Content-Type', 'image/svg+xml');
        $response->assertHeader('Content-Disposition', "attachment; filename=\"product-{$product->sku}-qr.svg\"");
    }

    public function test_admin_can_download_product_qr_as_png(): void
    {
        $admin = $this->createAdmin();
        $product = $this->createProductWithSupplier();

        $response = $this->actingAs($admin)->get(route('admin.product.qr.download', $product));

        $response->assertOk();
        $response->assertHeader('Content-Type', 'image/png');
        $response->assertHeader('Content-Disposition', "attachment; filename=\"product-{$product->sku}-qr.png\"");
    }
}
