<?php

namespace App\Providers;

use App\Models\PurchaseItem;
use App\Observers\PurchaseItemObserver;
use App\Models\SaleItem;
use App\Observers\SaleItemObserver;
use App\Models\StockAdjustment;
use App\Observers\StockAdjustmentObserver;
use App\Models\PurchasePayment;
use App\Observers\PurchasePaymentObserver;
use App\Models\SalePayment;
use App\Observers\SalePaymentObserver;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        PurchaseItem::observe(PurchaseItemObserver::class);
        SaleItem::observe(SaleItemObserver::class);
        StockAdjustment::observe(StockAdjustmentObserver::class);
        PurchasePayment::observe(PurchasePaymentObserver::class);
        SalePayment::observe(SalePaymentObserver::class);
    }
}
