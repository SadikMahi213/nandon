<?php

namespace App\Modules\Dashboard\Widgets;

use App\Models\Order;
use App\Models\Product;
use App\Models\Customer;
use App\Models\RawMaterialIntake;
use App\Models\ProcessingBatch;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverviewWidget extends BaseWidget
{
    protected ?string $pollingInterval = '60s';
    protected static bool $isLazy = false;

    protected function getStats(): array
    {
        $todayIntakes = RawMaterialIntake::whereDate('created_at', today())->sum('net_weight');
        $todayOrders = Order::whereDate('created_at', today())->count();
        $todayDeliveries = \App\Models\Delivery::whereDate('created_at', today())->count();
        $todayCollections = \App\Models\Payment::whereDate('payment_date', today())->where('status', 'approved')->sum('amount');
        $activeBatches = ProcessingBatch::where('status', 'in_progress')->count();
        $lowStockCount = Product::lowStock()->count();
        $totalDue = Customer::sum('total_due');
        $totalStockValue = Product::active()->selectRaw('SUM(current_stock * cost_price) as value')->first()->value ?? 0;

        return [
            Stat::make('Today Intake', number_format($todayIntakes, 2) . ' kg')
                ->description('Raw material received today')
                ->descriptionIcon('heroicon-m-truck')
                ->color('success')
                ->chart([7, 5, 8, 6, 9, 7, $todayIntakes]),
            Stat::make('Active Batches', $activeBatches)
                ->description('Processing in progress')
                ->descriptionIcon('heroicon-m-cog')
                ->color('warning'),
            Stat::make('Today Orders', $todayOrders)
                ->description('Orders created today')
                ->descriptionIcon('heroicon-m-shopping-cart')
                ->color('info'),
            Stat::make('Today Delivery', $todayDeliveries)
                ->description('Deliveries dispatched')
                ->descriptionIcon('heroicon-m-truck')
                ->color('primary'),
            Stat::make('Total Due', '৳ ' . number_format($totalDue, 2))
                ->description('Outstanding from dealers')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('danger'),
            Stat::make('Stock Value', '৳ ' . number_format($totalStockValue, 2))
                ->description('Current inventory value')
                ->descriptionIcon('heroicon-m-cube')
                ->color('success'),
            Stat::make('Low Stock Items', $lowStockCount)
                ->description('Products below minimum stock')
                ->descriptionIcon('heroicon-m-exclamation-triangle')
                ->color($lowStockCount > 0 ? 'danger' : 'success'),
            Stat::make('Today Collection', '৳ ' . number_format($todayCollections, 2))
                ->description('Payments received today')
                ->descriptionIcon('heroicon-m-currency-dollar')
                ->color('success'),
        ];
    }
}
