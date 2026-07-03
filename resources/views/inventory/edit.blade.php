@extends('layouts.app')
@section('title', 'Edit Barang: ' . $product->name)

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('inventory.index') }}" class="text-slate-400 hover:text-slate-600 transition">
            ← Kembali
        </a>
        <h1 class="text-2xl font-bold text-slate-800">✏️ Edit Barang</h1>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6">
        <form action="{{ route('inventory.update', $product) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            {{-- Nama Barang --}}
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">
                    Nama Barang <span class="text-red-500">*</span>
                </label>
                <input type="text" name="name" value="{{ old('name', $product->name) }}"
                       class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm
                              focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition
                              @error('name') border-red-400 @enderror">
                @error('name') <p class="text-red-500 text-xs mt-1">⚠ {{ $message }}</p> @enderror
            </div>

            {{-- SKU & Kategori --}}
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">
                        SKU / Kode Barang <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="sku" value="{{ old('sku', $product->sku) }}"
                           class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm
                                  focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition
                                  @error('sku') border-red-400 @enderror">
                    @error('sku') <p class="text-red-500 text-xs mt-1">⚠ {{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Kategori</label>
                    <input type="text" name="category" value="{{ old('category', $product->category) }}"
                           class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm
                                  focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition">
                </div>
            </div>

            {{-- Harga --}}
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Harga Beli (Rp) <span class="text-red-500">*</span>
                    </label>
                    <input type="number" name="purchase_price" value="{{ old('purchase_price', $product->purchase_price) }}"
                           class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm
                                  focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition" min="0">
                    @error('purchase_price') <p class="text-red-500 text-xs mt-1">⚠ {{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Harga Jual (Rp) <span class="text-red-500">*</span>
                    </label>
                    <input type="number" name="selling_price" value="{{ old('selling_price', $product->selling_price) }}"
                           class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm
                                  focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition" min="0">
                    @error('selling_price') <p class="text-red-500 text-xs mt-1">⚠ {{ $message }}</p> @enderror
                </div>
            </div>

            {{-- Stok --}}
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Stok <span class="text-red-500">*</span>
                    </label>
                    <input type="number" name="stock" value="{{ old('stock', $product->stock) }}"
                           class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm
                                  focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition" min="0">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Batas Stok Menipis</label>
                    <input type="number" name="low_stock_threshold" value="{{ old('low_stock_threshold', $product->low_stock_threshold) }}"
                           class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm
                                  focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition" min="1">
                </div>
            </div>

            {{-- Tombol Aksi --}}
            <div class="flex gap-3 pt-2 border-t border-slate-100">
                <button type="submit"
                        class="bg-blue-600 text-white px-6 py-2.5 rounded-xl font-semibold text-sm
                               hover:bg-blue-700 active:scale-95 transition shadow-sm">
                    💾 Simpan Perubahan
                </button>
                <a href="{{ route('inventory.index') }}"
                   class="bg-slate-100 text-slate-600 px-6 py-2.5 rounded-xl font-semibold text-sm hover:bg-slate-200 transition">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
