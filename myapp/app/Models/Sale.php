<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    protected $fillable = [
        'customer_id', 'warehouse_id', 'invoice_no', 'sale_date', 'total_amount', 'paid_amount',
        'due_amount', 'status'
    ];
    protected $casts = [
        'sale_date' => 'date',
        'total_amount' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'due_amount' => 'decimal:2',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class);
    }
    public function items()
    {
        return $this->hasMany(SaleItem::class);
    }

    public function payments()
    {
        return $this->hasMany(SalePayment::class);
    }

    public function syncPayments(): void
    {
        $paid = (float) $this->payments()->sum('amount');
        $due = max((float) $this->total_amount - $paid, 0);

        $this->update([
            'paid_amount' => $paid,
            'due_amount' => $due,
            'status' => ($paid > 0 && $due <= 0) ? 'completed' : 'pending',
        ]);
    }
}
