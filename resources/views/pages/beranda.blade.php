@extends('layouts.public')

@section('title', __('Beranda'))

@section('content')
    {{-- Hero Section dengan Slideshow Produk --}}
    @php
        $slides = collect($produk)->map(fn($p) => [
            'gambar' => asset('images/produk/' . $p['gambar'] . '.webp'),
            'nama'   => $p['nama'],
            'harga'  => 'Rp ' . number_format($p['harga'], 0, ',', '.'),
            'url'    => route('produk.detail', $p['id']),
        ])->values()->all();
    @endphp

    <section class="relative isolate overflow-hidden" aria-label="{{ __('Produk unggulan') }}">

        {{-- Slide backgrounds --}}
        <div id="hero-slides" class="absolute inset-0 -z-20">
            @foreach ($slides as $i => $slide)
                <div class="hero-slide absolute inset-0 transition-opacity duration-700 ease-in-out {{ $i === 0 ? 'opacity-100' : 'opacity-0' }}">
                    <img src="{{ $slide['gambar'] }}" alt="{{ $slide['nama'] }}" class="size-full object-cover">
                </div>
            @endforeach
        </div>

        <div class="absolute inset-0 -z-10 bg-gradient-to-b from-black/65 via-black/45 to-black/65"></div>

        {{-- Label produk pojok kiri bawah --}}
        <div class="absolute bottom-6 left-4 z-10 sm:left-8">
            <p class="text-[11px] font-semibold uppercase tracking-widest text-white/70">{{ __('Produk unggulan') }}</p>
            <p id="hero-label-nama" class="mt-0.5 max-w-xs truncate text-sm font-semibold text-white drop-shadow sm:text-base">
                {{ $slides[0]['nama'] ?? '' }}
            </p>
            <p id="hero-label-harga" class="text-xs font-medium text-[#fcd34d] drop-shadow">
                {{ $slides[0]['harga'] ?? '' }}
            </p>
        </div>

        {{-- Dot indicators --}}
        <div class="absolute bottom-6 right-4 z-10 flex gap-1.5 sm:right-8">
            @foreach ($slides as $i => $_)
                <button type="button"
                    class="hero-dot size-2 rounded-full transition-all duration-300 {{ $i === 0 ? 'scale-125 bg-white' : 'bg-white/40 hover:bg-white/70' }}"
                    aria-label="Slide {{ $i + 1 }}" data-index="{{ $i }}"></button>
            @endforeach
        </div>

        {{-- Konten utama --}}
        <div class="mx-auto flex min-h-[32rem] max-w-5xl flex-col items-center justify-center px-4 py-20 text-center text-white lg:min-h-[40rem]">
            <h1 class="text-3xl font-bold drop-shadow sm:text-5xl lg:text-6xl">
                {{ __('Temukan Oleh-Oleh Khas Sumbawa') }}
            </h1>
            <p class="mt-5 max-w-3xl text-base font-semibold drop-shadow sm:text-xl">
                {{ __('Portal resmi produk oleh-oleh autentik dan berkualitas langsung dari penjual terpercaya Kabupaten Sumbawa.') }}
            </p>
            <form action="{{ route('katalog') }}" class="mt-8 flex w-full max-w-3xl flex-col gap-3 rounded-2xl bg-white/20 p-3 shadow-lg backdrop-blur sm:flex-row">
                <input type="search" name="q"
                       placeholder="{{ __('Cari produk, toko, atau kategori...') }}"
                       aria-label="{{ __('Cari') }}"
                       class="min-w-0 flex-1 rounded-xl bg-white px-4 py-3 text-slate-900 placeholder:text-slate-400 sm:text-lg">
                <button class="rounded-xl bg-[#d97706] px-8 py-3 font-semibold text-white shadow hover:bg-[#b45309] sm:text-lg">
                    {{ __('Cari') }}
                </button>
            </form>
            <dl class="mt-8 flex gap-6 sm:gap-12">
                <div class="flex flex-col-reverse">
                    <dt class="text-xs font-medium text-white/80 sm:text-sm">{{ __('Produk') }}</dt>
                    <dd class="text-4xl font-bold sm:text-5xl">{{ $jumlahProduk }}</dd>
                </div>
                <div class="flex flex-col-reverse">
                    <dt class="text-xs font-medium text-white/80 sm:text-sm">{{ __('Toko Terverifikasi') }}</dt>
                    <dd class="text-4xl font-bold sm:text-5xl">{{ count($toko) }}</dd>
                </div>
                <div class="flex flex-col-reverse">
                    <dt class="text-xs font-medium text-white/80 sm:text-sm">{{ __('Kategori') }}</dt>
                    <dd class="text-4xl font-bold sm:text-5xl">{{ count($kategori) }}</dd>
                </div>
            </dl>
        </div>
    </section>

    {{-- Script slideshow --}}
    <script>
    (function () {
        const slides     = document.querySelectorAll('.hero-slide');
        const dots       = document.querySelectorAll('.hero-dot');
        const labelNama  = document.getElementById('hero-label-nama');
        const labelHarga = document.getElementById('hero-label-harga');
        const data       = @json(array_map(fn($s) => ['nama' => $s['nama'], 'harga' => $s['harga']], $slides));
        let aktif = 0, timer = null;

        function tampilSlide(idx) {
            slides.forEach((s, i) => {
                s.classList.toggle('opacity-100', i === idx);
                s.classList.toggle('opacity-0',   i !== idx);
            });
            dots.forEach((d, i) => {
                d.classList.toggle('bg-white',    i === idx);
                d.classList.toggle('scale-125',   i === idx);
                d.classList.toggle('bg-white/40', i !== idx);
                d.classList.toggle('scale-100',   i !== idx);
            });
            if (labelNama && data[idx]) {
                labelNama.style.opacity = '0';
                labelHarga.style.opacity = '0';
                setTimeout(() => {
                    labelNama.textContent    = data[idx].nama;
                    labelHarga.textContent   = data[idx].harga;
                    labelNama.style.opacity  = '1';
                    labelHarga.style.opacity = '1';
                }, 250);
            }
            aktif = idx;
        }

        function mulai() { timer = setInterval(() => tampilSlide((aktif + 1) % slides.length), 4000); }
        function reset()  { clearInterval(timer); mulai(); }

        dots.forEach(d => d.addEventListener('click', () => { tampilSlide(Number(d.dataset.index)); reset(); }));
        if (slides.length > 1) mulai();
    })();
    </script>

    <div class="mx-auto max-w-[1800px] px-4 sm:px-8">
        {{-- Filter Kategori --}}
        <nav aria-label="{{ __('Kategori') }}" class="flex gap-3 overflow-x-auto py-6 xl:justify-center">
            <a href="{{ route('katalog') }}" class="shrink-0 rounded-xl bg-[#ea580c] px-5 py-2.5 text-sm font-medium text-white shadow hover:bg-[#c2410c]">
                {{ __('Semua Kategori') }}
            </a>
            @foreach ($kategori as $nama)
                <a href="{{ route('katalog', ['kategori' => $nama]) }}" class="shrink-0 rounded-xl border border-accent-100 bg-[#fff4e5] px-5 py-2.5 text-sm font-medium text-accent-800 shadow hover:bg-accent-100">
                    {{ $nama }}
                </a>
            @endforeach
        </nav>

        {{-- Produk Unggulan --}}
        <section class="pb-16 pt-4">
            <h2 class="text-2xl font-semibold sm:text-3xl">{{ __('Produk Unggulan') }}</h2>
            <p class="mt-1 text-sm text-slate-600 sm:text-base">{{ __('Pilihan produk oleh-oleh khas Sumbawa yang sudah terverifikasi') }}</p>
            <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 xl:gap-7">
                @foreach ($produk as $item)
                    @include('partials.kartu-produk', ['item' => $item])
                @endforeach
            </div>
            <div class="mt-10 text-center">
                <a href="{{ route('katalog') }}" class="inline-block rounded-xl bg-[#ea580c] px-8 py-3 font-semibold text-white shadow-md hover:bg-[#c2410c]">
                    {{ __('Lihat Semua') }} →
                </a>
            </div>
        </section>
    </div>

    {{-- Toko Terpercaya --}}
    <section class="bg-[#f0f7f3] py-12 sm:py-16">
        <div class="mx-auto max-w-[1800px] px-4 sm:px-8">
            <div class="flex flex-wrap items-end justify-between gap-3">
                <div>
                    <h2 class="text-2xl font-semibold sm:text-3xl">{{ __('Toko Terpercaya') }}</h2>
                    <p class="mt-1 text-sm text-slate-600 sm:text-base">{{ __('Toko resmi yang telah mendapat verifikasi Oleh-Oleh Khas Sumbawa') }}</p>
                </div>
                <a href="{{ route('toko') }}" class="font-semibold text-brand-700 hover:underline">{{ __('Lihat Semua') }} →</a>
            </div>
            <div class="mt-8 grid gap-5 md:grid-cols-2 xl:grid-cols-3 xl:gap-7">
                @foreach ($toko as $item)
                    @include('partials.kartu-toko', ['item' => $item])
                @endforeach
            </div>
        </div>
    </section>

    {{-- CTA Daftar Toko --}}
    <div class="py-10 sm:py-16">
        <section class="bg-brand-700 px-4 py-16 text-center text-white sm:py-20">
            <h2 class="text-2xl font-bold sm:text-4xl lg:text-5xl">{{ __('Punya Toko Oleh-Oleh Khas Sumbawa?') }}</h2>
            <p class="mt-4 text-base sm:text-xl">{{ __('Daftarkan toko Anda dan jangkau lebih banyak pembeli dari seluruh Indonesia.') }}</p>
            <div class="mt-9 flex flex-col justify-center gap-4 sm:flex-row sm:gap-8">
                <a href="{{ route('daftar-toko') }}" class="rounded-xl bg-[#ea580c] px-6 py-3 font-semibold shadow-md hover:bg-[#c2410c]">
                    {{ __('Daftar Toko Sekarang') }}
                </a>
                <button type="button" data-modal-open="modal-login" class="rounded-xl border border-white/50 bg-white/10 px-6 py-3 font-semibold hover:bg-white/20">
                    {{ __('Login Toko') }}
                </button>
            </div>
        </section>
    </div>
@endsection
