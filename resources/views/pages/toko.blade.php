@extends('layouts.public')

@section('title', __('Toko'))

@section('content')
    <div class="mx-auto max-w-[1800px] px-4 py-10 sm:px-8 lg:py-14">
        <h1 class="text-2xl font-semibold sm:text-3xl">{{ __('Toko') }}</h1>
        <p class="mt-1 text-sm text-slate-600 sm:text-base">{{ __('Toko resmi yang telah mendapat verifikasi Oleh-Oleh Khas Sumbawa') }}</p>

        <form data-filter="toko" class="mx-auto mt-8 flex max-w-[1560px] flex-col gap-3 rounded-2xl border border-slate-200 bg-[#f5f2eb] p-3 shadow-md sm:flex-row">
            <input type="search" name="q"
                   placeholder="{{ __('Cari nama toko...') }}"
                   aria-label="{{ __('Cari nama toko...') }}"
                   class="min-w-0 flex-1 rounded-xl border border-slate-200 bg-white px-4 py-3 text-slate-900 shadow-inner placeholder:text-slate-400">
            <button class="rounded-xl border border-slate-200 bg-white px-10 py-3 font-semibold text-brand-700 shadow hover:bg-brand-50">
                {{ __('Cari') }}
            </button>
        </form>

        <div class="mt-10 grid gap-5 md:grid-cols-2 xl:grid-cols-3 xl:gap-7">
            @foreach ($toko as $item)
                @include('partials.kartu-toko', ['item' => $item])
            @endforeach
        </div>

        <div data-kosong class="hidden py-20 text-center">
            <svg class="mx-auto size-24 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 10l1-6h14l1 6M5 10v10h14V10M9 20v-6h6v6"/></svg>
            <p class="mt-4 text-lg font-semibold">{{ __('Toko tidak ditemukan') }}</p>
            <p class="mt-1 text-sm text-slate-600">{{ __('Coba cari dengan nama toko yang lain.') }}</p>
        </div>
    </div>
@endsection
