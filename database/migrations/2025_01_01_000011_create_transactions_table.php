<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_number')->unique();    // Nomor Invoice (TRX-XXXXX)
            $table->bigInteger('total_amount');            // Total Harga Transaksi
            $table->bigInteger('amount_paid');             // Uang yang Dibayar Pelanggan
            $table->bigInteger('change_amount');           // Kembalian
            $table->string('cashier_name')->default('Admin'); // Nama Kasir
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
