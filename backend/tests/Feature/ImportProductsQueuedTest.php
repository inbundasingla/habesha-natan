<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Jobs\ImportProductsJob;
use App\Models\Import;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ImportProductsQueuedTest extends TestCase
{
    use RefreshDatabase;

    public function test_queued_import_creates_products(): void
    {
        $path = $this->createTestCsv(10);
        $import = Import::create([
            'file_path' => $path,
            'status' => Import::STATUS_PENDING,
            'supplier_name' => 'Test Supplier',
            'markup' => 1.5,
            'update_existing' => false,
        ]);

        $job = new ImportProductsJob($import);
        $job->handle();

        $import->refresh();
        $this->assertSame(Import::STATUS_COMPLETED, $import->status);
        $this->assertSame(10, Product::count());
    }

    public function test_queued_import_is_idempotent_with_update_existing(): void
    {
        $this->createProductWithSupplier(
            ['sku' => 'EXISTING-SKU', 'name' => 'Original Name', 'stock_quantity' => 5],
            ['name' => 'Test Supplier']
        );

        $path = $this->createTestCsv(1, ['EXISTING-SKU', 'Original Name', 10, 9.99, '']);

        $import = Import::create([
            'file_path' => $path,
            'status' => Import::STATUS_PENDING,
            'supplier_name' => 'Test Supplier',
            'markup' => 1.5,
            'update_existing' => true,
        ]);

        $job = new ImportProductsJob($import);
        $job->handle();

        $product = Product::where('sku', 'EXISTING-SKU')->first();
        $this->assertNotNull($product);
        $this->assertSame(15, $product->stock_quantity);
        $this->assertSame(1, Product::where('sku', 'EXISTING-SKU')->count());
    }
}
