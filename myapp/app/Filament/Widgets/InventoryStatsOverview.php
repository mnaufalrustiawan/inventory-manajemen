<?php

namespace App\Filament\Widgets;


use App\Models\Customer;
use App\Models\Purchase;
use App\Models\Sale;
use App\Models\Stock;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use BezhanSalleh\FilamentShield\Traits\HasWidgetShield;

class InventoryStatsOverview extends BaseWidget
{
    use HasWidgetShield;
    protected static ?int $sort = 1;
    protected function getStats(): array
    {
        $totalSales = Sale::sum('total_amount');
        $totalPurchases = Purchase::sum('total_amount');
        $totalCustomer = Customer::count();
        $stockValue = Stock::query()
            ->join('products', 'products.id', '=', 'stocks.product_id')
            ->sum(\Illuminate\Support\Facades\DB::raw('stocks.quantity * products.cost_price'));
        return [
            Stat::make('Total Sales', 'Rp. ' . number_format($totalSales, 2))
                ->description('Revenue from all sales')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('success'),
            Stat::make('Total Purchase', 'Rp. ' . number_format($totalPurchases, 2))
                ->description('Spent on All Purchase')
                ->descriptionIcon('heroicon-m-arrow-trending-down')
                ->color('warning'),
            Stat::make('Stock Value', 'Rp. ' . number_format($stockValue))
                ->description('Current Inventory worth')
                ->descriptionIcon('heroicon-m-archive-box')
                ->color('info'),
            Stat::make('Total Customer', 'Rp. ' . number_format($totalCustomer))
                ->description('Registered customers')
                ->descriptionIcon('heroicon-m-user-group')
                ->color('promary'),
        ];
    }
}
