# Portal Oleh-Oleh Khas Kabupaten Sumbawa

![Laravel](https://img.shields.io/badge/Laravel-13-red)
![PHP](https://img.shields.io/badge/PHP-%5E8.3-blue)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-v4-06B6D4)
![License](https://img.shields.io/badge/license-MIT-green)

Katalog web oleh-oleh khas Kabupaten Sumbawa. Pengunjung dapat menjelajahi katalog produk, melihat profil toko beserta detail produknya, dan menyimpan produk atau toko favorit. Tersedia pula prototipe panel toko dan panel super-admin untuk pengelolaan katalog serta verifikasi toko.

> **Status:** prototipe UI berbasis data contoh (fixture di `config/dummy*.php`). Autentikasi dan penyimpanan database domain belum diaktifkan. Rencana lanjutan ada di bagian [Roadmap](#roadmap).

## Daftar Isi

- [Fitur](#fitur)
- [Teknologi](#teknologi)
- [Prasyarat](#prasyarat)
- [Instalasi](#instalasi)
- [Menjalankan Aplikasi](#menjalankan-aplikasi)
- [Route](#route)
- [Panduan Penggunaan](#panduan-penggunaan)
- [Reproduksi](#reproduksi)
- [Struktur Direktori](#struktur-direktori)
- [Testing](#testing)
- [Roadmap](#roadmap)
- [Kontribusi](#kontribusi)
- [Lisensi](#lisensi)

## Fitur

- Beranda dengan produk unggulan dan daftar toko
- Katalog produk dengan pencarian dan filter kategori
- Halaman daftar toko, detail toko, dan detail produk
- Daftar favorit produk/toko tersimpan di browser (`localStorage`)
- Dukungan dwibahasa Indonesia/Inggris
- Prototipe panel toko: dashboard, daftar/tambah/edit produk, profil toko
- Prototipe panel super-admin: dashboard, verifikasi pengajuan toko, kelola data toko dan produk
- Proteksi route panel melalui middleware `auth.toko` dan `auth.admin`

## Teknologi

| Layer | Teknologi |
|---|---|
| Backend | Laravel 13 (`laravel/framework ^13.17`) |
| Bahasa | PHP 8.3+ |
| Templating | Blade |
| Styling | Tailwind CSS v4 (tema via `@theme` pada `resources/css/app.css`) |
| Aset frontend | Vite, JavaScript ES modules |
| Testing | PHPUnit (SQLite in-memory, lihat `phpunit.xml`) |

## Prasyarat

- PHP 8.3 atau lebih baru beserta ekstensi yang dibutuhkan Laravel
- Composer
- Node.js dan npm

## Instalasi

```sh
# 1. Clone repository
git clone https://github.com/<username>/<repository>.git
cd <repository>

# 2. Install dependency PHP
composer install

# 3. Siapkan file environment
cp .env.example .env        # Windows: copy .env.example .env
php artisan key:generate

# 4. Install dependency frontend
npm install
```

## Menjalankan Aplikasi

```sh
# Aset frontend (mode pengembangan, jalankan di terminal terpisah)
npm run dev

# Server aplikasi
php artisan serve
```

Buka <http://127.0.0.1:8000>. Untuk aset produksi, jalankan `npm run build`.

## Route

Halaman publik didefinisikan pada `routes/web.php`:

| Method | Path | Keterangan |
|---|---|---|
| GET | `/` | Beranda |
| GET | `/katalog` | Katalog produk |
| GET | `/toko` | Daftar toko |
| GET | `/toko/{id}` | Detail toko |
| GET | `/produk/{id}` | Detail produk |
| GET | `/tersimpan` | Daftar favorit tersimpan di browser |
| GET | `/login` | Halaman login toko (prototipe) |
| GET | `/admin/login` | Halaman login admin (prototipe) |
| GET | `/daftar-toko` | Formulir pendaftaran toko (prototipe) |
| GET | `/lang/{locale}` | Ganti bahasa (`id` atau `en`) |

Route panel toko (`routes/panel-toko.php`) dan super-admin (`routes/sa.php`) dilindungi middleware alias `auth.toko` dan `auth.admin` yang terdaftar di `bootstrap/app.php`. Middleware memeriksa session `toko_logged_in` dan `admin_logged_in`; alur login yang mengeset session tersebut belum aktif karena formulir masih mode demo.

## Panduan Penggunaan

Sebagai pengunjung:

1. Buka beranda (`/`) untuk melihat produk unggulan dan daftar toko.
2. Masuk ke halaman katalog (`/katalog`), lalu gunakan kolom pencarian atau pill kategori untuk menyaring produk. Pencarian dan filter berjalan sepenuhnya di browser.
3. Klik kartu produk untuk membuka `/produk/{id}`, atau kartu toko untuk membuka `/toko/{id}` dan melihat seluruh produk milik toko tersebut.
4. Tekan tombol simpan (ikon bookmark) pada kartu atau halaman detail untuk menambahkan/menghapus item dari daftar favorit. Data tersimpan di `localStorage` browser dengan key `tersimpan:produk` dan `tersimpan:toko`, tanpa perlu akun.
5. Buka `/tersimpan` untuk melihat seluruh produk dan toko yang pernah disimpan.
6. Ganti bahasa antarmuka melalui pilihan di navbar; pilihan disimpan di session lewat route `/lang/{locale}`. Selain label antarmuka, deskripsi produk juga berganti mengikuti bahasa aktif (fixture menyediakan `deskripsi` untuk Indonesia dan `deskripsi_en` untuk Inggris), sementara nama produk dan nama toko tetap ditampilkan dalam bahasa aslinya.

Sebagai pengelola (mode prototipe):

1. Buka `/login` untuk melihat halaman login toko, atau `/admin/login` untuk halaman login admin. Formulir keduanya masih mode demo: submit dicegah oleh JavaScript dan hanya menampilkan pesan bahwa backend belum aktif.
2. Route panel toko (`/panel/...`) dan super-admin (`/admin/...`) dilindungi middleware, sehingga tanpa session login akses akan selalu diarahkan kembali ke halaman login.

Mengubah data contoh:

1. Semua isi katalog, toko, produk, kategori, serta daftar pengajuan admin berada di `config/dummy.php`, `config/dummy_toko.php`, `config/dummy_admin.php`, dan `config/dummy_katalog_admin.php`.
2. Edit array pada file tersebut, lalu jalankan `php artisan config:clear` agar perubahan langsung terbaca tanpa cache konfigurasi lama. Untuk produk, setiap item memiliki `deskripsi` (Indonesia) dan `deskripsi_en` (Inggris) yang dipilih otomatis sesuai bahasa aktif.

## Reproduksi

Membangun ulang lingkungan dari nol:

```sh
git clone https://github.com/<username>/<repository>.git
cd <repository>
composer install
cp .env.example .env      # Windows: copy .env.example .env
php artisan key:generate
npm install
npm run build             # memastikan aset frontend dapat dibangun
php artisan test          # memastikan seluruh test lolos
php artisan serve         # aplikasi siap di http://127.0.0.1:8000
```

Verifikasi perilaku dasar setelah aplikasi berjalan:

```sh
# Halaman publik merespons 200
curl -I http://127.0.0.1:8000/

# Route panel toko tanpa login diarahkan ke /login (302)
curl -I http://127.0.0.1:8000/panel

# Route panel admin tanpa login diarahkan ke /admin/login (302)
curl -I http://127.0.0.1:8000/admin
```

Pemeriksaan manual di browser: pastikan beranda memuat gambar dari `public/images/`, katalog dapat difilter, tombol simpan menambah item di `/tersimpan`, dan pergantian bahasa bertahan setelah pindah halaman.

## Struktur Direktori

```text
app/
  Http/Middleware/    SetLocale, AuthToko, AuthAdmin
  Models/              Model bawaan Laravel (User)
config/
  dummy*.php           Data contoh: kategori, produk, toko, pengajuan verifikasi
database/
  migrations/          Migrasi bawaan Laravel (users, cache, jobs)
  seeders/             Seeder bawaan
resources/
  css/app.css          Tema Tailwind v4 dan token warna proyek
  js/                  Interaksi frontend (app.js, panel-toko.js)
  lang/                Kamus dwibahasa (id.json, en.json)
  views/layouts/       Layout bersama (public, auth, panel-toko, sa)
  views/pages/         Halaman publik, auth, panel toko, dan panel admin
  views/partials/      Komponen navbar, footer, kartu, modal, form
routes/
  web.php              Route halaman publik
  panel-toko.php       Route panel toko
  sa.php               Route panel super-admin
public/images/         Aset gambar brand dan produk
tests/                 Test PHPUnit
```

## Testing

```sh
php artisan test
```

## Roadmap

1. Skema database domain: tabel toko, produk, akun/role, status publikasi, dan alur verifikasi; lengkapi migration, model, factory, serta seeder.
2. Autentikasi dan otorisasi admin/toko yang sebenarnya, lalu aktifkan submit formulir login/daftar.
3. Ganti pembacaan `config/dummy*.php` dengan query Eloquent; hubungkan validasi dan penyimpanan formulir.
4. CRUD produk/profil toko, alur setujui/tolak verifikasi toko, upload gambar, dan aturan tampil publik.
5. Test feature untuk akses route, validasi, otorisasi, dan CRUD.

## Kontribusi

1. Fork repository ini dan buat branch baru (`git checkout -b fitur/nama-fitur`).
2. Lakukan perubahan dan pastikan `php artisan test` serta `npm run build` lolos.
3. Kirim pull request dengan deskripsi perubahan yang jelas.

## Lisensi

Proyek ini dilisensikan di bawah [lisensi MIT](LICENSE).

## Catatan Keamanan

Jangan melakukan commit terhadap `.env`, `database/database.sqlite`, maupun kredensial apa pun; keduanya telah dikecualikan melalui `.gitignore`. Kredensial demo hanya untuk pengembangan lokal dan wajib diganti sebelum publikasi.
