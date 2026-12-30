<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') · Panel Toko</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#f5f5f0]">
    @php
        $menu = [
            ['panel.dashboard', ['panel.dashboard'], 'Dashboard', 'M4 4h6v6H4zM14 4h6v6h-6zM4 14h6v6H4zM14 14h6v6h-6z'],
            ['panel.produk.index', ['panel.produk.index', 'panel.produk.edit'], 'Produk Saya', 'M12 3l8 4.500v9L12 21l-8-4.500v-9L12 3zM4 7.500l8 4.500 8-4.500M12 12v9'],
            ['panel.produk.create', ['panel.produk.create'], 'Tambah Produk', 'M4 4h16v16H4zM12 8v8M8 12h8'],
            ['panel.profil', ['panel.profil'], 'Edit Profil & Lokasi', 'M12 21s7-6.200 7-12a7 7 0 1 0-14 0c0 5.800 7 12 7 12zM12 6.500a2.500 2.500 0 1 0 0 5 2.500 2.500 0 0 0 0-5'],
        ];
    @endphp

    <div data-sidebar-tutup class="fixed inset-0 z-40 hidden bg-black/40 lg:hidden"></div>
    <aside id="sidebar" class="invisible fixed inset-y-0 left-0 z-50 flex w-64 -translate-x-full flex-col bg-[#123d2d] p-4 text-white transition-[transform,visibility] duration-200 lg:visible lg:translate-x-0">
        <div class="flex items-center gap-3 px-1">
            <img src="{{ asset('images/ikon-toko.webp') }}" alt="" class="size-10 rounded-xl bg-gradient-to-br from-brand-600 to-[#57b236] p-1">
            <p class="leading-tight"><span class="block font-semibold">Portal Oleh-Oleh</span><span class="text-xs text-white/80">Kabupaten Sumbawa</span></p>
        </div>
        <p class="mb-3 mt-8 px-2 text-[11px] font-semibold tracking-wider text-white/70">KELOLA TOKO</p>
        <nav class="space-y-2">
            @foreach ($menu as $m)
                <a href="{{ route($m[0]) }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium {{ request()->routeIs(...$m[1]) ? 'bg-[#b4f8b8] font-semibold text-[#123d2d]' : 'hover:bg-white/10' }}">
                    <svg class="size-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $m[3] }}"/></svg>
                    {{ $m[2] }}
                </a>
            @endforeach
            <a href="{{ route('beranda') }}" target="_blank" rel="noopener" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium hover:bg-white/10">
                <svg class="size-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M14 4h6v6M20 4l-9 9M19 14v6H4V5h6"/></svg>
                Lihat Portal
            </a>
        </nav>
        <div class="mt-auto border-t border-white/15 pt-4">
            <button type="button" data-modal-open="modal-logout" class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium hover:bg-white/10">
                <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M14 4h6v16h-6M4 12h11M11 8l4 4-4 4"/></svg>
                LogOut
            </button>
        </div>
    </aside>

    <div class="min-h-dvh lg:pl-64">
        <header class="flex min-h-16 items-center justify-between gap-3 border-b border-slate-200 bg-white px-4 py-2 sm:px-8">
            <div class="flex min-w-0 items-center gap-3">
                <button type="button" data-sidebar-buka aria-label="Buka menu" aria-controls="sidebar" aria-expanded="false" class="rounded-xl border border-slate-200 p-2 lg:hidden">
                    <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/></svg>
                </button>
                <p class="text-sm"><span class="hidden text-slate-500 sm:inline">Panel Toko <span class="mx-2">›</span></span><span class="font-semibold">@yield('title')</span></p>
            </div>
            <div class="hidden text-right sm:block">
                <p class="text-sm font-semibold">{{ config('dummy_toko.toko.nama') }}</p>
                <p class="text-xs text-slate-500">Akun toko</p>
            </div>
        </header>
        <main class="p-4 sm:p-8">
            @yield('content')
        </main>
    </div>

    <dialog id="modal-logout" class="w-[calc(100%-2rem)] max-w-sm rounded-2xl p-6 shadow-xl backdrop:bg-black/50">
        <h2 class="text-lg font-semibold">Keluar dari panel toko?</h2>
        <p class="mt-2 text-sm text-slate-600">Anda perlu login lagi untuk mengelola toko.</p>
        {{-- Tahap backend: ganti link ini dengan form POST logout --}}
        <div class="mt-6 flex justify-end gap-2">
            <button type="button" data-modal-close class="rounded-xl px-4 py-2 text-sm font-semibold text-slate-600 hover:bg-slate-100">Batal</button>
            <a href="{{ route('login') }}" class="rounded-xl bg-[#123d2d] px-4 py-2 text-sm font-semibold text-white">LogOut</a>
        </div>
    </dialog>
</body>
</html>
