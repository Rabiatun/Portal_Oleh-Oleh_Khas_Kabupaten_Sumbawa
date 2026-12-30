@extends('layouts.panel-toko')

@section('title', 'Edit Produk')

@section('content')
    @include('partials.form-produk', ['judul' => 'Edit Produk', 'subjudul' => 'Perbarui informasi produk di katalog toko Anda.'])
@endsection
