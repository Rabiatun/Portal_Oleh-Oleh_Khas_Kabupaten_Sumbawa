@extends('layouts.sa')
@section('judul', 'Dashboard Super Admin')
@section('sub', 'Pantau toko, produk, dan pengajuan verifikasi di Portal Oleh-Oleh Sumbawa.')
@section('isi')
    <section class="hero relative overflow-hidden rounded-2xl bg-[#6a303f] p-6 text-white">
        <img src="{{ asset('images/sa-songket.webp') }}" alt="" class="absolute inset-y-0 right-0 hidden h-full w-1/2 object-cover opacity-70 [mask-image:linear-gradient(to_right,transparent,black_60%)] md:block">
        <div class="relative space-y-2">
            <p class="text-sm font-semibold text-[#f6d9b8]">Prioritas hari ini</p>
            <h2 class="!text-2xl font-bold">{{ count($data) }} toko menunggu verifikasi</h2>
            <p class="opacity-85">Tinjau pengajuan sebelum toko dapat tampil di portal.</p>
            <a href="{{ route('sa.verifikasi') }}" class="inline-block rounded-lg bg-white px-4 py-2 font-semibold text-[#6a303f]">Buka Antrean Verifikasi</a>
        </div>
    </section>
    <section class="statistik grid grid-cols-2 gap-3 xl:grid-cols-4">
        @foreach ([['Total toko', 12, 'Seluruh toko terdaftar'], ['Toko terverifikasi', 6, 'Toko yang sudah disetujui'], ['Menunggu verifikasi', count($data), 'Pengajuan perlu ditinjau'], ['Total produk', 15, '12 tayang, 3 draf']] as [$label, $angka, $ket])
            <div class="rounded-2xl border border-[#eadde0] bg-white p-4">
                <p class="text-sm text-[#6e565e]">{{ $label }}</p>
                <p class="my-1 text-3xl font-bold">{{ $angka }}</p>
                <p class="text-xs text-[#6e565e]">{{ $ket }}</p>
            </div>
        @endforeach
    </section>
    <div class="grid gap-5 xl:grid-cols-3">
        <section class="min-w-0 p-5 xl:col-span-2">
            <div class="mb-3 flex items-center justify-between gap-2"><h2 class="font-bold">Antrean verifikasi toko</h2><a class="rounded-lg border border-[#eadde0] px-3 py-1 text-sm font-semibold text-[#6a303f]" href="{{ route('sa.verifikasi') }}">Lihat Semua</a></div>
            @include('pages.sa.tabel', ['rows' => array_slice($data, 0, 4, true)])
        </section>
        <section class="p-5">
            <h2 class="mb-2 font-bold">Aktivitas terbaru</h2>
            @foreach ([['Toko disetujui', 'UD. Tina Tini Oleh-Oleh Sumbawa', '10 Nov 2026'], ['Pengajuan baru', 'Dapur Sari Samawa', '14 Des 2026'], ['Produk di katalog', 'Manjareal Sasopo Ate (Kemasan Kotak)', 'Tayang di portal']] as [$a, $b, $c])
                <div class="border-t border-[#f1e6e8] py-3 text-sm"><p class="font-semibold">{{ $a }}</p><p class="text-[#6e565e]">{{ $b }}</p><p class="text-xs text-[#6e565e]">{{ $c }}</p></div>
            @endforeach
        </section>
    </div>
@endsection
