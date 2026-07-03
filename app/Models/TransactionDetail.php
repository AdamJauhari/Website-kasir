<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransactionDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'transaction_id',
        'product_id',
        'product_name',
        'price',
        'quantity',
        'subtotal',
    ];

    /**
     * Relasi: Detail Transaksi milik satu Transaksi (Belongs-to)
     */
    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }

    /**
     * Relasi: Detail Transaksi merujuk ke satu Produk (Belongs-to)
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
