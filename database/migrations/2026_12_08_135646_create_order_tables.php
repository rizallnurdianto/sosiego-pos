<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Pesanan. Nama & harga item disalin (snapshot) supaya riwayat tidak berubah saat menu diubah/dihapus.
return new class extends Migration
{
    public function up(): void
    {
        // source: web (dibuat pembeli) | kasir (dibuat lewat POS)
        Schema::create('orders', function (Blueprint $t) {
            $t->id();
            $t->string('code', 20)->unique();
            $t->string('customer_name', 60);
            $t->enum('order_type', ['dine_in', 'takeaway']);
            $t->string('table_no', 10)->nullable();
            $t->string('note', 200)->nullable();
            $t->unsignedInteger('total');
            $t->enum('payment_method', ['tunai', 'nontunai']);
            $t->enum('payment_status', ['menunggu', 'lunas'])->default('menunggu');
            $t->enum('status', ['diterima', 'diproses', 'selesai', 'dibatalkan'])->default('diterima')->index();
            $t->enum('source', ['web', 'kasir'])->default('web');
            $t->timestamps();
            $t->index('created_at');
        });

        Schema::create('order_items', function (Blueprint $t) {
            $t->id();
            $t->foreignId('order_id')->constrained()->cascadeOnDelete();
            $t->foreignId('item_id')->nullable()->constrained('menu_items')->nullOnDelete();
            $t->string('item_name', 120);
            $t->string('variant_summary', 255)->nullable();
            $t->unsignedInteger('unit_price');
            $t->unsignedSmallInteger('qty');
            $t->string('note', 120)->nullable();
            $t->unsignedInteger('line_total');
        });

        Schema::create('order_status_log', function (Blueprint $t) {
            $t->id();
            $t->foreignId('order_id')->constrained()->cascadeOnDelete();
            $t->string('status', 20);
            $t->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_status_log');
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
    }
};
