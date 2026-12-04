<?php

namespace App\Observers;

use App\Models\PurchasePayment;

class PurchasePaymentObserver
{
    /**
     * Handle the PurchasePayment "created" event.
     */
    public function created(PurchasePayment $purchasePayment): void
    {
        $purchasePayment->purchase?->syncPayments();
    }

    /**
     * Handle the PurchasePayment "updated" event.
     */
    public function updated(PurchasePayment $purchasePayment): void
    {
        $purchasePayment->purchase?->syncPayments();
    }

    /**
     * Handle the PurchasePayment "deleted" event.
     */
    public function deleted(PurchasePayment $purchasePayment): void
    {
        $purchasePayment->purchase?->syncPayments();
    }

    /**
     * Handle the PurchasePayment "restored" event.
     */
    public function restored(PurchasePayment $purchasePayment): void
    {
        //
    }

    /**
     * Handle the PurchasePayment "force deleted" event.
     */
    public function forceDeleted(PurchasePayment $purchasePayment): void
    {
        //
    }
}
