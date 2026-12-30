<?php

use Illuminate\Support\Facades\Route;

Route::prefix('panel')->name('panel.')->middleware('auth.toko')->group(function () {
    Route::get('/', fn () => view('pages.panel-toko.dashboard', [
        'produk' => config('dummy_toko.produk'),
        'toko' => config('dummy_toko.toko'),
    ]))->name('dashboard');

    Route::get('/produk', fn () => view('pages.panel-toko.produk-index', [
        'produk' => config('dummy_toko.produk'),
    ]))->name('produk.index');

    Route::get('/produk/tambah', fn () => view('pages.panel-toko.produk-tambah', [
        'item' => null,
        'kategori' => config('dummy.kategori'),
        'satuan' => config('dummy_toko.satuan'),
        'judul' => 'Tambah Produk',
        'subjudul' => 'Tambahkan oleh-oleh khas Sumbawa ke katalog toko Anda.',
    ]))->name('produk.create');

    Route::get('/produk/{id}/edit', function (int $id) {
        $item = collect(config('dummy_toko.produk'))->firstWhere('id', $id);
        abort_if(! $item, 404);

        return view('pages.panel-toko.produk-edit', [
            'item' => $item,
            'kategori' => config('dummy.kategori'),
            'satuan' => config('dummy_toko.satuan'),
            'judul' => 'Edit Produk',
            'subjudul' => 'Perbarui informasi produk di katalog toko Anda.',
        ]);
    })->whereNumber('id')->name('produk.edit');

    Route::get('/profil', fn () => view('pages.panel-toko.profil', [
        'toko' => config('dummy_toko.toko'),
    ]))->name('profil');

    // Logout toko
    Route::post('/logout', function () {
        session()->forget(['toko_logged_in', 'toko_nama']);
        return redirect()->route('login')->with('info', 'Anda telah keluar dari panel toko.');
    })->name('logout');
});
