<?php

declare(strict_types=1);

namespace App\Filament\Widgets;

use App\Models\Transaction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class RecentTransactions extends TableWidget
{
    protected static ?int $sort = 3;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Transaction::query()
                    ->with(['product', 'user'])
                    ->latest()
                    ->limit(20)
            )
            ->columns([
                TextColumn::make('product.name')->searchable(),
                TextColumn::make('type')->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'sale' => 'danger',
                        'restock' => 'success',
                        'adjustment' => 'warning',
                        default => 'gray',
                    }),
                TextColumn::make('quantity')->numeric(),
                TextColumn::make('previous_stock')->numeric()->label('Prev'),
                TextColumn::make('new_stock')->numeric()->label('New'),
                TextColumn::make('user.name')->label('By'),
                TextColumn::make('created_at')->dateTime()->sortable(),
            ])
            ->heading('Recent Transactions')
            ->description('Latest inventory changes')
            ->paginated(false);
    }
}
