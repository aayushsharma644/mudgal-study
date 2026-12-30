<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/* START: CreateTransactionsTable - Stores Razorpay/Stripe checkout orders, payment IDs, and status */
return new class extends Migration
{
    /* START: up - Create the transactions table */
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();
            $table->string('gateway', 30);
            $table->string('order_id', 120)->unique();
            $table->string('payment_id', 120)->nullable()->index();
            $table->decimal('amount', 10, 2);
            $table->string('currency', 10)->default('INR');
            $table->string('status', 24)->default('pending');
            $table->timestamps();

            $table->index(['user_id', 'status']);
        });
    }
    /* END: up */

    /* START: down - Drop the transactions table */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
    /* END: down */
};
/* END: CreateTransactionsTable */
