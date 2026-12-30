@extends('layouts.auth')

@section('title', 'Daftar Toko')
@section('background', asset('images/bg-songket-toko.webp'))

@section('content')
<div class="w-full max-w-2xl">
    <div style="
        background:white;
        border-radius:1.5rem;
        box-shadow:0 20px 60px rgba(0,0,0,0.25);
        padding:2.5rem 2rem;
    ">
        {{-- Header --}}
        <div style="text-align:center;">
            <div style="
                width:5rem;height:5rem;
                margin:0 auto;
                border-radius:1rem;
                background:linear-gradient(135deg,#15803d,#57b236);
                display:flex;align-items:center;justify-content:center;
            ">
                <img src="{{ asset('images/ikon-toko.webp') }}" alt=""
                     style="width:3rem;height:3rem;object-fit:contain;">
            </div>
            <h1 style="margin-top:1rem;font-size:1.75rem;font-weight:800;color:#15803d;letter-spacing:.05em;">
                DAFTAR TOKO
            </h1>
            <p style="margin-top:.35rem;font-size:.75rem;font-weight:600;color:#475569;letter-spacing:.05em;">
                BERGABUNG DENGAN PORTAL OLEH-OLEH SUMBAWA
            </p>
        </div>

        {{-- Form --}}
        {{-- Tahap backend: tambahkan action dan validasi server --}}
        <form method="post" enctype="multipart/form-data" data-form-demo style="margin-top:2rem;">
            @csrf

            @php
                $inputStyle = "
                    width:100%;box-sizing:border-box;
                    border:1.5px solid #e2e8f0;
                    border-radius:.75rem;
                    padding:.7rem 1rem;
                    font-size:.875rem;
                    color:#0f172a;
                    background:#f8fafc;
                    outline:none;
                    margin-top:.35rem;
                    font-family:inherit;
                ";
                $labelStyle = "display:block;font-size:.8rem;font-weight:600;color:#374151;";
            @endphp

            {{-- ===== BAGIAN 1: Informasi Toko ===== --}}
            <fieldset style="border:none;padding:0;margin:0 0 1.75rem 0;">
                <legend style="font-size:1rem;font-weight:700;color:#0f172a;margin-bottom:1rem;">
                    1. Informasi toko
                </legend>

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
                    <label style="{{ $labelStyle }}">
                        Username <span style="color:#dc2626;">*</span>
                        <input name="username" required minlength="4"
                               placeholder="Minimal 4 karakter"
                               autocomplete="username"
                               style="{{ $inputStyle }}"
                               onfocus="this.style.borderColor='#15803d'"
                               onblur="this.style.borderColor='#e2e8f0'">
                    </label>

                    <label style="{{ $labelStyle }}">
                        Nama Toko <span style="color:#dc2626;">*</span>
                        <input name="nama_toko" required
                               placeholder="Nama toko Anda"
                               style="{{ $inputStyle }}"
                               onfocus="this.style.borderColor='#15803d'"
                               onblur="this.style.borderColor='#e2e8f0'">
                    </label>

                    <label style="{{ $labelStyle }} grid-column:1/-1;">
                        Deskripsi Toko <span style="color:#dc2626;">*</span>
                        <textarea name="deskripsi" required rows="3"
                                  placeholder="Ceritakan tentang toko dan produk Anda"
                                  style="{{ $inputStyle }} resize:vertical;"
                                  onfocus="this.style.borderColor='#15803d'"
                                  onblur="this.style.borderColor='#e2e8f0'"></textarea>
                    </label>

                    <label style="{{ $labelStyle }} grid-column:1/-1;">
                        Alamat Toko <span style="color:#dc2626;">*</span>
                        <input name="alamat" required
                               placeholder="Contoh: Jl. Kartini No. 14, Sumbawa Besar"
                               style="{{ $inputStyle }}"
                               onfocus="this.style.borderColor='#15803d'"
                               onblur="this.style.borderColor='#e2e8f0'">
                    </label>

                    <label style="{{ $labelStyle }} grid-column:1/-1;">
                        Nomor WhatsApp Toko <span style="color:#dc2626;">*</span>
                        <input name="no_whatsapp" required type="tel"
                               placeholder="Contoh: 0812-3456-7890"
                               style="{{ $inputStyle }}"
                               onfocus="this.style.borderColor='#15803d'"
                               onblur="this.style.borderColor='#e2e8f0'">
                    </label>
                </div>
            </fieldset>

            {{-- Divider --}}
            <hr style="border:none;border-top:1px solid #f1f5f9;margin-bottom:1.75rem;">

            {{-- ===== BAGIAN 2: Dokumen Pendukung ===== --}}
            <fieldset style="border:none;padding:0;margin:0 0 1.75rem 0;">
                <legend style="font-size:1rem;font-weight:700;color:#0f172a;margin-bottom:1rem;">
                    2. Dokumen pendukung
                </legend>

                @foreach ([
                    ['nib',        'Nomor Induk Berusaha (NIB)',  'PDF',          '.pdf'],
                    ['identitas',  'Identitas pemilik usaha',     'PDF',          '.pdf'],
                    ['foto_usaha', 'Foto tempat usaha',           'JPG atau PNG', '.jpg,.jpeg,.png'],
                ] as [$name, $label, $ket, $accept])
                <label style="
                    display:flex;align-items:center;justify-content:space-between;gap:1rem;
                    border:1.5px dashed #e2e8f0;
                    border-radius:.75rem;
                    padding:.85rem 1rem;
                    margin-bottom:.75rem;
                    cursor:pointer;
                    transition:border-color .15s;
                " onmouseover="this.style.borderColor='#15803d'" onmouseout="this.style.borderColor='#e2e8f0'">
                    <div>
                        <p style="font-size:.85rem;font-weight:600;color:#374151;">{{ $label }}</p>
                        <p style="font-size:.75rem;color:#94a3b8;margin-top:.15rem;">Format: {{ $ket }} · Maks. 5 MB</p>
                    </div>
                    <span style="
                        background:#f0fdf4;
                        color:#15803d;
                        border:1px solid #bbf7d0;
                        border-radius:.5rem;
                        padding:.35rem .75rem;
                        font-size:.75rem;
                        font-weight:600;
                        white-space:nowrap;
                        flex-shrink:0;
                    ">Pilih File</span>
                    <input type="file" name="{{ $name }}" required
                           accept="{{ $accept }}"
                           data-maks-mb="5"
                           style="position:absolute;width:1px;height:1px;opacity:0;">
                </label>
                @endforeach
            </fieldset>

            {{-- Divider --}}
            <hr style="border:none;border-top:1px solid #f1f5f9;margin-bottom:1.75rem;">

            {{-- ===== BAGIAN 3: Akun ===== --}}
            <fieldset style="border:none;padding:0;margin:0 0 1.5rem 0;">
                <legend style="font-size:1rem;font-weight:700;color:#0f172a;margin-bottom:1rem;">
                    3. Akun
                </legend>

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
                    {{-- Password --}}
                    <label style="{{ $labelStyle }}">
                        Password <span style="color:#dc2626;">*</span>
                        <div style="position:relative;margin-top:.35rem;">
                            <input id="pwd-daftar" name="password" type="password"
                                   required minlength="4"
                                   placeholder="Minimal 4 karakter"
                                   autocomplete="new-password"
                                   style="
                                       width:100%;box-sizing:border-box;
                                       border:1.5px solid #e2e8f0;border-radius:.75rem;
                                       padding:.7rem 2.75rem .7rem 1rem;
                                       font-size:.875rem;color:#0f172a;background:#f8fafc;outline:none;
                                   "
                                   onfocus="this.style.borderColor='#15803d'"
                                   onblur="this.style.borderColor='#e2e8f0'">
                            <button type="button"
                                    data-lihat-password="pwd-daftar"
                                    aria-label="Tampilkan password" aria-pressed="false"
                                    style="position:absolute;right:.75rem;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:#94a3b8;padding:0;">
                                <svg style="width:1.1rem;height:1.1rem;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                            </button>
                        </div>
                    </label>

                    {{-- Konfirmasi Password --}}
                    <label style="{{ $labelStyle }}">
                        Konfirmasi Password <span style="color:#dc2626;">*</span>
                        <div style="position:relative;margin-top:.35rem;">
                            <input id="pwd-confirm" name="password_confirmation" type="password"
                                   required minlength="4"
                                   placeholder="Ulangi password Anda"
                                   autocomplete="new-password"
                                   style="
                                       width:100%;box-sizing:border-box;
                                       border:1.5px solid #e2e8f0;border-radius:.75rem;
                                       padding:.7rem 2.75rem .7rem 1rem;
                                       font-size:.875rem;color:#0f172a;background:#f8fafc;outline:none;
                                   "
                                   onfocus="this.style.borderColor='#15803d'"
                                   onblur="this.style.borderColor='#e2e8f0'">
                            <button type="button"
                                    data-lihat-password="pwd-confirm"
                                    aria-label="Tampilkan password" aria-pressed="false"
                                    style="position:absolute;right:.75rem;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:#94a3b8;padding:0;">
                                <svg style="width:1.1rem;height:1.1rem;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                            </button>
                        </div>
                    </label>
                </div>
            </fieldset>

            {{-- Notifikasi kuning "Menunggu Verifikasi" --}}
            <div style="
                background:#fffbeb;
                border:1px solid #fcd34d;
                border-radius:.75rem;
                padding:.85rem 1rem;
                font-size:.8rem;
                color:#78350f;
                margin-bottom:1.25rem;
                line-height:1.5;
            ">
                <strong>Info:</strong> Setelah mendaftar, toko Anda akan berstatus
                <strong>Menunggu Verifikasi</strong> dan perlu ditinjau oleh Admin
                sebelum tampil di katalog publik.
            </div>

            {{-- Pesan demo / error --}}
            <p data-pesan role="status"
               style="display:none;background:#f0fdf4;border:1px solid #bbf7d0;border-radius:.75rem;padding:.75rem 1rem;font-size:.8rem;text-align:center;color:#15803d;margin-bottom:1rem;">
            </p>

            {{-- Tombol submit --}}
            <div style="text-align:center;">
                <button type="submit"
                    style="
                        background:#15803d;
                        color:white;border:none;
                        border-radius:.75rem;
                        padding:.85rem 2.5rem;
                        font-size:.9rem;font-weight:700;
                        cursor:pointer;
                        transition:background .15s;
                        letter-spacing:.01em;
                    "
                    onmouseover="this.style.background='#166534'"
                    onmouseout="this.style.background='#15803d'"
                >
                    Daftar Toko Sekarang
                </button>
            </div>
        </form>

        {{-- Link login --}}
        <p style="margin-top:1.5rem;padding-top:1.25rem;border-top:1px solid #f1f5f9;text-align:center;font-size:.8rem;color:#64748b;">
            Sudah punya toko?
            <a href="{{ route('login') }}"
               style="color:#15803d;font-weight:700;text-decoration:underline;">
                Login Toko
            </a>
        </p>
    </div>
</div>
@endsection
