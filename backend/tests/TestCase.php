<?php

declare(strict_types=1);

namespace Tests;

use App\Models\Product;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    /**
     * Create a product with its supplier.
     *
     * @param  array<string, mixed>  $productOverrides
     * @param  array<string, mixed>  $supplierOverrides
     */
    protected function createProductWithSupplier(
        array $productOverrides = [],
        array $supplierOverrides = []
    ): Product {
        $supplier = Supplier::factory()->create($supplierOverrides);

        return Product::factory()->create(array_merge(
            ['supplier_id' => $supplier->id],
            $productOverrides
        ));
    }

    protected function createAdmin(): User
    {
        return User::factory()->create(['role' => User::ROLE_ADMIN]);
    }

    protected function createEmployee(): User
    {
        return User::factory()->create(['role' => User::ROLE_EMPLOYEE]);
    }

    /**
     * Create a temporary CSV file for import tests.
     *
     * @param  array<int, string|int|float>|null  $firstRow  Override first data row.
     */
    protected function createTestCsv(int $rows, ?array $firstRow = null): string
    {
        $path = sys_get_temp_dir().'/import-test-'.uniqid().'.csv';
        $handle = fopen($path, 'w');
        if ($handle === false) {
            $this->fail('Could not create temp CSV file');
        }

        fputcsv($handle, ['sku', 'name', 'quantity', 'cost_price', 'ean']);

        for ($i = 0; $i < $rows; $i++) {
            if ($i === 0 && $firstRow !== null) {
                fputcsv($handle, $firstRow);
            } else {
                fputcsv($handle, ["SKU-{$i}", "Product {$i}", 1, 9.99, '']);
            }
        }

        fclose($handle);

        return $path;
    }
}
