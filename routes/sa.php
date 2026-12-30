<?php

use Illuminate\Support\Facades\Route;

Route::prefix('admin')->name('sa.')->group(function () {

    // Halaman login admin — TIDAK dilindungi middleware
    // (sudah didefinisikan di web.php: Route::view('/admin/login', ...))

    // Proses login admin
    Route::post('/login', function () {
        $username = request('username');
        $password = request('password');

        // Kredensial admin dari config (mudah diganti ke database nanti)
        $adminUser = config('app.admin_username', 'admin');
        $adminPass = config('app.admin_password', 'admin123');

        if ($username === $adminUser && $password === $adminPass) {
            session(['admin_logged_in' => true, 'admin_nama' => 'Super Admin']);
            return redirect()->route('sa.dashboard');
        }

        return redirect()->route('admin.login')
            ->withInput()
            ->with('error', 'Username atau password salah.');
    })->name('login.proses');

    // Logout admin
    Route::post('/logout', function () {
        session()->forget(['admin_logged_in', 'admin_nama']);
        return redirect()->route('admin.login')->with('info', 'Anda telah keluar dari panel admin.');
    })->name('logout');

    // Semua route di bawah ini dilindungi middleware auth.admin
    Route::middleware('auth.admin')->group(function () {

        Route::get('/', fn () => view('pages.sa.dashboard', [
            'data' => config('dummy_admin.pengajuan'),
        ]))->name('dashboard');

        Route::get('/verifikasi', fn () => view('pages.sa.verifikasi', [
            'data' => config('dummy_admin.pengajuan'),
        ]))->name('verifikasi');

        Route::get('/verifikasi/{id}', function (int $id) {
            $t = config("dummy_admin.pengajuan.$id") ?? abort(404);
            return view('pages.sa.tinjau', compact('t'));
        })->name('tinjau');

        foreach (['toko', 'produk'] as $jenis) {
            Route::get("/$jenis", fn () => view('pages.sa.daftar', [
                'jenis' => $jenis,
                'data'  => config("dummy_katalog_admin.$jenis"),
            ]))->name($jenis);

            Route::get("/$jenis/{id}", function (int $id) use ($jenis) {
                $d = config("dummy_katalog_admin.$jenis.$id") ?? abort(404);
                $produk = collect(config('dummy_katalog_admin.produk'))
                    ->where('toko', $jenis === 'toko' ? $d['nama'] : $d['toko']);
                return view('pages.sa.detail', compact('jenis', 'd', 'produk'));
            })->name("$jenis.detail");
        }

    });
});
