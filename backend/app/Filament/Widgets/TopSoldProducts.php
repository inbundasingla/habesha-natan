<?php

declare(strict_types=1);

namespace App\Filament\Widgets;

use App\Models\Product;
use App\Models\Transaction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Support\Carbon;

class TopSoldProducts extends TableWidget
{
    protected static ?int $sort = 4;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        $since = Carbon::today()->subDays(30);

        $salesSubquery = Transaction::query()
            ->where('type', 'sale')
            ->where('created_at', '>=', $since)
            ->selectRaw('product_id, SUM(quantity) as sold_count')
            ->groupBy('product_id');

        return $table
            ->query(
                Product::query()
                    ->joinSub($salesSubquery, 'sales', 'products.id', '=', 'sales.product_id')
                    ->select('products.*', 'sales.sold_count')
                    ->orderByDesc('sales.sold_count')
                    ->limit(10)
            )
            ->columns([
                TextColumn::make('name')->searchable(),
                TextColumn::make('sku')->label('SKU'),
                TextColumn::make('sold_count')
                    ->label('Sold (30d)')
                    ->numeric()
                    ->sortable(),
            ])
            ->heading('Top Sold Products')
            ->description('Last 30 days')
            ->paginated(false);
    }
}
