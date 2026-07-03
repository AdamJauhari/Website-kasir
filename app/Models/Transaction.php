<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_number',
        'total_amount',
        'amount_paid',
        'change_amount',
        'cashier_name',
    ];

    /**
     * Relasi: Satu Transaksi memiliki Banyak Detail Transaksi (One-to-Many)
     */
    public function details()
    {
        return $this->hasMany(TransactionDetail::class);
    }
}
