<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul') | Super Admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .isi section:not(.hero):not(.statistik) { background:#fff; border:1px solid #eadde0; border-radius:14px; box-shadow:0 2px 10px rgb(80 30 45 / .04); }
        .isi h2 { font-size:1.1rem; }
        .isi table { border-collapse:separate; border-spacing:0; }
        .isi th { background:#f8eef0; padding:.6rem .75rem; font-size:.75rem; font-weight:600; }
        .isi th:first-child { border-radius:8px 0 0 8px; } .isi th:last-child { border-radius:0 8px 8px 0; }
        .isi td { padding:.8rem .75rem; border-bottom:1px solid #f1e6e8; }
        .isi tbody tr:hover { background:#fdf8f8; }
        .isi input, .isi select, .isi textarea { background:#fff; border:1px solid #eadde0; border-radius:10px; }
        .isi :focus-visible { outline:2px solid #6a303f; outline-offset:2px; }
        .lencana { display:inline-block; padding:.2rem .6rem; border-radius:8px; font-size:.75rem; font-weight:600; background:#fff0e3; color:#844626; }
        .lencana.ok { background:#e9f2e9; color:#2f6b3f; }
    </style>
</head>
@php
    $menu = [
        'dashboard' => ['Dashboard', 'M4 4h6v6H4zM14 4h6v6h-6zM4 14h6v6H4zM14 14h6v6h-6z'],
        'verifikasi' => ['Verifikasi Toko', 'M12 3l8 3v6c0 5-4 8-8 9-4-1-8-4-8-9V6zM9 12l2 2 4-4'],
        'toko' => ['Semua Toko', 'M4 10l1-6h14l1 6M5 10v10h14V10M9 20v-6h6v6'],
        'produk' => ['Semua Produk', 'M12 3l8 4v10l-8 4-8-4V7zM4 7l8 4 8-4M12 11v10'],
    ];
@endphp
<body class="min-h-screen bg-[#f9f5f3] text-[#311f24] lg:flex">
    <aside class="bg-[#4f1e2c] text-white lg:sticky lg:top-0 lg:flex lg:h-screen lg:w-72 lg:shrink-0 lg:flex-col lg:p-4">
        <div class="flex items-center gap-3 p-4 lg:p-0 lg:pb-6">
            <img src="{{ asset('images/sa-logo.webp') }}" alt="" class="size-12 rounded-xl">
            <div class="flex-1"><p class="text-lg font-bold">Portal Oleh-Oleh</p><p class="text-sm opacity-75">Kabupaten Sumbawa</p></div>
            <button type="button" class="rounded-lg border border-white/30 px-3 py-2 lg:hidden" onclick="document.getElementById('menu').classList.toggle('hidden')">Menu</button>
        </div>
        <nav id="menu" class="hidden space-y-1 p-4 pt-0 lg:flex lg:flex-1 lg:flex-col lg:p-0">
            @foreach ($menu as $r => [$label, $ikon])
                @php($aktif = request()->routeIs("sa.$r", "sa.$r.*") || ($r === 'verifikasi' && request()->routeIs('sa.tinjau')))
                <a href="{{ route("sa.$r") }}" @if($aktif) aria-current="page" @endif class="flex items-center gap-3 rounded-xl px-3 py-3 font-medium {{ $aktif ? 'bg-[#f8e8ed] text-[#4f1e2c]' : 'hover:bg-white/10' }}">
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"><path d="{{ $ikon }}"/></svg>
                    <span class="flex-1">{{ $label }}</span>
                    @if ($r === 'verifikasi')<span class="rounded-md bg-[#8a4a5b] px-2 text-sm text-white">{{ count(config('dummy_admin.pengajuan')) }}</span>@endif
                </a>
            @endforeach
            <a href="/" class="block rounded-xl px-3 py-3 hover:bg-white/10">Lihat Portal</a>
            <a href="/admin/login" class="block border-t border-white/20 px-3 py-3 lg:!mt-auto">Keluar</a>
        </nav>
    </aside>
    <div class="min-w-0 flex-1">
        <div class="flex items-center justify-between gap-3 border-b border-[#eadde0] bg-white px-4 py-3 text-sm lg:px-8">
            <p class="text-[#6e565e]">Panel Super Admin &rsaquo; <b class="text-[#311f24]">@yield('judul')</b></p>
            <p class="shrink-0 font-semibold">Super Admin</p>
        </div>
        <main class="isi mx-auto max-w-7xl space-y-5 p-4 lg:p-8">
            <header class="flex flex-wrap items-start justify-between gap-3">
                <div><h1 class="text-3xl font-bold">@yield('judul')</h1><p class="text-[#6e565e]">@yield('sub')</p></div>
                <span class="rounded-lg bg-[#f5e7eb] px-3 py-1 text-xs font-semibold text-[#6a303f]">Data contoh</span>
            </header>
            @yield('isi')
        </main>
    </div>
    <script>
        document.querySelectorAll('.isi td, .isi td span').forEach(el => {
            if (el.children.length) return;
            const s = el.textContent.trim();
            if (!['Terverifikasi', 'Tayang', 'Menunggu', 'Draf'].includes(s)) return;
            const b = document.createElement('span');
            b.className = 'lencana' + (s === 'Terverifikasi' || s === 'Tayang' ? ' ok' : '');
            b.textContent = s;
            el.tagName === 'TD' ? el.replaceChildren(b) : el.replaceWith(b);
        });
    </script>
</body>
</html>
