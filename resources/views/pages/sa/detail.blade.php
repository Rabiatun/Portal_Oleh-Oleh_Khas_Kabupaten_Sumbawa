@extends('layouts.sa')
@section('judul', $d['nama'])
@section('sub', $d['status'])
@section('isi')
    @php
        $info = collect($d)->except(['nama', 'status'])->all();
        if ($d['nama'] === 'UD. Tina Tini Oleh-Oleh Sumbawa') {
            $info['alamat'] = 'Jl. Kartini No. 14, Sumbawa Besar, NTB';
            $info['deskripsi'] = 'Produsen resmi kue tradisional Manjareal Sasopo Ate dan aneka jajanan khas Sumbawa dengan resep warisan turun-temurun.';
        }
        if ($d['nama'] === 'Manjareal Sasopo Ate (Kemasan Kotak)') {
            $info['deskripsi'] = 'Kue kacang khas Sumbawa bercita rasa manis dan gurih, dibungkus daun lontar kering berbentuk bunga. Dikemas dalam kotak sehingga praktis dijadikan buah tangan.';
        }
    @endphp
    <a href="{{ route("sa.$jenis") }}" class="inline-block text-[#6a303f] underline">Kembali ke daftar {{ $jenis }}</a>
    <section class="rounded-2xl border border-[#eadde0] bg-white p-5">
        <h2 class="mb-3 font-bold">Informasi {{ $jenis }}</h2>
        <dl class="grid gap-3 sm:grid-cols-2">
            @foreach ($info as $k => $v)
                <div><dt class="text-sm text-[#6e565e]">{{ ucfirst($k) }}</dt><dd class="font-medium">{{ $v }}</dd></div>
            @endforeach
        </dl>
    </section>
    @if ($jenis === 'toko')
        <section class="rounded-2xl border border-[#eadde0] bg-white p-5">
            <h2 class="font-bold">Produk toko</h2>
            <p class="mb-2 text-sm text-[#6e565e]">{{ $produk->count() }} total, {{ $produk->where('status', 'Tayang')->count() }} tayang, {{ $produk->where('status', 'Draf')->count() }} draf</p>
            @forelse ($produk as $id => $p)
                <a href="{{ route('sa.produk.detail', $id) }}" class="flex flex-wrap justify-between gap-2 border-t border-[#eadde0] py-3">
                    <span class="underline">{{ $p['nama'] }}</span><span>{{ $p['harga'] }}, {{ $p['status'] }}</span>
                </a>
            @empty
                <p>Toko ini belum punya produk.</p>
            @endforelse
        </section>
    @endif
@endsection
