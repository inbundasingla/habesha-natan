<?php

declare(strict_types=1);

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExportTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_export_products_csv(): void
    {
        $product = $this->createProductWithSupplier(['name' => 'Test Product', 'sku' => 'EXP-001']);
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin)->get(route('admin.export.products'));

        $response->assertOk();
        $this->assertStringContainsString('text/csv', $response->headers->get('Content-Type') ?? '');
        $this->assertStringContainsString('attachment', $response->headers->get('Content-Disposition') ?? '');
        $content = $response->streamedContent();
        $this->assertStringContainsString('Test Product', $content);
        $this->assertStringContainsString('EXP-001', $content);
    }

    public function test_admin_can_export_transactions_csv(): void
    {
        $product = $this->createProductWithSupplier();
        $user = $this->createEmployee();
        $this->actingAs($user)->post(route('scan.sell.store', $product), ['quantity' => 1]);

        $admin = $this->createAdmin();
        $response = $this->actingAs($admin)->get(route('admin.export.transactions'));

        $response->assertOk();
        $this->assertStringContainsString('text/csv', $response->headers->get('Content-Type') ?? '');
        $content = $response->streamedContent();
        $this->assertStringContainsString('sale', $content);
    }

    public function test_employee_cannot_export_products(): void
    {
        $employee = $this->createEmployee();

        $response = $this->actingAs($employee)->get(route('admin.export.products'));

        $response->assertRedirect();
    }
}
