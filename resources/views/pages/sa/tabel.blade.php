<div class="overflow-x-auto">
    <table class="w-full min-w-[34rem] text-left text-sm">
        <thead class="text-[#6e565e]"><tr><th class="py-2">Nama toko</th><th>Lokasi</th><th>Diajukan</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody>
            @foreach ($rows as $id => $t)
                <tr class="border-t border-[#eadde0]" data-nama="{{ strtolower($t['nama']) }}" data-lokasi="{{ $t['lokasi'] }}" data-tgl="{{ $t['tgl'] }}">
                    <td class="py-3 font-medium">{{ $t['nama'] }}</td>
                    <td>{{ $t['lokasi'] }}</td>
                    <td>{{ \Carbon\Carbon::parse($t['tgl'])->format('d/m/Y') }}</td>
                    <td><span class="rounded-full bg-[#fff0e3] px-2 py-1 text-[#844626]">Menunggu</span></td>
                    <td><a class="font-semibold text-[#6a303f] underline" href="{{ route('sa.tinjau', $id) }}">Tinjau</a></td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
