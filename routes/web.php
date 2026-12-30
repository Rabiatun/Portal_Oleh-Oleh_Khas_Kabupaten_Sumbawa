<?php

use Illuminate\Support\Facades\Route;

// Ganti bahasa — simpan di session, lalu redirect balik
Route::get('/lang/{locale}', function (string $locale) {
    if (in_array($locale, ['id', 'en'])) {
        session(['locale' => $locale]);
    }
    return redirect()->back()->withHeaders(['Cache-Control' => 'no-store']);
})->name('lang.switch');

Route::get('/', fn () => view('pages.beranda', [
    'kategori' => config('dummy.kategori'),
    'produk' => array_slice(config('dummy.produk'), 0, 8),
    'toko' => config('dummy.toko'),
    'jumlahProduk' => count(config('dummy.produk')),
]))->name('beranda');

Route::get('/katalog', fn () => view('pages.katalog', [
    'kategori' => config('dummy.kategori'),
    'produk' => config('dummy.produk'),
]))->name('katalog');

Route::get('/toko', fn () => view('pages.toko', [
    'toko' => config('dummy.toko'),
]))->name('toko');

// Halaman detail toko
Route::get('/toko/{id}', function (int $id) {
    $toko = config("dummy.toko.{$id}") ?? abort(404);
    // Ambil semua produk milik toko ini
    $produk = collect(config('dummy.produk'))
        ->filter(fn ($p) => $p['toko'] === $toko['nama'])
        ->values()
        ->all();
    return view('pages.detail-toko', compact('toko', 'produk'));
})->whereNumber('id')->name('toko.detail');

// Halaman detail produk
Route::get('/produk/{id}', function (int $id) {
    // Cari produk berdasarkan id dari array (index 0-based)
    $semua = config('dummy.produk');
    $produk = collect($semua)->firstWhere('id', $id) ?? abort(404);
    // Cari data toko jika ada
    $toko = $produk['toko']
        ? collect(config('dummy.toko'))->firstWhere('nama', $produk['toko'])
        : null;
    return view('pages.detail-produk', compact('produk', 'toko'));
})->whereNumber('id')->name('produk.detail');

// Semua item dirender, lalu JS menampilkan yang ID-nya ada di localStorage.
Route::get('/tersimpan', fn () => view('pages.tersimpan', [
    'produk' => config('dummy.produk'),
    'toko' => config('dummy.toko'),
]))->name('tersimpan');

Route::view('/login', 'pages.auth.login-toko')->name('login');
Route::view('/admin/login', 'pages.auth.login-admin')->name('admin.login');

Route::get('/daftar-toko', fn () => view('pages.auth.daftar-toko', [
    'kategoriUsaha' => config('dummy.kategori_usaha'),
    'kecamatan' => config('dummy.kecamatan'),
]))->name('daftar-toko');

require __DIR__ . '/panel-toko.php';

require __DIR__.'/sa.php';
