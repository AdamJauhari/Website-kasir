<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');                              // Nama Barang
            $table->string('sku')->unique();                     // Kode / SKU (unik)
            $table->string('category')->nullable();              // Kategori
            $table->bigInteger('purchase_price')->default(0);    // Harga Beli
            $table->bigInteger('selling_price')->default(0);     // Harga Jual
            $table->integer('stock')->default(0);                // Stok
            $table->integer('low_stock_threshold')->default(5);  // Batas stok menipis
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
