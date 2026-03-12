<?php

declare(strict_types=1);

namespace App\Filament\Widgets;

use App\Models\Product;
use App\Models\Transaction;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Carbon;

class InventoryStats extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $today = Carbon::today();
        $salesToday = Transaction::where('type', 'sale')
            ->whereDate('created_at', $today)
            ->sum('quantity');
        $restocksToday = Transaction::where('type', 'restock')
            ->whereDate('created_at', $today)
            ->sum('quantity');
        $lowStockCount = Product::whereColumn('stock_quantity', '<=', 'low_stock_threshold')
            ->count();
        $totalStockValue = Product::selectRaw('SUM(stock_quantity * cost_price) as total')
            ->value('total') ?? 0;

        return [
            Stat::make('Total Products', Product::count())
                ->description('Active products')
                ->icon('heroicon-o-rectangle-stack')
                ->color('primary'),
            Stat::make('Total Stock Value', '€ '.number_format((float) $totalStockValue, 2))
                ->description('Cost value of inventory')
                ->icon('heroicon-o-currency-euro')
                ->color('success'),
            Stat::make('Low Stock Alerts', $lowStockCount)
                ->description('Products below threshold')
                ->icon('heroicon-o-exclamation-triangle')
                ->color($lowStockCount > 0 ? 'danger' : 'gray'),
            Stat::make('Sales Today', $salesToday)
                ->description('Units sold')
                ->icon('heroicon-o-arrow-trending-down')
                ->color('info'),
            Stat::make('Restocks Today', $restocksToday)
                ->description('Units restocked')
                ->icon('heroicon-o-arrow-trending-up')
                ->color('info'),
        ];
    }
}
