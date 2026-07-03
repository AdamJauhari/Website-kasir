@extends('layouts.app')
@section('title', 'Manajemen Gudang')

@section('content')

{{-- Header Halaman --}}
<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-800">📦 Manajemen Gudang</h1>
        <p class="text-slate-500 text-sm mt-1">Kelola stok dan data barang</p>
    </div>
    <a href="{{ route('inventory.create') }}"
       class="bg-blue-600 text-white px-5 py-2.5 rounded-xl font-semibold text-sm
              hover:bg-blue-700 active:scale-95 transition shadow-sm flex items-center gap-2">
        <span>+</span> Tambah Barang
    </a>
</div>

{{-- Tabel Barang --}}
<div class="bg-white rounded-2xl shadow-sm overflow-hidden border border-slate-100">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 border-b border-slate-100">
            <tr class="text-slate-500 text-xs uppercase tracking-wide">
                <th class="px-6 py-4 text-left">SKU</th>
                <th class="px-6 py-4 text-left">Nama Barang</th>
                <th class="px-6 py-4 text-left">Kategori</th>
                <th class="px-6 py-4 text-right">Harga Beli</th>
                <th class="px-6 py-4 text-right">Harga Jual</th>
                <th class="px-6 py-4 text-center">Stok</th>
                <th class="px-6 py-4 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-50">
            @forelse($products as $product)
            <tr class="hover:bg-slate-50 transition-colors">
                <td class="px-6 py-4">
                    <code class="bg-slate-100 text-slate-600 px-2 py-0.5 rounded text-xs">{{ $product->sku }}</code>
                </td>
                <td class="px-6 py-4 font-semibold text-slate-800">{{ $product->name }}</td>
                <td class="px-6 py-4">
                    @if($product->category)
                        <span class="bg-blue-50 text-blue-700 px-2 py-0.5 rounded-full text-xs font-medium">
                            {{ $product->category }}
                        </span>
                    @else
                        <span class="text-slate-300">—</span>
                    @endif
                </td>
                <td class="px-6 py-4 text-right text-slate-500">
                    Rp {{ number_format($product->purchase_price, 0, ',', '.') }}
                </td>
                <td class="px-6 py-4 text-right font-bold text-slate-800">
                    Rp {{ number_format($product->selling_price, 0, ',', '.') }}
                </td>
                <td class="px-6 py-4 text-center">
                    {{-- Indikator Visual: Stok Menipis (merah berkedip) vs Normal (hijau) --}}
                    @if($product->is_low_stock)
                        <span class="low-stock-badge inline-flex items-center gap-1 bg-red-100 text-red-700 text-xs font-bold px-3 py-1.5 rounded-full">
                            ⚠️ {{ $product->stock }}
                        </span>
                        <p class="text-red-400 text-xs mt-0.5">Stok Menipis!</p>
                    @else
                        <span class="inline-flex items-center bg-emerald-100 text-emerald-700 text-xs font-bold px-3 py-1.5 rounded-full">
                            ✓ {{ $product->stock }}
                        </span>
                    @endif
                </td>
                <td class="px-6 py-4">
                    <div class="flex items-center justify-center gap-2">
                        <a href="{{ route('inventory.edit', $product) }}"
                           class="bg-amber-50 text-amber-700 border border-amber-200 px-3 py-1.5 rounded-lg text-xs font-medium hover:bg-amber-100 transition">
                            ✏️ Edit
                        </a>
                        <form action="{{ route('inventory.destroy', $product) }}" method="POST"
                              onsubmit="return confirm('Hapus barang \'{{ $product->name }}\'?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="bg-red-50 text-red-700 border border-red-200 px-3 py-1.5 rounded-lg text-xs font-medium hover:bg-red-100 transition">
                                🗑️ Hapus
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="px-6 py-16 text-center">
                    <div class="text-4xl mb-3">📭</div>
                    <p class="text-slate-400 font-medium">Belum ada data barang</p>
                    <a href="{{ route('inventory.create') }}" class="text-blue-600 text-sm underline mt-1 inline-block">
                        Tambah barang pertama
                    </a>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- Paginasi --}}
<div class="mt-4">
    {{ $products->links() }}
</div>

@endsection
