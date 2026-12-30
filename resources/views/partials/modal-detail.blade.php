<dialog id="modal-detail" class="max-h-[90dvh] w-[calc(100%-2rem)] max-w-lg overflow-y-auto rounded-2xl bg-white p-0 shadow-xl backdrop:bg-black/50">
    <img data-isi-gambar alt="" class="hidden aspect-[3/2] w-full object-cover">
    <div class="p-6">
        <span data-isi="kategori" class="inline-block rounded-lg border border-accent-100 bg-accent-50 px-3 py-1 text-xs font-medium text-accent-800"></span>
        <h2 data-isi="nama" class="mt-3 text-xl font-semibold"></h2>
        <p data-isi="harga" class="mt-1 font-semibold text-[#9c3220]"></p>
        <p data-isi="deskripsi" class="mt-4 text-sm leading-relaxed text-slate-700"></p>
        <dl class="mt-4 space-y-2 text-sm">
            <div data-baris-toko><dt class="text-slate-500">{{ __('Toko') }}</dt><dd data-isi="toko" class="font-medium"></dd></div>
            <div class="hidden [&:has(dd:not(:empty))]:block"><dt class="text-slate-500">{{ __('Alamat') }}</dt><dd data-isi="alamat" class="font-medium"></dd></div>
        </dl>
        <div class="mt-6 flex flex-col gap-2">
            <a data-link-detail href="#" class="hidden w-full rounded-xl border border-brand-600 py-2.5 text-center text-sm font-semibold text-brand-700 hover:bg-brand-50">{{ __('Lihat Halaman Detail') }} →</a>
            <button type="button" data-modal-close class="w-full rounded-xl bg-brand-700 py-3 text-sm font-semibold text-white hover:bg-brand-600">{{ __('Tutup') }}</button>
        </div>
    </div>
</dialog>
