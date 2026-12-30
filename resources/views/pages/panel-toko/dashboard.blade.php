@extends('layouts.panel-toko')

@section('title', 'Dashboard')

@section('content')
    @php
        $tayang = count(array_filter($produk, fn ($p) => $p['status'] === 'Tayang'));
        $statistik = [
            ['Total produk', count($produk), 'Semua produk di katalog toko'],
            ['Produk tayang', $tayang, 'Terlihat oleh pengunjung portal'],
            ['Draf produk', count($produk) - $tayang, 'Belum dipublikasikan'],
        ];
    @endphp

    <h1 class="text-2xl font-bold sm:text-3xl">Dashboard Toko</h1>
    <p class="mt-1 text-sm text-slate-600">Kelola katalog produk dan informasi toko Anda.</p>

    <section class="relative isolate mt-6 overflow-hidden rounded-2xl bg-brand-700 p-5 text-white sm:p-7">
        <div class="absolute inset-y-0 right-0 -z-10 hidden w-1/3 bg-cover bg-center opacity-40 md:block" style="background-image: url('{{ asset('images/bg-songket-toko.webp') }}')"></div>
        <div class="md:max-w-[65%]">
            <p class="text-[11px] font-semibold tracking-wider text-[#b4f8b8]">RUANG KERJA TOKO</p>
            <h2 class="mt-2 text-xl font-bold sm:text-2xl">Selamat datang, {{ $toko['nama'] }}!</h2>
            <p class="mt-2 text-sm text-white/90">Tambahkan oleh-oleh khas Sumbawa agar pembeli dapat menemukannya di portal.</p>
            <a href="{{ route('panel.produk.create') }}" class="mt-4 inline-block rounded-xl bg-[#b4f8b8] px-4 py-2 text-sm font-semibold text-[#123d2d] hover:brightness-95">+ Tambah Produk</a>
        </div>
    </section>

    <dl class="mt-5 grid gap-4 sm:grid-cols-3">
        @foreach ($statistik as $s)
            <div class="rounded-2xl border border-slate-200 bg-white p-4">
                <dt class="text-sm text-slate-600">{{ $s[0] }}</dt>
                <dd class="mt-1 text-3xl font-bold">{{ $s[1] }}</dd>
                <dd class="mt-1 text-xs text-slate-500">{{ $s[2] }}</dd>
            </div>
        @endforeach
    </dl>

    <div class="mt-5 grid items-start gap-5 xl:grid-cols-[1fr_20rem]">
        <section class="rounded-2xl border border-slate-200 bg-white p-4 sm:p-5">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <h2 class="text-lg font-semibold">Produk Terbaru</h2>
                    <p class="text-xs text-slate-500">Empat produk yang terakhir diperbarui.</p>
                </div>
                <a href="{{ route('panel.produk.index') }}" class="text-sm font-semibold text-brand-700 hover:underline">Lihat semua</a>
            </div>
            <ul class="mt-3 divide-y divide-slate-100">
                @foreach (array_slice($produk, 0, 4) as $p)
                    <li class="grid grid-cols-[1fr_auto] items-center gap-x-4 gap-y-1 py-3 md:grid-cols-[2fr_1.5fr_1fr_auto]">
                        <span class="text-sm font-semibold">{{ $p['nama'] }}</span>
                        <span class="order-last text-xs text-slate-500 md:order-none">{{ $p['kategori'] }}</span>
                        <span class="hidden text-sm font-medium md:block">Rp {{ number_format($p['harga'], 0, ',', '.') }}</span>
                        <span class="w-16 justify-self-end rounded-lg px-2 py-1 text-center text-xs font-semibold {{ $p['status'] === 'Tayang' ? 'bg-brand-50 text-brand-700' : 'bg-accent-50 text-accent-800' }}">{{ $p['status'] }}</span>
                    </li>
                @endforeach
            </ul>
        </section>

        <section class="rounded-2xl border border-slate-200 bg-white p-4 sm:p-5">
            <h2 class="text-lg font-semibold">Profil Toko</h2>
            <p class="text-xs text-slate-500">Informasi yang tampil di portal publik.</p>
            <div class="mt-4 rounded-xl bg-[#f5f5f0] p-3">
                <p class="text-sm font-semibold">{{ $toko['nama'] }}</p>
                <span class="mt-1 inline-block rounded-lg bg-brand-50 px-2 py-0.5 text-xs font-semibold text-brand-700">Terverifikasi</span>
            </div>
            <p class="mt-4 text-xs font-semibold">Lokasi toko</p>
            <p class="mt-1 text-xs text-slate-600">{{ $toko['alamat'] }}</p>
            <div class="mt-4 space-y-2 border-t border-slate-100 pt-4">
                <a href="{{ route('panel.profil') }}" class="block rounded-xl border border-slate-200 px-3 py-2 text-xs font-semibold text-brand-700 hover:bg-brand-50">Edit Profil &amp; Lokasi</a>
                <a href="{{ route('beranda') }}" target="_blank" rel="noopener" class="block rounded-xl border border-slate-200 px-3 py-2 text-xs font-semibold text-brand-700 hover:bg-brand-50">Lihat Portal</a>
            </div>
        </section>
    </div>
@endsection
