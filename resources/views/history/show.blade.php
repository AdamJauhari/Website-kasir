@extends('layouts.app')
@section('title', 'Detail Transaksi: ' . $transaction->invoice_number)

@section('content')

<div class="max-w-2xl mx-auto">
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('history.index') }}" class="text-slate-400 hover:text-slate-600 transition">
            ← Kembali
        </a>
        <h1 class="text-2xl font-bold text-slate-800">🧾 Detail Transaksi</h1>
    </div>

    {{-- Info Invoice --}}
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 mb-4">
        <div class="flex justify-between items-start mb-4 pb-4 border-b border-slate-100">
            <div>
                <p class="text-xs text-slate-400">No. Invoice</p>
                <p class="font-bold text-blue-600 text-lg">{{ $transaction->invoice_number }}</p>
            </div>
            <div class="text-right">
                <p class="text-xs text-slate-400">Tanggal</p>
                <p class="font-semibold text-slate-700">{{ $transaction->created_at->format('d M Y, H:i') }}</p>
            </div>
        </div>

        {{-- Tabel Detail Item --}}
        <h3 class="font-semibold text-slate-700 mb-3">Barang yang Dibeli:</h3>
        <div class="space-y-2 mb-4">
            @foreach($transaction->details as $detail)
            <div class="flex items-center justify-between bg-slate-50 rounded-xl px-4 py-3">
                <div>
                    <p class="font-semibold text-slate-800 text-sm">{{ $detail->product_name }}</p>
                    <p class="text-xs text-slate-400">
                        Rp {{ number_format($detail->price, 0, ',', '.') }} × {{ $detail->quantity }}
                    </p>
                </div>
                <p class="font-bold text-slate-700 text-sm">
                    Rp {{ number_format($detail->subtotal, 0, ',', '.') }}
                </p>
            </div>
            @endforeach
        </div>

        {{-- Ringkasan Pembayaran --}}
        <div class="border-t border-slate-100 pt-4 space-y-2">
            <div class="flex justify-between text-sm text-slate-600">
                <span>Total Belanja</span>
                <span class="font-bold text-slate-800">Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</span>
            </div>
            <div class="flex justify-between text-sm text-slate-600">
                <span>Uang Dibayar</span>
                <span>Rp {{ number_format($transaction->amount_paid, 0, ',', '.') }}</span>
            </div>
            <div class="flex justify-between font-bold text-emerald-600">
                <span>Kembalian</span>
                <span>Rp {{ number_format($transaction->change_amount, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>
</div>

@endsection
