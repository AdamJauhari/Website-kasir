<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Kasir & Inventory')</title>

    {{-- Tailwind CSS via CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>
    {{-- Font Inter dari Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Inter', sans-serif; }
        /* Animasi pulse untuk stok menipis */
        @keyframes soft-pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.6; }
        }
        .low-stock-badge { animation: soft-pulse 1.5s ease-in-out infinite; }
    </style>
    @stack('styles')
</head>
<body class="bg-slate-100 min-h-screen">

    {{-- ============================================================ --}}
    {{-- NAVIGASI UTAMA                                               --}}
    {{-- ============================================================ --}}
    <nav class="bg-gradient-to-r from-blue-700 to-blue-800 text-white shadow-lg sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 py-3 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <span class="text-2xl">🏪</span>
                <div>
                    <p class="font-bold text-lg leading-none">POS & Inventory</p>
                    <p class="text-blue-200 text-xs">Sistem Kasir Terintegrasi</p>
                </div>
            </div>
            <div class="flex gap-1">
                <a href="{{ route('cashier.index') }}"
                   class="px-4 py-2 rounded-lg font-medium text-sm transition
                          {{ request()->routeIs('cashier.*') ? 'bg-white text-blue-700 shadow' : 'hover:bg-blue-600' }}">
                    💳 Kasir
                </a>
                <a href="{{ route('inventory.index') }}"
                   class="px-4 py-2 rounded-lg font-medium text-sm transition
                          {{ request()->routeIs('inventory.*') ? 'bg-white text-blue-700 shadow' : 'hover:bg-blue-600' }}">
                    📦 Gudang
                </a>
                <a href="{{ route('history.index') }}"
                   class="px-4 py-2 rounded-lg font-medium text-sm transition
                          {{ request()->routeIs('history.*') ? 'bg-white text-blue-700 shadow' : 'hover:bg-blue-600' }}">
                    📋 Riwayat
                </a>
            </div>
        </div>
    </nav>

    {{-- ============================================================ --}}
    {{-- FLASH MESSAGES                                               --}}
    {{-- ============================================================ --}}
    @if(session('success'))
        <div class="max-w-7xl mx-auto mt-4 px-4">
            <div class="bg-green-50 border border-green-300 text-green-800 px-4 py-3 rounded-xl flex items-center gap-2 shadow-sm">
                <span class="text-lg">✅</span>
                <span class="font-medium">{{ session('success') }}</span>
            </div>
        </div>
    @endif
    @if(session('error'))
        <div class="max-w-7xl mx-auto mt-4 px-4">
            <div class="bg-red-50 border border-red-300 text-red-800 px-4 py-3 rounded-xl flex items-center gap-2 shadow-sm">
                <span class="text-lg">❌</span>
                <span class="font-medium">{{ session('error') }}</span>
            </div>
        </div>
    @endif

    {{-- ============================================================ --}}
    {{-- KONTEN UTAMA                                                 --}}
    {{-- ============================================================ --}}
    <main class="max-w-7xl mx-auto px-4 py-6">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="text-center text-xs text-slate-400 py-6">
        <p class="font-semibold text-slate-500 mb-1">Aplikasi Kasir & Inventory &mdash; Kelas 3TI01</p>
        <p>Adam Arias Jauhari (2322105018) &bull; Aidil Ilham Werfete (2322105052) &bull; Vicky Maulana Romadan (2322105049) &bull; Hafidh Tazakka (2322105006)</p>
    </footer>

    @stack('scripts')
</body>
</html>
