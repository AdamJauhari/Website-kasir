<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CashierController extends Controller
{
    /**
     * Tampilkan halaman utama kasir.
     */
    public function index()
    {
        return view('cashier.index');
    }

    /**
     * [AJAX] Cari produk berdasarkan nama atau SKU.
     * Hanya mengembalikan produk yang stoknya > 0.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function search(Request $request)
    {
        $query = $request->get('q', '');

        $products = Product::where('stock', '>', 0)
                    ->where(function ($q) use ($query) {
                        $q->where('name', 'like', "%{$query}%")
                          ->orWhere('sku', 'like', "%{$query}%")
                          ->orWhere('category', 'like', "%{$query}%");
                    })
                    ->orderBy('name')
                    ->limit(30)
                    ->get(['id', 'name', 'sku', 'category', 'selling_price', 'stock', 'low_stock_threshold']);

        return response()->json($products);
    }

    /**
     * [AJAX] Proses Checkout Transaksi.
     *
     * ===================================================================
     * INTI INTEGRASI KASIR ↔ GUDANG
     * ===================================================================
     * Fungsi ini menghubungkan Modul Kasir dengan Modul Gudang.
     * Menggunakan DB::transaction() untuk memastikan SEMUA operasi
     * di bawah ini berhasil sekaligus, atau GAGAL sekaligus (rollback):
     *   1. Membuat record transaksi (header)
     *   2. Membuat detail transaksi (per item)
     *   3. MENGURANGI STOK di tabel products (integrasi gudang)
     *
     * Jika ada satu error (misal: stok tiba-tiba habis di tengah proses),
     * semua perubahan dibatalkan otomatis → data tetap konsisten.
     * ===================================================================
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function checkout(Request $request)
    {
        // --- STEP 1: Validasi input dari frontend ---
        $validated = $request->validate([
            'cart'        => 'required|array|min:1',
            'cart.*.id'   => 'required|integer|exists:products,id',
            'cart.*.qty'  => 'required|integer|min:1',
            'amount_paid' => 'required|integer|min:1',
        ]);

        // Hitung total di server-side (jangan percaya data dari client)
        $totalAmount = 0;
        foreach ($validated['cart'] as $item) {
            $product = Product::find($item['id']);
            $totalAmount += $product->selling_price * $item['qty'];
        }

        // Cek kecukupan uang bayar
        if ($validated['amount_paid'] < $totalAmount) {
            return response()->json([
                'success' => false,
                'message' => 'Uang yang dibayarkan kurang!',
            ], 422);
        }

        // --- STEP 2: Bungkus semua operasi DB dalam satu transaksi ---
        try {
            $transaction = DB::transaction(function () use ($validated, $totalAmount) {

                // A. Buat header transaksi
                $transaction = Transaction::create([
                    'invoice_number' => 'TRX-' . strtoupper(uniqid()),
                    'total_amount'   => $totalAmount,
                    'amount_paid'    => $validated['amount_paid'],
                    'change_amount'  => $validated['amount_paid'] - $totalAmount,
                    'cashier_name'   => 'Admin',
                ]);

                // B. Proses setiap item dalam keranjang
                foreach ($validated['cart'] as $item) {

                    // lockForUpdate() mengunci baris ini agar tidak bisa diakses
                    // transaksi lain secara bersamaan (mencegah race condition)
                    $product = Product::lockForUpdate()->findOrFail($item['id']);

                    // Validasi stok (server-side, bukan hanya frontend)
                    if ($product->stock < $item['qty']) {
                        // Melempar Exception memicu ROLLBACK otomatis
                        throw new \Exception(
                            "Stok \"{$product->name}\" tidak mencukupi! " .
                            "Diminta: {$item['qty']}, Tersedia: {$product->stock}"
                        );
                    }

                    // C. Simpan detail transaksi (snapshot nama & harga saat ini)
                    TransactionDetail::create([
                        'transaction_id' => $transaction->id,
                        'product_id'     => $product->id,
                        'product_name'   => $product->name,          // snapshot nama
                        'price'          => $product->selling_price,  // snapshot harga
                        'quantity'       => $item['qty'],
                        'subtotal'       => $product->selling_price * $item['qty'],
                    ]);

                    // =========================================================
                    // D. ⭐ INTEGRASI: KURANGI STOK GUDANG
                    // decrement() bersifat atomic, aman dari race condition
                    // Setelah baris ini, stok di tabel `products` BERKURANG
                    // =========================================================
                    $product->decrement('stock', $item['qty']);
                }

                return $transaction;
            });

            // --- STEP 3: Kirim respons sukses ---
            return response()->json([
                'success'        => true,
                'message'        => 'Transaksi berhasil!',
                'invoice_number' => $transaction->invoice_number,
                'total_amount'   => $transaction->total_amount,
                'amount_paid'    => $transaction->amount_paid,
                'change_amount'  => $transaction->change_amount,
            ]);

        } catch (\Exception $e) {
            // DB::transaction() sudah otomatis rollback semua perubahan
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}
