<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Models\Import;
use Illuminate\Bus\Batch;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Log;
use Throwable;

class ImportProductsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public Import $import,
    ) {}

    public function handle(): void
    {
        $path = $this->import->file_path;

        if (! is_file($path) || ! is_readable($path)) {
            $this->import->update(['status' => Import::STATUS_FAILED, 'errors' => ['File not found or not readable.']]);

            return;
        }

        $this->import->update(['status' => Import::STATUS_PROCESSING]);

        $handle = fopen($path, 'r');
        if ($handle === false) {
            $this->import->update(['status' => Import::STATUS_FAILED, 'errors' => ['Could not open file.']]);

            return;
        }

        $header = fgetcsv($handle);
        if ($header === false) {
            fclose($handle);
            $this->import->update(['status' => Import::STATUS_FAILED, 'errors' => ['Empty or invalid CSV.']]);

            return;
        }

        $header = array_map(fn (?string $v): string => strtolower(trim((string) $v)), $header);
        $skuIdx = $this->findColumn($header, ['sku', 'artikelcode', 'article code']);
        $nameIdx = $this->findColumn($header, ['name', 'omschrijving', 'description']);
        $qtyIdx = $this->findColumn($header, ['quantity', 'aantal', 'qty']);
        $costIdx = $this->findColumn($header, ['cost_price', 'stukprijs', 'unit price', 'price']);
        $eanIdx = $this->findColumn($header, ['ean', 'barcode']);

        if ($skuIdx === null || $nameIdx === null || $costIdx === null) {
            fclose($handle);
            $this->import->update([
                'status' => Import::STATUS_FAILED,
                'errors' => ['CSV must have: sku (or artikelcode), name (or omschrijving), cost_price (or stukprijs).'],
            ]);

            return;
        }

        $chunkSize = 200;
        $allRows = [];

        while (($row = fgetcsv($handle)) !== false) {
            $sku = trim((string) ($row[$skuIdx] ?? ''));
            $name = trim((string) ($row[$nameIdx] ?? ''));
            if ($sku === '' && $name === '') {
                continue;
            }
            $allRows[] = [
                'sku' => $sku,
                'name' => $name,
                'quantity' => $qtyIdx !== null ? (int) ($row[$qtyIdx] ?? 0) : 0,
                'cost_price' => (float) str_replace([',', ' '], ['.', ''], (string) ($row[$costIdx] ?? '0')),
                'ean' => $eanIdx !== null ? trim((string) ($row[$eanIdx] ?? '')) : null,
            ];
        }

        fclose($handle);

        $this->import->update(['total_rows' => count($allRows)]);

        if ($allRows === []) {
            $this->import->update(['status' => Import::STATUS_COMPLETED]);

            return;
        }

        $chunks = array_chunk($allRows, $chunkSize);
        $jobs = array_map(fn (array $chunk) => new ImportProductsChunkJob($this->import, $chunk), $chunks);

        $importId = $this->import->id;

        Bus::batch($jobs)
            ->allowFailures()
            ->then(function (Batch $batch) use ($importId): void {
                $import = Import::find($importId);
                if ($import) {
                    $import->update(['status' => Import::STATUS_COMPLETED]);
                }
            })
            ->catch(function (Batch $batch, Throwable $e) use ($importId): void {
                Log::error('Import batch failed', ['import_id' => $importId, 'error' => $e->getMessage()]);
                $import = Import::find($importId);
                if ($import) {
                    /** @var array<int, string> $errs */
                    $errs = $import->errors ?? [];
                    $errs[] = 'Batch error: '.$e->getMessage();
                    $import->update(['status' => Import::STATUS_FAILED, 'errors' => $errs]);
                }
            })
            ->dispatch();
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
