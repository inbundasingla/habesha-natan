<?php

declare(strict_types=1);

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ScanRestockTest extends TestCase
{
    use RefreshDatabase;

    public function test_restock_increases_stock(): void
    {
        $product = $this->createProductWithSupplier(['stock_quantity' => 10]);
        $user = $this->createEmployee();

        $response = $this->actingAs($user)->post(route('scan.restock.store', $product), [
            'quantity' => 5,
        ]);

        $response->assertSessionHas('success');
        $response->assertRedirect(route('scan.index'));
        $this->assertDatabaseHas('products', ['id' => $product->id, 'stock_quantity' => 15]);
        $this->assertDatabaseHas('transactions', [
            'product_id' => $product->id,
            'user_id' => $user->id,
            'type' => 'restock',
            'quantity' => 5,
        ]);
    }
}
