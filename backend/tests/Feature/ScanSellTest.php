<?php

declare(strict_types=1);

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ScanSellTest extends TestCase
{
    use RefreshDatabase;

    public function test_sell_rejects_quantity_greater_than_stock(): void
    {
        $product = $this->createProductWithSupplier(['stock_quantity' => 5]);
        $user = $this->createEmployee();

        $response = $this->actingAs($user)->post(route('scan.sell.store', $product), [
            'quantity' => 10,
        ]);

        $response->assertSessionHasErrors('quantity');
        $response->assertRedirect();
        $this->assertDatabaseHas('products', ['id' => $product->id, 'stock_quantity' => 5]);
    }

    public function test_sell_succeeds_when_quantity_equals_stock(): void
    {
        $product = $this->createProductWithSupplier(['stock_quantity' => 3]);
        $user = $this->createEmployee();

        $response = $this->actingAs($user)->post(route('scan.sell.store', $product), [
            'quantity' => 3,
        ]);

        $response->assertSessionHas('success');
        $response->assertRedirect(route('scan.index'));
        $this->assertDatabaseHas('products', ['id' => $product->id, 'stock_quantity' => 0]);
        $this->assertDatabaseHas('transactions', [
            'product_id' => $product->id,
            'user_id' => $user->id,
            'type' => 'sale',
            'quantity' => 3,
        ]);
    }

    public function test_admin_can_override_sale_exceeding_stock_as_adjustment(): void
    {
        $product = $this->createProductWithSupplier(['stock_quantity' => 5]);
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin)->post(route('scan.sell.store', $product), [
            'quantity' => 10,
        ]);

        $response->assertSessionHas('success');
        $response->assertRedirect(route('scan.index'));
        $this->assertDatabaseHas('products', ['id' => $product->id, 'stock_quantity' => -5]);
        $this->assertDatabaseHas('transactions', [
            'product_id' => $product->id,
            'user_id' => $admin->id,
            'type' => 'adjustment',
            'quantity' => 10,
        ]);
    }
}
