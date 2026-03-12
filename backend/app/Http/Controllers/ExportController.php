<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Supplier;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportController extends Controller
{
    public function products(Request $request): StreamedResponse
    {
        $filename = 'products-'.now()->format('Y-m-d-His').'.csv';

        return response()->streamDownload(function (): void {
            $handle = fopen('php://output', 'w');
            if ($handle === false) {
                return;
            }

            fputcsv($handle, ['name', 'sku', 'description', 'supplier', 'cost_price', 'selling_price', 'stock_quantity', 'low_stock_threshold']);

            Product::with('supplier')
                ->orderBy('name')
                ->chunk(500, function ($products) use ($handle): void {
                    foreach ($products as $product) {
                        /** @var Product $product */
                        $supplier = $product->supplier;
                        fputcsv($handle, [
                            $product->name,
                            $product->sku,
                            $product->description ?? '',
                            $supplier instanceof Supplier ? $supplier->name : '',
                            $product->cost_price,
                            $product->selling_price,
                            $product->stock_quantity,
                            $product->low_stock_threshold,
                        ]);
                    }
                });

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv',
        ]);
    }

    public function transactions(Request $request): StreamedResponse
    {
        $filename = 'transactions-'.now()->format('Y-m-d-His').'.csv';

        return response()->streamDownload(function (): void {
            $handle = fopen('php://output', 'w');
            if ($handle === false) {
                return;
            }

            fputcsv($handle, ['date', 'product_name', 'product_sku', 'type', 'quantity', 'previous_stock', 'new_stock', 'user_name']);

            Transaction::with(['product', 'user'])
                ->orderByDesc('created_at')
                ->chunk(500, function ($transactions) use ($handle): void {
                    foreach ($transactions as $t) {
                        /** @var Transaction $t */
                        $product = $t->product;
                        $user = $t->user;
                        fputcsv($handle, [
                            $t->created_at?->format('Y-m-d H:i:s') ?? '',
                            $product instanceof Product ? $product->name : '',
                            $product instanceof Product ? $product->sku : '',
                            $t->type,
                            $t->quantity,
                            $t->previous_stock,
                            $t->new_stock,
                            $user instanceof User ? $user->name : '',
                        ]);
                    }
                });

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv',
        ]);
    }
}
