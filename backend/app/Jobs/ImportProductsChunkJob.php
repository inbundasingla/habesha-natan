<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Models\Import;
use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Bus\Batchable;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ImportProductsChunkJob implements ShouldQueue
{
    use Batchable, Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * @param  array<int, array{sku: string, name: string, quantity: int, cost_price: float, ean: ?string}>  $rows
     */
    public function __construct(
        public Import $import,
        public array $rows,
    ) {}

    public function handle(): void
    {
        if ($this->batch()?->cancelled()) {
            return;
        }

        $supplier = Supplier::firstOrCreate(
            ['name' => $this->import->supplier_name ?? 'Proms Beauty Supply V.O.F.'],
            ['phone' => null, 'email' => null, 'address' => null, 'notes' => null]
        );

        $created = 0;
        $updated = 0;
        $skipped = 0;
        $errors = [];

        foreach ($this->rows as $row) {
            $sku = trim($row['sku']);
            $name = trim($row['name']);
            $quantity = (int) $row['quantity'];
            $costPrice = (float) $row['cost_price'];
            $ean = ! empty($row['ean']) ? trim((string) $row['ean']) : null;

            if ($sku === '' || $name === '') {
                $skipped++;

                continue;
            }

            if ($costPrice <= 0) {
                $errors[] = "SKU {$sku}: invalid cost_price";

                continue;
            }

            $sellingPrice = round($costPrice * $this->import->markup, 2);

            $existing = Product::withTrashed()->where('sku', $sku)->first();

            if ($existing) {
                if (! $this->import->update_existing) {
                    $skipped++;

                    continue;
                }
                $existing->update([
                    'name' => $name,
                    'ean' => $ean ?? $existing->ean,
                    'description' => $ean ? "EAN: {$ean}" : $existing->description,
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
                    'description' => $ean ? "EAN: {$ean}" : null,
                    'supplier_id' => $supplier->id,
                    'cost_price' => $costPrice,
                    'selling_price' => $sellingPrice,
                    'stock_quantity' => $quantity,
                    'low_stock_threshold' => 5,
                ]);
                $created++;
            }
        }

        $this->import->increment('processed_rows', count($this->rows));
        $this->import->increment('created_count', $created);
        $this->import->increment('updated_count', $updated);
        $this->import->increment('skipped_count', $skipped);

        if ($errors !== []) {
            /** @var array<int, string> $existing */
            $existing = $this->import->errors ?? [];
            $this->import->update(['errors' => array_merge($existing, $errors)]);
        }
    }
}
