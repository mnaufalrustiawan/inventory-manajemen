<?php

namespace App\Observers;

use App\Models\SalePayment;

class SalePaymentObserver
{
    /**
     * Handle the SalePayment "created" event.
     */
    public function created(SalePayment $salePayment): void
    {
        $salePayment->sale?->syncPayments();
    }

    /**
     * Handle the SalePayment "updated" event.
     */
    public function updated(SalePayment $salePayment): void
    {
        $salePayment->sale?->syncPayments();
    }

    /**
     * Handle the SalePayment "deleted" event.
     */
    public function deleted(SalePayment $salePayment): void
    {
        $salePayment->sale?->syncPayments();
        
    }

    /**
     * Handle the SalePayment "restored" event.
     */
    public function restored(SalePayment $salePayment): void
    {
        //
    }

    /**
     * Handle the SalePayment "force deleted" event.
     */
    public function forceDeleted(SalePayment $salePayment): void
    {
        //
    }
}
