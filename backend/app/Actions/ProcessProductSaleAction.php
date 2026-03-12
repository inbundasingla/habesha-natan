<?php

declare(strict_types=1);

namespace App\Actions;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Facades\DB;

final readonly class ProcessProductSaleAction
{
    /**
     * @return array{quantity: int, new_stock: int, type: string}
     */
    public function execute(Product $product, User $user, int $quantity, bool $adminOverride = false): array
    {
        $previousStock = $product->stock_quantity;
        $exceedsStock = $quantity > $previousStock;
        $type = ($adminOverride && $exceedsStock) ? 'adjustment' : 'sale';
        $newStock = $previousStock - $quantity;

        DB::transaction(function () use ($product, $user, $quantity, $previousStock, $newStock, $type): void {
            Product::where('id', $product->id)->lockForUpdate()->first();
            $product->update(['stock_quantity' => $newStock]);
            Transaction::create([
                'product_id' => $product->id,
                'user_id' => $user->id,
                'type' => $type,
                'quantity' => $quantity,
                'previous_stock' => $previousStock,
                'new_stock' => $newStock,
                'notes' => $type === 'adjustment' ? 'Admin override: sale exceeded stock' : null,
            ]);
        });

        return [
            'quantity' => $quantity,
            'new_stock' => $newStock,
            'type' => $type,
        ];
    }
}
