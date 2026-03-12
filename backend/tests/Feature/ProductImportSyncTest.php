<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Product;
use App\Services\ProductImportService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductImportSyncTest extends TestCase
{
    use RefreshDatabase;

    public function test_sync_import_creates_products(): void
    {
        $path = $this->createTestCsv(5);
        $service = app(ProductImportService::class);

        $result = $service->importFromCsv($path, 'Test Supplier', 1.5, false);

        $this->assertSame(5, $result['created']);
        $this->assertSame(0, $result['updated']);
        $this->assertSame(5, Product::count());
    }

    public function test_sync_import_updates_existing_when_update_enabled(): void
    {
        $this->createProductWithSupplier(
            ['sku' => 'EXISTING', 'name' => 'Original', 'stock_quantity' => 5],
            ['name' => 'Test Supplier']
        );
        $path = $this->createTestCsv(1, ['EXISTING', 'Updated Name', 10, 12.99, '']);
        $service = app(ProductImportService::class);

        $result = $service->importFromCsv($path, 'Test Supplier', 1.5, true);

        $this->assertSame(0, $result['created']);
        $this->assertSame(1, $result['updated']);
        $product = Product::where('sku', 'EXISTING')->first();
        $this->assertSame('Updated Name', $product->name);
        $this->assertSame(15, $product->stock_quantity);
    }

    public function test_sync_import_skips_existing_when_update_disabled(): void
    {
        $this->createProductWithSupplier(
            ['sku' => 'EXISTING', 'stock_quantity' => 5],
            ['name' => 'Test Supplier']
        );
        $path = $this->createTestCsv(1, ['EXISTING', 'Updated Name', 10, 12.99, '']);
        $service = app(ProductImportService::class);

        $result = $service->importFromCsv($path, 'Test Supplier', 1.5, false);

        $this->assertSame(0, $result['created']);
        $this->assertSame(1, $result['skipped']);
        $product = Product::where('sku', 'EXISTING')->first();
        $this->assertSame(5, $product->stock_quantity);
    }

    public function test_sync_import_returns_errors_for_invalid_csv(): void
    {
        $path = sys_get_temp_dir().'/empty-'.uniqid().'.csv';
        file_put_contents($path, '');
        $service = app(ProductImportService::class);

        $result = $service->importFromCsv($path, 'Test Supplier', 1.5, false);

        $this->assertNotEmpty($result['errors']);
        $this->assertSame(0, $result['created']);
    }
}
