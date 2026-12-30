@extends('layouts.sa')
@section('judul', $jenis === 'toko' ? 'Semua Toko' : 'Semua Produk')
@section('sub', 'Cari, saring, dan buka detail '.$jenis.'.')
@section('isi')
    @php($pilih = $jenis === 'toko' ? 'lokasi' : 'toko')
    <section class="rounded-2xl border border-[#eadde0] bg-white p-5">
        <div class="mb-3 flex flex-wrap gap-2">
            @foreach (collect(['' => count($data)])->merge(collect($data)->countBy('status')) as $s => $n)
                <button type="button" data-status="{{ $s }}" class="rounded-full border border-[#eadde0] px-3 py-1 aria-pressed:bg-[#6a303f] aria-pressed:text-white" aria-pressed="{{ $s === '' ? 'true' : 'false' }}">{{ $s ?: 'Semua' }} ({{ $n }})</button>
            @endforeach
        </div>
        <div class="mb-4 flex flex-wrap gap-2">
            <input id="cari" type="search" placeholder="Cari nama {{ $jenis }}…" class="rounded-lg border border-[#eadde0] px-3 py-2">
            @foreach ([$pilih, 'kategori'] as $k)
                <select data-kolom="{{ $k }}" class="max-w-full rounded-lg border border-[#eadde0] px-3 py-2">
                    <option value="">Semua {{ $k }}</option>
                    @foreach (collect($data)->pluck($k)->unique()->sort() as $v)<option>{{ $v }}</option>@endforeach
                </select>
            @endforeach
        </div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[40rem] text-left text-sm">
                <thead class="text-[#6e565e]">
                    <tr>
                        @foreach (array_keys(reset($data)) as $k)<th class="py-2 pr-3">{{ ucfirst($k) }}</th>@endforeach
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach (collect($data)->sortBy('nama') as $id => $row)
                        <tr class="border-t border-[#eadde0]" data-row="{{ json_encode($row) }}">
                            @foreach ($row as $v)<td class="py-3 pr-3">{{ $v }}</td>@endforeach
                            <td><a class="font-semibold text-[#6a303f] underline" href="{{ route("sa.$jenis.detail", $id) }}">Lihat detail</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <p id="jumlah" role="status" class="mt-3 text-sm text-[#6e565e]"></p>
    </section>
    <script>
        let status = '';
        const tombol = document.querySelectorAll('[data-status]');
        const pilihan = document.querySelectorAll('[data-kolom]');
        function saring() {
            let n = 0;
            document.querySelectorAll('[data-row]').forEach(tr => {
                const r = JSON.parse(tr.dataset.row);
                tr.hidden = !(r.nama.toLowerCase().includes(cari.value.toLowerCase())
                    && (!status || r.status === status)
                    && [...pilihan].every(s => !s.value || r[s.dataset.kolom] === s.value));
                if (!tr.hidden) n++;
            });
            jumlah.textContent = n ? `Menampilkan ${n} data` : 'Tidak ada yang cocok. Ubah pencarian atau saringan.';
        }
        tombol.forEach(b => b.onclick = () => {
            status = b.dataset.status;
            tombol.forEach(x => x.setAttribute('aria-pressed', x === b));
            saring();
        });
        cari.oninput = saring;
        pilihan.forEach(s => s.onchange = saring);
        saring();
    </script>
@endsection
