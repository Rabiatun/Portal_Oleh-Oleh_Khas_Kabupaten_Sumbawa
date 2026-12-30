@php
    // Deskripsi mengikuti bahasa aktif; nama produk/toko tetap ditampilkan asli.
    $deskripsi = app()->getLocale() === 'en' && ! empty($item['deskripsi_en'])
        ? $item['deskripsi_en']
        : $item['deskripsi'];
@endphp
<article data-card data-produk
         data-nama="{{ $item['nama'] }}" data-kategori="{{ $item['kategori'] }}" data-toko="{{ $item['toko'] }}"
         data-deskripsi="{{ $deskripsi }}" data-harga="Rp {{ number_format($item['harga'], 0, ',', '.') }}"
         data-gambar="{{ asset('images/produk/' . $item['gambar'] . '.webp') }}"
         class="flex flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-md">
    <div class="relative">
        <img src="{{ asset('images/produk/' . $item['gambar'] . '.webp') }}" alt="{{ $item['nama'] }}" loading="lazy" class="aspect-[3/2] w-full object-cover">
        <div class="absolute right-3 top-3">
            @include('partials.tombol-simpan', ['tipe' => 'produk', 'id' => $item['id']])
        </div>
    </div>
    <div class="flex flex-1 flex-col p-4">
        <span class="self-start rounded-lg border border-accent-100 bg-accent-50 px-3 py-1 text-xs font-medium text-accent-800">{{ $item['kategori'] }}</span>
        <h3 class="mt-3 font-semibold leading-snug">{{ $item['nama'] }}</h3>
        <p class="mt-2 line-clamp-3 text-sm text-slate-600">{{ $deskripsi }}</p>
        <div class="mt-auto flex items-center justify-between gap-2 pt-4">
            <span class="font-semibold text-accent-800">Rp {{ number_format($item['harga'], 0, ',', '.') }}</span>
            <a href="{{ route('produk.detail', $item['id']) }}" class="rounded-lg border border-[#57b236]/30 bg-[#e5ffeb] px-3 py-2 text-xs font-medium text-[#1b7f20] hover:bg-[#d2f7da]">{{ __('Lihat Detail') }}</a>
        </div>
    </div>
</article>
