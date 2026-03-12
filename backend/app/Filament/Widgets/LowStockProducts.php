<?php

declare(strict_types=1);

namespace App\Filament\Widgets;

use App\Models\Product;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class LowStockProducts extends TableWidget
{
    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Product::query()
                    ->whereColumn('stock_quantity', '<=', 'low_stock_threshold')
                    ->orderBy('stock_quantity')
            )
            ->columns([
                TextColumn::make('name')->searchable(),
                TextColumn::make('sku')->label('SKU'),
                TextColumn::make('stock_quantity')->numeric()->sortable(),
                TextColumn::make('low_stock_threshold')->numeric()->sortable(),
                TextColumn::make('supplier.name'),
            ])
            ->heading('Low Stock Alerts')
            ->description('Products at or below their stock threshold')
            ->paginated([5, 10, 25])
            ->defaultPaginationPageOption(5);
    }
}
