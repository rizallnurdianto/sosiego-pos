<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Transaksi POS. Satu transaksi dibuat saat pembayaran pesanan diterima kasir.
// voided_at terisi jika pesanan yang sudah dibayar dibatalkan (transaksi tidak dihitung lagi).
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $t) {
            $t->id();
            $t->string('receipt_no', 20)->unique();
            $t->foreignId('order_id')->unique()->constrained();
            $t->unsignedInteger('total');
            $t->enum('payment_method', ['tunai', 'nontunai']);
            $t->unsignedInteger('paid_amount');
            $t->unsignedInteger('change_amount')->default(0);
            $t->timestamp('voided_at')->nullable();
            $t->timestamp('created_at')->useCurrent()->index();
        });

        Schema::create('transaction_items', function (Blueprint $t) {
            $t->id();
            $t->foreignId('transaction_id')->constrained()->cascadeOnDelete();
            $t->string('item_name', 120);
            $t->string('variant_summary', 255)->nullable();
            $t->unsignedInteger('unit_price');
            $t->unsignedSmallInteger('qty');
            $t->unsignedInteger('line_total');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaction_items');
        Schema::dropIfExists('transactions');
    }
};
