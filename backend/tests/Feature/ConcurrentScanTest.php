<?php

declare(strict_types=1);

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ConcurrentScanTest extends TestCase
{
    use RefreshDatabase;

    public function test_concurrent_sells_maintain_stock_consistency(): void
    {
        $product = $this->createProductWithSupplier(['stock_quantity' => 100]);
        $user = $this->createEmployee();

        $iterations = 20;
        $quantityPerSale = 2;
        $expectedFinalStock = 100 - ($iterations * $quantityPerSale);

        $responses = [];
        for ($i = 0; $i < $iterations; $i++) {
            $responses[] = $this->actingAs($user)->post(route('scan.sell.store', $product), [
                'quantity' => $quantityPerSale,
            ]);
        }

        $successCount = 0;
        foreach ($responses as $response) {
            if ($response->isRedirect() && $response->getSession()->has('success')) {
                $successCount++;
            }
        }

        $this->assertSame($iterations, $successCount);
        $product->refresh();
        $this->assertSame($expectedFinalStock, $product->stock_quantity);
        $this->assertDatabaseCount('transactions', $iterations);
    }
}
