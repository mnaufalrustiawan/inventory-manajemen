<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('sale_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sale_id')->constrained('sales')->cascadeOnDelete();
            $table->decimal('amount', 12, 2);
            $table->date('payment_date');
            $table->string('payment_method')->default('cash');
            $table->string('reference_no')->nullable();
            $table->text('note')->nullable();
            $table->timestamps();
        });

        DB::table('sales')
            ->where('paid_amount', '>', 0)
            ->orderBy('id')
            ->each(function ($sale) {
                DB::table('sale_payments')->insert([
                    'sale_id' => $sale->id,
                    'amount' => $sale->paid_amount,
                    'payment_date' => $sale->sale_date,
                    'payment_method' => 'cash',
                    'note' => 'Opening balance (migrated from paid amount',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sale_payment');
    }
};
