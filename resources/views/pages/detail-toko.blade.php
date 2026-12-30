@extends('layouts.public')

@section('title', $toko['nama'])

@section('content')
    <div class="mx-auto max-w-[1800px] px-4 py-10 sm:px-8 lg:py-14">
        {{-- Breadcrumb --}}
        <a href="{{ route('toko') }}" class="inline-flex items-center gap-2 text-sm font-medium text-brand-700 hover:underline">
            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
            {{ __('Kembali ke daftar toko') }}
        </a>

        {{-- Header Profil Toko --}}
        <div class="mt-6 rounded-2xl border border-slate-200 bg-brand-50 p-5 sm:p-7">
            <div class="flex flex-wrap items-start gap-4">
                <span class="grid size-20 shrink-0 place-items-center rounded-2xl bg-brand-600 text-5xl font-bold text-white sm:size-24">
                    {{ mb_substr(str_replace('UD. ', 'U', $toko['nama']), 0, 1) }}
                </span>
                <div class="min-w-0 flex-1">
                    <p class="text-xs font-semibold uppercase tracking-widest text-slate-500">{{ __('Detail Toko') }}</p>
                    <h1 class="mt-1 text-2xl font-bold leading-snug sm:text-3xl">{{ $toko['nama'] }}</h1>
                    <p class="mt-2 flex items-center gap-1.5 text-sm font-semibold text-[#219c27]">
                        <svg class="size-4" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20Zm-1.2 14.2-4-4 1.4-1.4 2.6 2.6 5-5 1.4 1.4-6.4 6.4Z"/></svg>
                        {{ __('Terverifikasi') }}
                    </p>
                </div>
                @include('partials.tombol-simpan', ['tipe' => 'toko', 'id' => $toko['id']])
            </div>
        </div>

        {{-- Tiga Kartu Parameter Usaha --}}
        <div class="mt-5 grid gap-4 sm:grid-cols-3">
            <div class="rounded-2xl border border-slate-200 bg-white p-5">
                <h2 class="text-xs font-bold uppercase tracking-widest text-slate-500">{{ __('Tentang toko') }}</h2>
                <p class="mt-3 text-sm leading-relaxed text-slate-700">{{ $toko['deskripsi'] }}</p>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-5">
                <h2 class="text-xs font-bold uppercase tracking-widest text-slate-500">{{ __('Alamat toko') }}</h2>
                <p class="mt-3 flex items-start gap-2 text-sm text-slate-700">
                    <svg class="mt-0.5 size-5 shrink-0 text-brand-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linejoin="round" d="M12 21s7-6.2 7-12a7 7 0 1 0-14 0c0 5.8 7 12 7 12Z"/><circle cx="12" cy="9" r="2.5"/></svg>
                    {{ $toko['alamat'] }}
                </p>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-5">
                <h2 class="text-xs font-bold uppercase tracking-widest text-slate-500">{{ __('Kontak toko') }}</h2>
                <div class="mt-3">
                    @php
                        // Nomor WhatsApp dummy per toko
                        $wa = [
                            1 => '6281234567890',
                            2 => '6281234567891',
                            3 => '6281234567892',
                            4 => '6281234567893',
                            5 => '6281234567894',
                            6 => '6281234567895',
                        ][$toko['id']] ?? '6281234567890';
                        $pesanWa = urlencode("Halo, saya tertarik dengan produk oleh-oleh dari " . $toko['nama'] . ". Boleh saya tanya-tanya lebih lanjut?");
                    @endphp
                    <a href="https://wa.me/{{ $wa }}?text={{ $pesanWa }}"
                       target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center gap-2 rounded-xl bg-[#25d366] px-5 py-2.5 text-sm font-semibold text-white shadow hover:brightness-95">
                        <svg class="size-5" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
                        {{ __('Hubungi via WhatsApp') }}
                    </a>
                </div>
            </div>
        </div>

        {{-- Katalog Produk Toko --}}
        <section class="mt-10">
            <div class="flex items-center justify-between gap-3">
                <h2 class="text-xl font-semibold sm:text-2xl">{{ __('Produk toko') }}</h2>
                <span class="text-sm text-slate-500">{{ count($produk) }} {{ __('produk') }}</span>
            </div>

            @if (count($produk) > 0)
                <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 xl:gap-7">
                    @foreach ($produk as $item)
                        @include('partials.kartu-produk', ['item' => $item])
                    @endforeach
                </div>
            @else
                <div class="mt-8 rounded-2xl border border-slate-200 bg-white py-16 text-center">
                    <p class="text-slate-600">Toko ini belum memiliki produk yang terdaftar.</p>
                </div>
            @endif
        </section>
    </div>
@endsection
