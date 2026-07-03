<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    /**
     * Tampilkan daftar semua barang (dengan paginasi).
     */
    public function index()
    {
        $products = Product::latest()->paginate(10);
        return view('inventory.index', compact('products'));
    }

    /**
     * Tampilkan form untuk menambah barang baru.
     */
    public function create()
    {
        return view('inventory.create');
    }

    /**
     * Simpan barang baru ke database.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'                => 'required|string|max:255',
            'sku'                 => 'required|string|max:100|unique:products,sku',
            'category'            => 'nullable|string|max:100',
            'purchase_price'      => 'required|integer|min:0',
            'selling_price'       => 'required|integer|min:0',
            'stock'               => 'required|integer|min:0',
            'low_stock_threshold' => 'required|integer|min:1',
        ]);

        Product::create($validated);

        return redirect()->route('inventory.index')
                         ->with('success', 'Barang berhasil ditambahkan!');
    }

    /**
     * Tampilkan form untuk mengedit barang.
     */
    public function edit(Product $product)
    {
        return view('inventory.edit', compact('product'));
    }

    /**
     * Update data barang di database.
     */
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name'                => 'required|string|max:255',
            // Ignore SKU milik produk itu sendiri saat validasi unique
            'sku'                 => 'required|string|max:100|unique:products,sku,' . $product->id,
            'category'            => 'nullable|string|max:100',
            'purchase_price'      => 'required|integer|min:0',
            'selling_price'       => 'required|integer|min:0',
            'stock'               => 'required|integer|min:0',
            'low_stock_threshold' => 'required|integer|min:1',
        ]);

        $product->update($validated);

        return redirect()->route('inventory.index')
                         ->with('success', 'Data barang berhasil diperbarui!');
    }

    /**
     * Hapus barang dari database.
     * Tidak bisa dihapus jika sudah pernah ada di transaksi.
     */
    public function destroy(Product $product)
    {
        if ($product->transactionDetails()->exists()) {
            return redirect()->route('inventory.index')
                             ->with('error', 'Barang tidak bisa dihapus karena sudah pernah terjual!');
        }

        $product->delete();
        return redirect()->route('inventory.index')
                         ->with('success', 'Barang berhasil dihapus!');
    }
}
