<article data-card data-kartu-toko data-nama="{{ $item['nama'] }}" data-deskripsi="{{ $item['deskripsi'] }}" data-alamat="{{ $item['alamat'] }}" data-harga="{{ $item['jumlah'] }} Produk" data-kategori="Toko Terverifikasi"
         class="flex flex-col rounded-2xl border border-slate-200 bg-brand-50 p-5 shadow-md">
    <div class="flex items-start gap-4">
        <span class="grid size-16 shrink-0 place-items-center rounded-2xl bg-brand-600 text-4xl font-bold text-white">{{ mb_substr(str_replace('UD. ', 'U', $item['nama']), 0, 1) }}</span>
        <div class="min-w-0 flex-1">
            <h3 class="font-semibold leading-snug">{{ $item['nama'] }}</h3>
            <p class="mt-1 flex items-center gap-1.5 text-sm text-[#219c27]">
                <svg class="size-4" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20Zm-1.200 14.200-4-4 1.400-1.400 2.600 2.600 5-5 1.400 1.400-6.400 6.400Z"/></svg>
                {{ __('Terverifikasi') }}
            </p>
        </div>
        @include('partials.tombol-simpan', ['tipe' => 'toko', 'id' => $item['id']])
    </div>
    <p class="mt-4 text-sm text-slate-700">{{ $item['deskripsi'] }}</p>
    <p class="mt-4 flex items-start gap-2 text-sm">
        <svg class="size-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linejoin="round" d="M12 21s7-6.2 7-12a7 7 0 1 0-14 0c0 5.800 7 12 7 12Z"/><circle cx="12" cy="9" r="2.5"/></svg>
        {{ $item['alamat'] }}
    </p>
    <div class="mt-auto flex items-center justify-between pt-4">
        <span class="text-sm">{{ $item['jumlah'] }} Produk</span>
        <a href="{{ route('toko.detail', $item['id']) }}" class="rounded-lg border border-accent-100 bg-[#ffe8d3] px-3 py-2 text-xs font-medium text-accent-800 hover:bg-accent-100">{{ __('Lihat Detail') }}</a>
    </div>
</article>
