@extends('layouts.public')

@section('title', $produk['nama'])

@section('content')
    <div class="mx-auto max-w-[1800px] px-4 py-10 sm:px-8 lg:py-14">
        {{-- Breadcrumb --}}
        <a href="{{ route('katalog') }}" class="inline-flex items-center gap-2 text-sm font-medium text-brand-700 hover:underline">
            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
            {{ __('Kembali ke katalog') }}
        </a>

        {{-- Layout dua kolom --}}
        <div class="mt-6 grid gap-6 lg:grid-cols-[1.1fr_1fr] lg:items-start xl:gap-10">

            {{-- Kolom Kiri: Galeri Foto --}}
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-md">
                <img src="{{ asset('images/produk/' . $produk['gambar'] . '.webp') }}"
                     alt="{{ $produk['nama'] }}"
                     class="aspect-[4/3] w-full object-cover">
            </div>

            {{-- Kolom Kanan: Detail Produk --}}
            <div class="space-y-5">
                <div class="rounded-2xl border border-slate-200 bg-white p-6 sm:p-7">
                    <div class="flex items-start justify-between gap-4">
                        <div class="min-w-0">
                            <span class="inline-block rounded-lg border border-accent-100 bg-accent-50 px-3 py-1 text-xs font-medium text-accent-800">{{ $produk['kategori'] }}</span>
                            <p class="mt-1 text-xs font-semibold uppercase tracking-widest text-slate-500">{{ __('Detail Produk') }}</p>
                            <h1 class="mt-2 text-2xl font-bold leading-snug sm:text-3xl">{{ $produk['nama'] }}</h1>
                            <p class="mt-2 text-2xl font-bold text-[#9c3220]">Rp {{ number_format($produk['harga'], 0, ',', '.') }}</p>
                        </div>
                        @include('partials.tombol-simpan', ['tipe' => 'produk', 'id' => $produk['id']])
                    </div>

                    <div class="mt-5 border-t border-slate-100 pt-5">
                        <h2 class="text-sm font-semibold">{{ __('Deskripsi produk') }}</h2>
                        <p class="mt-2 text-sm leading-relaxed text-slate-700">{{ app()->getLocale() === 'en' && ! empty($produk['deskripsi_en']) ? $produk['deskripsi_en'] : $produk['deskripsi'] }}</p>
                    </div>
                </div>

                {{-- Kartu Produsen / Toko --}}
                @if ($toko)
                    <div class="rounded-2xl border border-slate-200 bg-white p-5">
                        <p class="text-xs font-semibold uppercase tracking-widest text-slate-500">{{ __('Toko Penjual') }}</p>
                        <div class="mt-3 flex items-center gap-4">
                            <span class="grid size-14 shrink-0 place-items-center rounded-2xl bg-brand-600 text-2xl font-bold text-white">
                                {{ mb_substr(str_replace('UD. ', 'U', $toko['nama']), 0, 1) }}
                            </span>
                            <div class="min-w-0 flex-1">
                                <p class="font-semibold leading-snug">{{ $toko['nama'] }}</p>
                                <p class="mt-1 flex items-center gap-1 text-xs text-[#219c27]">
                                    <svg class="size-3.5" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20Zm-1.2 14.2-4-4 1.4-1.4 2.6 2.6 5-5 1.4 1.4-6.4 6.4Z"/></svg>
                                    {{ __('Terverifikasi') }}
                                </p>
                                <p class="mt-1 flex items-start gap-1 text-xs text-slate-500">
                                    <svg class="mt-0.5 size-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linejoin="round" d="M12 21s7-6.2 7-12a7 7 0 1 0-14 0c0 5.8 7 12 7 12Z"/><circle cx="12" cy="9" r="2.5"/></svg>
                                    {{ $toko['alamat'] }}
                                </p>
                            </div>
                            <a href="{{ route('toko.detail', $toko['id']) }}" class="shrink-0 rounded-xl bg-brand-700 px-4 py-2 text-xs font-semibold text-white hover:bg-brand-600">
                                {{ __('Lihat Detail Toko') }} →
                            </a>
                        </div>
                    </div>
                @else
                    <div class="rounded-2xl border border-slate-200 bg-white p-5">
                        <p class="text-xs font-semibold uppercase tracking-widest text-slate-500">{{ __('Toko Penjual') }}</p>
                        <p class="mt-3 text-sm text-slate-500">{{ __('Informasi toko belum tersedia.') }}</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
