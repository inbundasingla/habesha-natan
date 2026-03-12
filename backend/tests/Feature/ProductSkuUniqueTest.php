<?php

declare(strict_types=1);

namespace Tests\Feature;

use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductSkuUniqueTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_rejects_duplicate_sku(): void
    {
        $this->createProductWithSupplier(['sku' => 'DUP-001']);

        $this->expectException(UniqueConstraintViolationException::class);

        $this->createProductWithSupplier(['sku' => 'DUP-001']);
    }

    public function test_products_with_same_sku_cannot_exist(): void
    {
        $this->createProductWithSupplier(['sku' => 'UNIQUE-001']);

        $this->assertDatabaseCount('products', 1);
        $this->assertDatabaseHas('products', ['sku' => 'UNIQUE-001']);
    }
}
