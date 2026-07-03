<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaction_details', function (Blueprint $table) {
            $table->id();
            // Foreign Key ke tabel transactions (cascade delete)
            $table->foreignId('transaction_id')
                  ->constrained('transactions')
                  ->onDelete('cascade');
            // Foreign Key ke tabel products (restrict delete - jaga integritas data)
            $table->foreignId('product_id')
                  ->constrained('products')
                  ->onDelete('restrict');
            $table->string('product_name');     // Snapshot nama barang saat transaksi
            $table->bigInteger('price');         // Snapshot harga jual saat transaksi
            $table->integer('quantity');         // Jumlah yang dibeli
            $table->bigInteger('subtotal');      // Subtotal (price * quantity)
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaction_details');
    }
};
