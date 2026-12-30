@extends('layouts.public')

@section('title', __('Katalog'))

@section('content')
    <div class="mx-auto max-w-[1800px] px-4 py-10 sm:px-8 lg:py-14">
        <h1 class="text-2xl font-semibold sm:text-3xl">{{ __('Katalog') }}</h1>
        <p class="mt-1 text-sm text-slate-600 sm:text-base">{{ __('Pilihan produk oleh-oleh khas Sumbawa yang sudah terverifikasi') }}</p>

        <form data-filter class="mx-auto mt-8 flex max-w-[1560px] flex-col gap-3 rounded-2xl border border-slate-200 bg-[#f5f2eb] p-3 shadow-md md:flex-row">
            <input type="search" name="q"
                   placeholder="{{ __('Cari produk, toko, atau kategori...') }}"
                   aria-label="{{ __('Cari') }}"
                   class="min-w-0 flex-1 rounded-xl border border-slate-200 bg-white px-4 py-3 text-slate-900 shadow-inner placeholder:text-slate-400">
            <select name="kategori" aria-label="{{ __('Kategori') }}" class="rounded-xl border border-slate-200 bg-white px-4 py-3 text-slate-600 shadow-inner md:w-72">
                <option value="">{{ __('Semua kategori') }}</option>
                @foreach ($kategori as $nama)
                    <option value="{{ $nama }}">{{ $nama }}</option>
                @endforeach
            </select>
            <button class="rounded-xl border border-slate-200 bg-white px-10 py-3 font-semibold text-[#d97706] shadow hover:bg-accent-50">
                {{ __('Cari') }}
            </button>
        </form>

        <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 xl:gap-7">
            @foreach ($produk as $item)
                @include('partials.kartu-produk', ['item' => $item])
            @endforeach
        </div>

        <div data-kosong class="hidden py-20 text-center">
            <svg class="mx-auto size-24 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 19a8 8 0 1 0 0-16 8 8 0 0 0 0 16z"/></svg>
            <p class="mt-4 text-lg font-semibold">{{ __('Produk tidak ditemukan') }}</p>
            <p class="mt-1 text-sm text-slate-600">{{ __('Coba kata kunci lain atau pilih kategori yang berbeda.') }}</p>
        </div>
    </div>
@endsection
