<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Jobs\ImportProductsJob;
use App\Models\Import;
use App\Services\ProductImportService;
use Illuminate\Console\Command;

class ImportProductsCommand extends Command
{
    protected $signature = 'products:import
        {file : Path to the CSV file}
        {--supplier=Proms Beauty Supply V.O.F. : Supplier name (created if not exists)}
        {--markup=1.5 : Selling price = cost_price × markup}
        {--update : Update existing products by SKU (default: skip)}
        {--queue : Process in background (for large files 500+ rows)}';

    protected $description = 'Import products from a CSV file (sku, name, quantity, cost_price, ean)';

    public function handle(ProductImportService $import): int
    {
        $path = $this->argument('file');

        if (! is_file($path) || ! is_readable($path)) {
            $this->error("File not found or not readable: {$path}");

            return self::FAILURE;
        }

        if ($this->option('queue')) {
            $importRecord = Import::create([
                'file_path' => realpath($path),
                'status' => Import::STATUS_PENDING,
                'supplier_name' => (string) $this->option('supplier'),
                'markup' => (float) $this->option('markup'),
                'update_existing' => $this->option('update'),
            ]);

            ImportProductsJob::dispatch($importRecord);
            $this->info("Import queued. Import ID: {$importRecord->id}. Run queue:work to process.");

            return self::SUCCESS;
        }

        $result = $import->importFromCsv(
            $path,
            (string) $this->option('supplier'),
            (float) $this->option('markup'),
            $this->option('update')
        );

        if ($result['errors'] !== [] && $result['created'] === 0 && $result['updated'] === 0) {
            $this->error(implode("\n", $result['errors']));

            return self::FAILURE;
        }

        $this->info("Created: {$result['created']} | Updated: {$result['updated']} | Skipped: {$result['skipped']}");
        if ($result['errors'] !== []) {
            $this->warn('Errors: '.implode('; ', array_slice($result['errors'], 0, 5)));
            if (count($result['errors']) > 5) {
                $this->warn('... and '.(count($result['errors']) - 5).' more.');
            }
        }

        return self::SUCCESS;
    }
}
