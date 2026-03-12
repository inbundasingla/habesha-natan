<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\Product;
use Illuminate\Console\Command;

class BackfillProductEanCommand extends Command
{
    protected $signature = 'products:backfill-ean
        {--dry-run : Show what would be updated without making changes}
        {--clean-description : Remove "EAN: xxx" from description after backfill}';

    protected $description = 'Backfill product EAN from description (e.g. "EAN: 1234567890123")';

    public function handle(): int
    {
        $dryRun = $this->option('dry-run');
        $cleanDescription = $this->option('clean-description');

        $products = Product::withTrashed()
            ->whereNotNull('description')
            ->where('description', '!=', '')
            ->get();

        $updated = 0;

        foreach ($products as $product) {
            $ean = $this->extractEanFromDescription($product->description);
            if ($ean === null) {
                continue;
            }

            if ($product->ean === $ean && ! $cleanDescription) {
                continue;
            }

            if ($dryRun) {
                $this->line("Would update product #{$product->id} ({$product->sku}): ean={$ean}");
                $updated++;

                continue;
            }

            $data = ['ean' => $ean];
            if ($cleanDescription) {
                $data['description'] = $this->removeEanFromDescription($product->description);
            }

            $product->update($data);
            $updated++;
        }

        if ($dryRun) {
            $this->info("Dry run: would update {$updated} product(s). Run without --dry-run to apply.");
        } else {
            $this->info("Updated {$updated} product(s).");
        }

        return self::SUCCESS;
    }

    private function extractEanFromDescription(?string $description): ?string
    {
        if ($description === null || $description === '') {
            return null;
        }

        if (preg_match('/EAN:\s*(\d{8,14})\b/i', $description, $m)) {
            return $m[1];
        }

        return null;
    }

    private function removeEanFromDescription(?string $description): ?string
    {
        if ($description === null || $description === '') {
            return null;
        }

        $cleaned = preg_replace('/\s*EAN:\s*\d{8,14}\b\s*/i', ' ', $description);

        $trimmed = trim((string) $cleaned);

        return $trimmed !== '' ? $trimmed : null;
    }
}
