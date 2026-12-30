@php
    $input = 'mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm font-normal placeholder:text-slate-400';
    $kartu = 'rounded-2xl border border-slate-200 bg-white p-4 sm:p-5';
@endphp

<div class="flex flex-wrap items-end justify-between gap-2">
    <div>
        <h1 class="text-2xl font-bold sm:text-3xl">{{ $judul }}</h1>
        <p class="mt-1 text-sm text-slate-600">{{ $subjudul }}</p>
    </div>
    <p class="text-xs"><span class="text-red-600">*</span> Wajib diisi</p>
</div>

{{-- Tahap backend: tambahkan action, @method('PUT') untuk edit, dan validasi ulang di server --}}
<form method="post" enctype="multipart/form-data" data-form-produk class="mt-6">
    @csrf
    <div class="grid items-start gap-5 xl:grid-cols-[1.7fr_1fr]">
        <section class="{{ $kartu }}">
            <h2 class="font-semibold">Informasi produk</h2>
            <p class="text-xs text-slate-500">Isi detail yang akan dilihat pembeli di katalog.</p>
            <div class="mt-5 grid gap-4 border-t border-slate-100 pt-5 sm:grid-cols-2">
                <label class="text-xs font-semibold sm:col-span-2">Nama produk <span class="text-red-600">*</span>
                    <input name="nama" required value="{{ $item['nama'] ?? '' }}" placeholder="Contoh: Madu Hutan Sumbawa" class="{{ $input }}"></label>
                <label class="text-xs font-semibold">Kategori <span class="text-red-600">*</span>
                    <select name="kategori" required class="{{ $input }}">
                        <option value="">Pilih kategori</option>
                        @foreach ($kategori as $opsi)
                            <option {{ ($item['kategori'] ?? '') === $opsi ? 'selected' : '' }}>{{ $opsi }}</option>
                        @endforeach
                    </select></label>
                <label class="text-xs font-semibold">Harga (Rp) <span class="text-red-600">*</span>
                    <input name="harga" type="number" required min="1" step="1" inputmode="numeric" value="{{ $item['harga'] ?? '' }}" placeholder="0" class="{{ $input }}"></label>
                <label class="text-xs font-semibold">Satuan penjualan <span class="text-red-600">*</span>
                    <select name="satuan" required class="{{ $input }}">
                        <option value="">Pilih satuan, misalnya botol</option>
                        @foreach ($satuan as $opsi)
                            <option {{ ($item['satuan'] ?? '') === $opsi ? 'selected' : '' }}>{{ $opsi }}</option>
                        @endforeach
                    </select></label>
                <label class="text-xs font-semibold">Berat atau isi bersih
                    <input name="berat" value="{{ $item['berat'] ?? '' }}" placeholder="Contoh: 250 ml" class="{{ $input }}"></label>
                <label class="text-xs font-semibold sm:col-span-2">Deskripsi produk <span class="text-red-600">*</span>
                    <textarea name="deskripsi" required maxlength="500" rows="4" placeholder="Ceritakan bahan, rasa, atau keunikan produk Anda." class="{{ $input }}">{{ $item['deskripsi'] ?? '' }}</textarea>
                    <span class="mt-1 flex justify-between gap-2 font-normal text-slate-500"><span>Tulis informasi yang membantu pembeli memilih produk.</span><span><span data-hitung>0</span>/500</span></span></label>
            </div>
        </section>

        <div class="space-y-5">
            <section class="{{ $kartu }}">
                <h2 class="font-semibold">Foto produk</h2>
                <p class="text-xs text-slate-500">Tambahkan foto yang memperlihatkan produk dengan jelas.</p>
                <div data-dropzone class="mt-4 rounded-xl border border-dashed border-brand-600/30 bg-brand-50/50 px-4 py-8 text-center data-[aktif]:bg-brand-50">
                    <p class="text-sm font-semibold">Seret dan lepas foto di sini</p>
                    <p class="mt-1 text-xs text-slate-500">JPG, PNG, atau WEBP · Maks. 5 MB per foto</p>
                    <label class="mt-3 inline-block cursor-pointer rounded-xl border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-brand-700 hover:bg-brand-50">Pilih Foto
                        <input type="file" name="foto[]" multiple accept=".jpg,.jpeg,.png,.webp" class="sr-only" data-foto></label>
                </div>
                <ul data-preview class="mt-3 grid grid-cols-3 gap-2">
                    @if ($item)
                        <li data-foto-lama class="relative">
                            <img src="{{ asset('images/produk/' . $item['gambar'] . '.webp') }}" alt="Foto produk saat ini" class="aspect-square w-full rounded-xl object-cover">
                            <button type="button" data-hapus-foto-lama aria-label="Hapus foto" class="absolute right-1 top-1 grid size-7 place-items-center rounded-full bg-black/60 text-white">×</button>
                        </li>
                    @endif
                </ul>
                <p class="mt-3 text-xs text-slate-500"><span class="text-red-600">*</span> Unggah 1–5 foto. Foto pertama jadi foto utama.</p>
            </section>
            <section class="rounded-2xl border border-brand-600/15 bg-brand-50 p-4">
                <h2 class="text-sm font-semibold text-brand-700">Sebelum dipublikasikan</h2>
                <p class="mt-1 text-xs text-slate-700">Produk yang dipublikasikan langsung tampil di portal. Jika belum siap, simpan sebagai draf dan lanjutkan nanti.</p>
            </section>
        </div>
    </div>

    <p data-info role="status" class="mt-5 hidden rounded-xl bg-accent-50 p-3 text-sm text-accent-800"></p>
    <div class="mt-5 flex flex-col gap-3 {{ $kartu }} sm:flex-row sm:items-center">
        <div class="flex-1">
            <p class="text-xs font-semibold">{{ $item ? 'Selesai mengubah produk?' : 'Siap menambahkan produk?' }}</p>
            <p class="text-xs text-slate-500">Draf tidak akan tampil di portal.</p>
        </div>
        <a href="{{ route('panel.produk.index') }}" class="rounded-xl px-4 py-2 text-center text-xs font-semibold text-slate-600 hover:bg-slate-100">Batal</a>
        <button name="status" value="Draf" formnovalidate class="rounded-xl border border-slate-200 px-4 py-2 text-xs font-semibold text-brand-700 hover:bg-brand-50">Simpan Draf</button>
        <button name="status" value="Tayang" class="rounded-xl bg-[#b4f8b8] px-4 py-2 text-xs font-semibold text-[#123d2d] hover:brightness-95">Publikasikan Produk</button>
    </div>
</form>
