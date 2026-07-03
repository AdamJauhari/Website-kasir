<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'sku',
        'category',
        'purchase_price',
        'selling_price',
        'stock',
        'low_stock_threshold',
    ];

    /**
     * Relasi: Satu Produk bisa ada di Banyak Detail Transaksi (One-to-Many)
     */
    public function transactionDetails()
    {
        return $this->hasMany(TransactionDetail::class);
    }

    /**
     * Accessor: Mengembalikan true jika stok <= batas menipis
     * Digunakan di view dengan: $product->is_low_stock
     */
    public function getIsLowStockAttribute(): bool
    {
        return $this->stock <= $this->low_stock_threshold;
    }
}
