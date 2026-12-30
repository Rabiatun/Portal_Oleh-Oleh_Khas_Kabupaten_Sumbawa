@extends('layouts.panel-toko')

@section('title', 'Tambah Produk')

@section('content')
    @include('partials.form-produk', ['judul' => 'Tambah Produk', 'subjudul' => 'Tambahkan oleh-oleh khas Sumbawa ke katalog toko Anda.'])
@endsection
