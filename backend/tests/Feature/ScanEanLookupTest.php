<?php

declare(strict_types=1);

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ScanEanLookupTest extends TestCase
{
    use RefreshDatabase;

    public function test_scan_page_resolves_product_by_ean(): void
    {
        $product = $this->createProductWithSupplier(['ean' => '1234567890123']);
        $user = $this->createEmployee();

        $response = $this->actingAs($user)->get(route('scan.index', ['ean' => '1234567890123']));

        $response->assertOk();
        $response->assertViewHas('product');
        $response->assertSee($product->name);
    }

    public function test_scan_page_resolves_product_by_product_id(): void
    {
        $product = $this->createProductWithSupplier();
        $user = $this->createEmployee();

        $response = $this->actingAs($user)->get(route('scan.index', ['p' => $product->id]));

        $response->assertOk();
        $response->assertViewHas('product');
        $response->assertSee($product->name);
    }

    public function test_scan_page_shows_empty_when_product_not_found(): void
    {
        $user = $this->createEmployee();

        $response = $this->actingAs($user)->get(route('scan.index', ['ean' => '9999999999999']));

        $response->assertOk();
        $response->assertViewHas('product', null);
    }
}
