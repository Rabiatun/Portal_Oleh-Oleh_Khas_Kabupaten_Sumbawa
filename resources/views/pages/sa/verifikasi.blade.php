@extends('layouts.sa')
@section('judul', 'Verifikasi Toko')
@section('sub', 'Tinjau pengajuan toko sebelum ditampilkan di portal.')
@section('isi')
    <section class="rounded-2xl border border-[#eadde0] bg-white p-5">
        <div class="mb-4 flex flex-wrap gap-2">
            <input id="cari" type="search" placeholder="Cari nama toko…" class="rounded-lg border border-[#eadde0] px-3 py-2">
            <select id="lokasi" class="rounded-lg border border-[#eadde0] px-3 py-2">
                <option value="">Semua lokasi</option>
                @foreach (collect($data)->pluck('lokasi')->unique() as $l)<option>{{ $l }}</option>@endforeach
            </select>
            <select id="urut" class="rounded-lg border border-[#eadde0] px-3 py-2"><option value="baru">Terbaru</option><option value="lama">Terlama</option></select>
        </div>
        @include('pages.sa.tabel', ['rows' => $data])
        <p id="jumlah" class="mt-3 text-sm text-[#6e565e]">Menampilkan {{ count($data) }} pengajuan</p>
    </section>
    <script>
        const rows = [...document.querySelectorAll('tbody tr')];
        function saring() {
            let n = 0;
            rows.sort((a, b) => (urut.value === 'baru' ? -1 : 1) * a.dataset.tgl.localeCompare(b.dataset.tgl));
            rows.forEach(r => {
                r.hidden = !(r.dataset.nama.includes(cari.value.toLowerCase()) && (!lokasi.value || r.dataset.lokasi === lokasi.value));
                if (!r.hidden) n++;
                r.parentNode.append(r);
            });
            jumlah.textContent = n ? `Menampilkan ${n} pengajuan` : 'Tidak ada pengajuan yang cocok. Ubah pencarian atau lokasi.';
        }
        [cari, lokasi, urut].forEach(el => el.addEventListener('input', saring));
    </script>
@endsection
