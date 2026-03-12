<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Product;
use App\Models\Supplier;

class ProductImportService
{
    /**
     * @return array{created: int, updated: int, skipped: int, errors: array<int, string>}
     */
    public function importFromCsv(
        string $path,
        string $supplierName = 'Proms Beauty Supply V.O.F.',
        float $markup = 1.5,
        bool $updateExisting = false
    ): array {
        $supplier = Supplier::firstOrCreate(
            ['name' => $supplierName],
            [
                'phone' => null,
                'email' => null,
                'address' => null,
                'notes' => null,
            ]
        );

        $handle = fopen($path, 'r');
        if ($handle === false) {
            return ['created' => 0, 'updated' => 0, 'skipped' => 0, 'errors' => ['Could not open file.']];
        }

        $header = fgetcsv($handle);
        if ($header === false) {
            fclose($handle);

            return ['created' => 0, 'updated' => 0, 'skipped' => 0, 'errors' => ['Empty or invalid CSV.']];
        }

        $header = array_map(fn (?string $v): string => strtolower(trim((string) $v)), $header);
        $skuIdx = $this->findColumn($header, ['sku', 'artikelcode', 'article code']);
        $nameIdx = $this->findColumn($header, ['name', 'omschrijving', 'description']);
        $qtyIdx = $this->findColumn($header, ['quantity', 'aantal', 'qty']);
        $costIdx = $this->findColumn($header, ['cost_price', 'stukprijs', 'unit price', 'price']);
        $eanIdx = $this->findColumn($header, ['ean', 'barcode']);

        if ($skuIdx === null || $nameIdx === null || $costIdx === null) {
            fclose($handle);

            return [
                'created' => 0,
                'updated' => 0,
                'skipped' => 0,
                'errors' => ['CSV must have: sku (or artikelcode), name (or omschrijving), cost_price (or stukprijs).'],
            ];
        }

        $created = 0;
        $updated = 0;
        $skipped = 0;
        $errors = [];

        while (($row = fgetcsv($handle)) !== false) {
            $sku = trim((string) ($row[$skuIdx] ?? ''));
            $name = trim((string) ($row[$nameIdx] ?? ''));
            $quantity = $qtyIdx !== null ? (int) ($row[$qtyIdx] ?? 0) : 0;
            $costPrice = (float) str_replace([',', ' '], ['.', ''], (string) ($row[$costIdx] ?? '0'));
            $ean = $eanIdx !== null ? trim((string) ($row[$eanIdx] ?? '')) : null;

            if ($sku === '' || $name === '') {
                $skipped++;

                continue;
            }

            if ($costPrice <= 0) {
                $errors[] = "SKU {$sku}: invalid cost_price";

                continue;
            }

            $sellingPrice = round($costPrice * $markup, 2);
            $description = $ean ? "EAN: {$ean}" : null;

            $existing = Product::withTrashed()->where('sku', $sku)->first();

            if ($existing) {
                if (! $updateExisting) {
                    $skipped++;

                    continue;
                }
                $existing->update([
                    'name' => $name,
                    'ean' => $ean ?? $existing->ean,
                    'description' => $description ?? $existing->description,
                    'supplier_id' => $supplier->id,
                    'cost_price' => $costPrice,
                    'selling_price' => $sellingPrice,
                    'stock_quantity' => $existing->stock_quantity + $quantity,
                    'low_stock_threshold' => $existing->low_stock_threshold,
                ]);
                if ($existing->trashed()) {
                    $existing->restore();
                }
                $updated++;
            } else {
                Product::create([
                    'name' => $name,
                    'sku' => $sku,
                    'ean' => $ean,
                    'description' => $description,
                    'supplier_id' => $supplier->id,
                    'cost_price' => $costPrice,
                    'selling_price' => $sellingPrice,
                    'stock_quantity' => $quantity,
                    'low_stock_threshold' => 5,
                ]);
                $created++;
            }
        }

        fclose($handle);

        return ['created' => $created, 'updated' => $updated, 'skipped' => $skipped, 'errors' => $errors];
    }

    /**
     * @param  array<int, string>  $header
     * @param  array<int, string>  $aliases
     */
    private function findColumn(array $header, array $aliases): ?int
    {
        foreach ($header as $idx => $col) {
            foreach ($aliases as $alias) {
                if (str_contains($col, $alias) || str_contains($alias, $col)) {
                    return $idx;
                }
            }
        }

        return null;
    }
}
