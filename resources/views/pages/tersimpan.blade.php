@extends('layouts.public')

@section('title', __('Tersimpan'))

@section('content')
    <div data-tersimpan class="mx-auto max-w-[1800px] px-4 py-10 sm:px-8 lg:py-14">
        <h1 class="text-2xl font-semibold sm:text-3xl">{{ __('Produk & Toko Tersimpan') }}</h1>
        <p class="mt-1 text-sm text-slate-600 sm:text-base">{{ __('Data tersimpan di browser Anda secara lokal.') }}</p>

        <div role="tablist" class="mt-8 flex w-full gap-2 rounded-2xl border border-slate-200 bg-[#f5f2eb] p-2 shadow-md sm:w-fit">
            <button type="button" role="tab" data-tab="produk" aria-selected="true"
                class="flex-1 rounded-xl border border-slate-200 bg-white px-8 py-3 font-medium text-[#9c4221] shadow hover:bg-[#fff4e5] aria-selected:bg-slate-100 aria-selected:shadow-inner sm:flex-none">
                {{ __('Produk') }} <span data-jumlah="produk" class="text-sm text-slate-500"></span>
            </button>
            <button type="button" role="tab" data-tab="toko" aria-selected="false"
                class="flex-1 rounded-xl border border-slate-200 bg-white px-8 py-3 font-medium text-[#9c4221] shadow hover:bg-[#fff4e5] aria-selected:bg-slate-100 aria-selected:shadow-inner sm:flex-none">
                {{ __('Toko') }} <span data-jumlah="toko" class="text-sm text-slate-500"></span>
            </button>
        </div>

        <div role="tabpanel" data-panel="produk" class="mt-10">
            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 xl:gap-7">
                @foreach ($produk as $item)
                    @include('partials.kartu-produk', ['item' => $item])
                @endforeach
            </div>
            <div data-kosong class="hidden py-20 text-center">
                <svg class="mx-auto size-24 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 3h12v18l-6-4-6 4V3Z"/>
                </svg>
                <h2 class="mt-6 text-xl font-semibold">{{ __('Belum ada yang tersimpan') }}</h2>
                <p class="mt-2 text-sm text-slate-600">{{ __('Tekan ikon simpan pada produk atau toko untuk menyimpannya di sini.') }}</p>
                <a href="{{ route('katalog') }}" class="mt-8 inline-block rounded-xl bg-[#ea580c] px-8 py-3 font-semibold text-white shadow-md hover:bg-[#c2410c]">
                    {{ __('Lihat Semua') }}
                </a>
            </div>
        </div>

        <div role="tabpanel" data-panel="toko" class="mt-10 hidden">
            <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3 xl:gap-7">
                @foreach ($toko as $item)
                    @include('partials.kartu-toko', ['item' => $item])
                @endforeach
            </div>
            <div data-kosong class="hidden py-20 text-center">
                <svg class="mx-auto size-24 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 3h12v18l-6-4-6 4V3Z"/>
                </svg>
                <h2 class="mt-6 text-xl font-semibold">{{ __('Belum ada toko tersimpan') }}</h2>
                <p class="mt-2 text-sm text-slate-600">{{ __('Tekan ikon simpan pada toko untuk menyimpannya di sini.') }}</p>
                <a href="{{ route('toko') }}" class="mt-8 inline-block rounded-xl bg-[#ea580c] px-8 py-3 font-semibold text-white shadow-md hover:bg-[#c2410c]">
                    {{ __('Lihat Semua') }}
                </a>
            </div>
        </div>
    </div>
@endsection
