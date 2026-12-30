@extends('layouts.sa')
@section('judul', $t['nama'])
@section('sub', $t['lokasi'].', diajukan '.\Carbon\Carbon::parse($t['tgl'])->format('d/m/Y'))
@section('isi')
    <a href="{{ route('sa.verifikasi') }}" class="inline-flex items-center gap-2 text-[#6a303f] underline">
        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
        Kembali ke antrean
    </a>

    <div class="grid gap-5 xl:grid-cols-[1fr_20rem]">
        {{-- Kolom Kiri: Data Pemohon --}}
        <div class="space-y-4">
            <section>
                <h2 class="mb-3 font-bold">Profil toko</h2>
                <dl class="grid gap-3 sm:grid-cols-2">
                    <div><dt class="text-sm text-[#6e565e]">Nama toko</dt><dd class="font-semibold text-lg">{{ $t['nama'] }}</dd></div>
                    <div><dt class="text-sm text-[#6e565e]">Lokasi usaha</dt><dd class="font-medium">{{ $t['lokasi'] }}</dd></div>
                    <div><dt class="text-sm text-[#6e565e]">Kategori usaha</dt><dd class="font-medium">Kuliner &amp; oleh-oleh</dd></div>
                    <div><dt class="text-sm text-[#6e565e]">Tanggal diajukan</dt><dd class="font-medium">{{ \Carbon\Carbon::parse($t['tgl'])->format('d F Y') }}</dd></div>
                </dl>
            </section>

            <section>
                <div class="mb-2 flex items-center justify-between">
                    <h2 class="font-bold">Dokumen pendukung</h2>
                    <span class="rounded-full bg-[#fff0e3] px-2 py-1 text-xs font-semibold text-[#844626]">3 berkas</span>
                </div>
                <p class="mb-3 text-sm text-[#6e565e]">Periksa setiap berkas sebelum membuat keputusan.</p>
                @foreach ([
                    ['Nomor Induk Berusaha (NIB)', 'nib-contoh.pdf', 'PDF'],
                    ['Identitas pemilik usaha', 'identitas-contoh.pdf', 'PDF'],
                    ['Foto tempat usaha', 'foto-tempat.jpg', 'JPG'],
                ] as [$label, $file, $ext])
                    <div class="flex items-center justify-between border-t border-[#eadde0] py-3">
                        <div class="flex items-center gap-3">
                            <div class="grid size-9 place-items-center rounded-lg {{ $ext === 'JPG' ? 'bg-[#e8f5e9]' : 'bg-[#fce4ec]' }}">
                                <svg class="size-5 {{ $ext === 'JPG' ? 'text-[#2e7d32]' : 'text-[#c62828]' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            </div>
                            <div>
                                <p class="text-sm font-medium">{{ $label }}</p>
                                <p class="text-xs text-[#6e565e]">{{ strtolower($file) }}</p>
                            </div>
                        </div>
                        <button type="button" onclick="alert('Data contoh. Berkas asli tampil setelah backend dibuat.')"
                            class="inline-flex items-center gap-1 rounded-lg border border-[#eadde0] px-3 py-1.5 text-xs font-semibold text-[#6a303f] hover:bg-[#f8eef0]">
                            <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            Lihat
                        </button>
                    </div>
                @endforeach
            </section>
        </div>

        {{-- Kolom Kanan: Keputusan --}}
        <div class="space-y-4">
            <section>
                <h2 class="font-bold">Panduan peninjauan</h2>
                <ol class="mt-3 space-y-2">
                    <li class="flex gap-3 text-sm">
                        <span class="grid size-6 shrink-0 place-items-center rounded-full bg-[#f8eef0] text-xs font-bold text-[#6a303f]">1</span>
                        Cocokkan nama dan lokasi toko dengan dokumen NIB.
                    </li>
                    <li class="flex gap-3 text-sm">
                        <span class="grid size-6 shrink-0 place-items-center rounded-full bg-[#f8eef0] text-xs font-bold text-[#6a303f]">2</span>
                        Pastikan setiap berkas terbaca jelas dan sesuai dengan jenis dokumen.
                    </li>
                    <li class="flex gap-3 text-sm">
                        <span class="grid size-6 shrink-0 place-items-center rounded-full bg-[#f8eef0] text-xs font-bold text-[#6a303f]">3</span>
                        Periksa apakah produk yang dijual sesuai dengan kategori portal (Oleh-Oleh Khas Sumbawa).
                    </li>
                </ol>
            </section>

            <section>
                <h2 class="font-bold">Keputusan verifikasi</h2>
                <p class="mt-1 mb-4 text-sm text-[#6e565e]">Pastikan sudah memeriksa profil dan dokumen sebelum memutuskan.</p>
                <div class="rounded-xl border border-[#eadde0] p-4">
                    <p class="text-xs text-[#6e565e]">Toko yang disetujui dapat ditampilkan di Portal Oleh-Oleh Sumbawa.</p>
                    <div class="mt-4 flex gap-3">
                        <button type="button" data-buka="tolak"
                            class="flex-1 rounded-xl border border-[#6a303f] px-4 py-2.5 text-sm font-semibold text-[#6a303f] hover:bg-[#f8eef0]">
                            × Tolak
                        </button>
                        <button type="button" data-buka="setuju"
                            class="flex-1 rounded-xl bg-[#6a303f] px-4 py-2.5 text-sm font-semibold text-white hover:brightness-110">
                            ✓ Setujui toko
                        </button>
                    </div>
                </div>
                <p id="hasil" role="status" class="mt-3 text-sm font-semibold text-[#6a303f]"></p>
            </section>
        </div>
    </div>

    {{-- Dialog Konfirmasi --}}
    @foreach (['setuju' => 'Setujui toko ini?', 'tolak' => 'Tolak pengajuan ini?'] as $aksi => $tanya)
        <dialog id="{{ $aksi }}" class="m-auto w-[min(26rem,92vw)] rounded-2xl p-6 backdrop:bg-black/50">
            <form method="dialog" class="space-y-4"
                onsubmit="if (event.submitter.value === 'ya') { hasil.textContent = '{{ $aksi === 'setuju' ? '✓ Toko disetujui' : '× Pengajuan ditolak' }} (simulasi — belum tersimpan ke database).'; }">
                <h3 class="text-lg font-bold">{{ $tanya }}</h3>
                @if ($aksi === 'tolak')
                    <label class="block text-sm font-medium">
                        Alasan penolakan <span class="text-red-600">*</span>
                        <textarea required minlength="10" rows="3"
                            placeholder="Contoh: Produk yang didaftarkan bukan merupakan oleh-oleh khas Sumbawa."
                            class="mt-1.5 w-full rounded-xl border border-[#eadde0] p-3 text-sm"></textarea>
                    </label>
                @else
                    <p class="text-sm text-[#6e565e]">Profil toko <strong>{{ $t['nama'] }}</strong> akan aktif dan tampil di direktori publik portal.</p>
                @endif
                <div class="flex justify-end gap-2 pt-2">
                    <button value="batal" formnovalidate class="rounded-xl px-4 py-2 text-sm font-semibold text-[#6e565e] hover:bg-[#f5f5f0]">Batal</button>
                    <button value="ya" class="rounded-xl {{ $aksi === 'setuju' ? 'bg-[#6a303f]' : 'border border-[#6a303f] text-[#6a303f] hover:bg-[#f8eef0]' }} px-5 py-2 text-sm font-semibold {{ $aksi === 'setuju' ? 'text-white' : '' }}">
                        Ya, lanjutkan
                    </button>
                </div>
            </form>
        </dialog>
    @endforeach

    <script>
        document.querySelectorAll('[data-buka]').forEach(b => {
            b.addEventListener('click', () => document.getElementById(b.dataset.buka).showModal());
        });
    </script>
@endsection
