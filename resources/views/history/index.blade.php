@extends('layouts.app')
@section('title', 'Riwayat Transaksi')

@section('content')

<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-800">📋 Riwayat Transaksi</h1>
        <p class="text-slate-500 text-sm mt-1">Semua transaksi yang telah dilakukan</p>
    </div>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 border-b border-slate-100">
            <tr class="text-slate-500 text-xs uppercase tracking-wide">
                <th class="px-6 py-4 text-left">No. Invoice</th>
                <th class="px-6 py-4 text-left">Tanggal & Jam</th>
                <th class="px-6 py-4 text-center">Items</th>
                <th class="px-6 py-4 text-right">Total</th>
                <th class="px-6 py-4 text-right">Bayar</th>
                <th class="px-6 py-4 text-right">Kembalian</th>
                <th class="px-6 py-4 text-center">Detail</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-50">
            @forelse($transactions as $trx)
            <tr class="hover:bg-slate-50 transition-colors">
                <td class="px-6 py-4">
                    <code class="text-blue-600 font-bold text-xs">{{ $trx->invoice_number }}</code>
                </td>
                <td class="px-6 py-4 text-slate-600">
                    {{ $trx->created_at->format('d M Y') }}
                    <span class="text-slate-400 text-xs block">{{ $trx->created_at->format('H:i') }} WIB</span>
                </td>
                <td class="px-6 py-4 text-center">
                    <span class="bg-blue-50 text-blue-700 text-xs font-bold px-2.5 py-1 rounded-full">
                        {{ $trx->details->count() }} item
                    </span>
                </td>
                <td class="px-6 py-4 text-right font-bold text-slate-800">
                    Rp {{ number_format($trx->total_amount, 0, ',', '.') }}
                </td>
                <td class="px-6 py-4 text-right text-slate-600">
                    Rp {{ number_format($trx->amount_paid, 0, ',', '.') }}
                </td>
                <td class="px-6 py-4 text-right font-semibold text-emerald-600">
                    Rp {{ number_format($trx->change_amount, 0, ',', '.') }}
                </td>
                <td class="px-6 py-4 text-center">
                    <a href="{{ route('history.show', $trx) }}"
                       class="bg-blue-50 text-blue-700 border border-blue-200 px-3 py-1.5 rounded-lg text-xs font-medium
                              hover:bg-blue-100 transition">
                        Lihat Detail →
                    </a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="px-6 py-16 text-center">
                    <div class="text-4xl mb-3">📋</div>
                    <p class="text-slate-400">Belum ada transaksi</p>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $transactions->links() }}
</div>

@endsection
