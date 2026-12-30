@extends('layouts.panel-toko')

@section('title', 'Produk Saya')

@section('content')
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold sm:text-3xl">Produk Saya</h1>
            <p class="mt-1 text-sm text-slate-600">Cari, ubah, atau hapus produk di katalog toko Anda.</p>
        </div>
        <a href="{{ route('panel.produk.create') }}" class="rounded-xl bg-[#b4f8b8] px-4 py-2.5 text-sm font-semibold text-[#123d2d] hover:brightness-95">+ Tambah Produk</a>
    </div>

    <section data-daftar-produk class="mt-6 rounded-2xl border border-slate-200 bg-white p-4 sm:p-5">
        <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
            <input type="search" data-cari placeholder="Cari nama produk..." aria-label="Cari nama produk" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm md:max-w-sm">
            <div class="flex gap-1 rounded-xl bg-[#f5f5f0] p-1">
                @foreach (['Semua', 'Tayang', 'Draf'] as $status)
                    <button type="button" data-status-filter="{{ $status }}" aria-pressed="{{ $status === 'Semua' ? 'true' : 'false' }}" class="flex-1 rounded-lg px-4 py-1.5 text-sm font-medium text-slate-600 aria-pressed:bg-[#123d2d] aria-pressed:text-white">{{ $status }}</button>
                @endforeach
            </div>
        </div>

        <ul class="mt-4 divide-y divide-slate-100">
            @foreach ($produk as $p)
                <li data-baris data-nama="{{ $p['nama'] }}" data-status="{{ $p['status'] }}" class="grid grid-cols-[3.5rem_1fr] items-center gap-3 py-3 md:grid-cols-[3.5rem_2fr_1.5fr_1fr_5rem_auto]">
                    <img src="{{ asset('images/produk/' . $p['gambar'] . '.webp') }}" alt="" loading="lazy" class="size-14 rounded-xl object-cover">
                    <div class="min-w-0">
                        <p class="text-sm font-semibold">{{ $p['nama'] }}</p>
                        <p class="text-xs text-slate-500 md:hidden">{{ $p['kategori'] }} · Rp {{ number_format($p['harga'], 0, ',', '.') }}</p>
                    </div>
                    <span class="hidden text-xs text-slate-500 md:block">{{ $p['kategori'] }}</span>
                    <span class="hidden text-sm font-medium md:block">Rp {{ number_format($p['harga'], 0, ',', '.') }}</span>
                    <span class="col-start-2 w-16 rounded-lg px-2 py-1 text-center text-xs font-semibold md:col-start-auto {{ $p['status'] === 'Tayang' ? 'bg-brand-50 text-brand-700' : 'bg-accent-50 text-accent-800' }}">{{ $p['status'] }}</span>
                    <div class="col-start-2 flex gap-2 md:col-start-auto">
                        <a href="{{ route('panel.produk.edit', $p['id']) }}" class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-semibold text-brand-700 hover:bg-brand-50">Edit</a>
                        <button type="button" data-hapus class="rounded-lg border border-red-200 px-3 py-2 text-xs font-semibold text-red-700 hover:bg-red-50">Hapus</button>
                    </div>
                </li>
            @endforeach
        </ul>

        <div data-kosong class="hidden py-14 text-center">
            <p class="font-semibold">Tidak ada produk</p>
            <p class="mt-1 text-sm text-slate-600">Coba kata kunci atau status yang lain.</p>
        </div>
    </section>

    <p data-info role="status" class="mt-4 hidden rounded-xl bg-accent-50 p-3 text-sm text-accent-800"></p>

    <dialog id="modal-hapus" class="w-[calc(100%-2rem)] max-w-sm rounded-2xl p-6 shadow-xl backdrop:bg-black/50">
        <h2 class="text-lg font-semibold">Hapus produk?</h2>
        <p class="mt-2 text-sm text-slate-600"><strong data-hapus-nama class="text-slate-900"></strong> akan dihapus dari katalog toko Anda.</p>
        <div class="mt-6 flex justify-end gap-2">
            <button type="button" data-modal-close class="rounded-xl px-4 py-2 text-sm font-semibold text-slate-600 hover:bg-slate-100">Batal</button>
            {{-- Tahap backend: ganti dengan form @method('DELETE') --}}
            <button type="button" data-hapus-ya class="rounded-xl bg-red-700 px-4 py-2 text-sm font-semibold text-white hover:bg-red-800">Hapus</button>
        </div>
    </dialog>
@endsection
