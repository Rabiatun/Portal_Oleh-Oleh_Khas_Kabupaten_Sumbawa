@extends('layouts.panel-toko')

@section('title', 'Edit Profil & Lokasi')

@section('content')
    @php
        $input = 'mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm font-normal placeholder:text-slate-400';
        $kartu = 'rounded-2xl border border-slate-200 bg-white p-4 sm:p-5';
    @endphp

    <div class="flex flex-wrap items-end justify-between gap-2">
        <div>
            <h1 class="text-2xl font-bold sm:text-3xl">Edit Profil &amp; Lokasi</h1>
            <p class="mt-1 text-sm text-slate-600">Perbarui informasi toko dan bantu pembeli menemukan lokasi Anda.</p>
        </div>
        <p class="text-xs"><span class="text-red-600">*</span> Wajib diisi</p>
    </div>

    <form method="post" data-form-demo class="mt-6">
        @csrf
        <div class="grid items-start gap-5 xl:grid-cols-[1.2fr_1fr]">
            <section class="{{ $kartu }}">
                <h2 class="font-semibold">Profil toko</h2>
                <p class="text-xs text-slate-500">Informasi yang ditampilkan di halaman toko pada portal.</p>
                <div class="mt-5 grid gap-4 border-t border-slate-100 pt-5 sm:grid-cols-2">
                    <label class="text-xs font-semibold sm:col-span-2">Nama toko <span class="text-red-600">*</span>
                        <input name="nama" required value="{{ $toko['nama'] }}" class="{{ $input }}"></label>
                    <label class="text-xs font-semibold sm:col-span-2">Deskripsi toko
                        <textarea name="deskripsi" rows="3" placeholder="Ceritakan produk khas dan keunikan toko Anda." class="{{ $input }}">{{ $toko['deskripsi'] }}</textarea></label>
                    <label class="text-xs font-semibold">Nomor WhatsApp
                        <input name="whatsapp" type="tel" pattern="(\+62|62|0)8[0-9 \-]{7,16}" title="Contoh: 0812 3456 7890" value="{{ $toko['whatsapp'] }}" placeholder="Contoh: 0812 3456 7890" class="{{ $input }}"></label>
                    <label class="text-xs font-semibold">Jam operasional
                        <input name="jam" value="{{ $toko['jam'] }}" placeholder="Contoh: Senin–Sabtu, 08.00–17.00" class="{{ $input }}"></label>
                </div>
                <div class="mt-4 rounded-xl bg-brand-50 p-3 text-xs">
                    <p class="font-semibold">Kontak toko ditampilkan ke pembeli</p>
                    <p class="mt-1 text-slate-600">Gunakan nomor usaha yang bisa dihubungi pembeli.</p>
                </div>
            </section>

            <section class="{{ $kartu }}">
                <h2 class="font-semibold">Lokasi toko</h2>
                <p class="text-xs text-slate-500">Tambahkan alamat dan tentukan titik toko di peta.</p>
                <div class="mt-5 border-t border-slate-100 pt-5">
                    <label class="block text-xs font-semibold">Alamat lengkap <span class="text-red-600">*</span>
                        <input name="alamat" required value="{{ $toko['alamat'] }}" class="{{ $input }}"></label>
                    <p class="mt-4 text-xs font-semibold">Titik lokasi</p>
                    <div class="relative mt-1.5 h-40 overflow-hidden rounded-xl border border-slate-200 bg-[#e3ebe1]">
                        <svg class="absolute inset-0 size-full text-white" viewBox="0 0 400 160" preserveAspectRatio="xMidYMid slice" fill="none" stroke="currentColor" stroke-width="7"><path d="M0 40 400 120M0 135 400 25M110 0l40 160M290 0l-35 160"/></svg>
                        <span class="absolute left-2 top-2 rounded-md bg-white px-2 py-1 text-[10px] font-semibold text-slate-600">PETA ILUSTRATIF</span>
                        <span class="absolute left-1/2 top-1/2 grid size-9 -translate-x-1/2 -translate-y-1/2 place-items-center rounded-xl bg-brand-700 text-white shadow">
                            <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linejoin="round" d="M12 21s7-6.200 7-12a7 7 0 1 0-14 0c0 5.800 7 12 7 12Z"/><circle cx="12" cy="9" r="2.500"/></svg>
                        </span>
                        <span data-label-titik class="absolute inset-x-0 bottom-2 mx-auto w-fit rounded-md bg-white px-2 py-1 text-[11px] font-semibold">Titik belum diatur</span>
                    </div>
                    <input type="hidden" name="lat" value="{{ $toko['lat'] }}">
                    <input type="hidden" name="lng" value="{{ $toko['lng'] }}">
                    <div class="mt-3 flex flex-wrap items-center justify-between gap-2">
                        <p class="text-xs text-slate-500">Tentukan titik agar pembeli mudah menemukan toko.</p>
                        <button type="button" data-modal-open="modal-titik" class="rounded-xl border border-slate-200 px-3 py-2 text-xs font-semibold text-brand-700 hover:bg-brand-50">Atur Titik Lokasi</button>
                    </div>
                </div>
            </section>
        </div>

        <p data-pesan role="status" class="mt-5 hidden rounded-xl bg-accent-50 p-3 text-sm text-accent-800"></p>
        <div class="mt-5 flex flex-col gap-3 {{ $kartu }} sm:flex-row sm:items-center">
            <div class="flex-1">
                <p class="text-xs font-semibold">Periksa sebelum menyimpan</p>
                <p class="text-xs text-slate-500">Perubahan profil dan lokasi akan terlihat di portal publik.</p>
            </div>
            <a href="{{ route('panel.dashboard') }}" class="rounded-xl px-4 py-2 text-center text-xs font-semibold text-slate-600 hover:bg-slate-100">Batal</a>
            <button class="rounded-xl bg-[#b4f8b8] px-4 py-2 text-xs font-semibold text-[#123d2d] hover:brightness-95">Simpan Perubahan</button>
        </div>
    </form>

    <dialog id="modal-titik" class="w-[calc(100%-2rem)] max-w-md rounded-2xl p-6 shadow-xl backdrop:bg-black/50">
        <h2 class="text-lg font-semibold">Atur titik lokasi</h2>
        <p class="mt-2 text-sm text-slate-600">Di Google Maps, klik kanan lokasi toko, klik angka koordinatnya untuk menyalin, lalu paste di sini.</p>
        <label class="mt-4 block text-xs font-semibold">Koordinat (latitude, longitude)
            <input data-koordinat placeholder="-8.4932, 117.4202" class="{{ $input }}"></label>
        <p data-koordinat-error role="alert" class="mt-2 hidden text-xs text-red-700">Format belum sesuai. Contoh: -8.4932, 117.4202</p>
        <a href="https://www.google.com/maps/@-8.4932,117.4202,13z" target="_blank" rel="noopener" class="mt-3 inline-block text-xs font-semibold text-brand-700 underline">Buka Google Maps</a>
        <div class="mt-6 flex justify-end gap-2">
            <button type="button" data-modal-close class="rounded-xl px-4 py-2 text-sm font-semibold text-slate-600 hover:bg-slate-100">Batal</button>
            <button type="button" data-pakai-titik class="rounded-xl bg-[#123d2d] px-4 py-2 text-sm font-semibold text-white">Pakai titik ini</button>
        </div>
    </dialog>
@endsection
