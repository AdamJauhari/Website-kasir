<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

class HistoryController extends Controller
{
    /**
     * Tampilkan daftar semua transaksi (dengan paginasi).
     * Eager load 'details' untuk menghindari N+1 query problem.
     */
    public function index()
    {
        $transactions = Transaction::with('details')->latest()->paginate(15);
        return view('history.index', compact('transactions'));
    }

    /**
     * Tampilkan detail satu transaksi beserta itemnya.
     */
    public function show(Transaction $transaction)
    {
        // Load relasi details beserta data produk terkait
        $transaction->load('details.product');
        return view('history.show', compact('transaction'));
    }
}
