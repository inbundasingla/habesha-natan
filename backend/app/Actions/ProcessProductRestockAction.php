<?php

declare(strict_types=1);

namespace App\Actions;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Facades\DB;

final readonly class ProcessProductRestockAction
{
    /**
     * @return array{quantity: int, new_stock: int}
     */
    public function execute(Product $product, User $user, int $quantity): array
    {
        $previousStock = $product->stock_quantity;
        $newStock = $previousStock + $quantity;

        DB::transaction(function () use ($product, $user, $quantity, $previousStock, $newStock): void {
            Product::where('id', $product->id)->lockForUpdate()->first();
            $product->increment('stock_quantity', $quantity);
            Transaction::create([
                'product_id' => $product->id,
                'user_id' => $user->id,
                'type' => 'restock',
                'quantity' => $quantity,
                'previous_stock' => $previousStock,
                'new_stock' => $newStock,
            ]);
        });

        return [
            'quantity' => $quantity,
            'new_stock' => $newStock,
        ];
    }
}
