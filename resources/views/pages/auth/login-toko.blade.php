@extends('layouts.auth')

@section('title', 'Login Toko')
@section('background', asset('images/bg-songket-toko.webp'))

@section('content')
<div class="w-full max-w-md">
    <div style="
        background: white;
        border-radius: 1.5rem;
        box-shadow: 0 20px 60px rgba(0,0,0,0.25);
        padding: 2.5rem 2rem;
        text-align: center;
    ">
        {{-- Ikon toko --}}
        <div style="
            width: 5rem;
            height: 5rem;
            margin: 0 auto;
            border-radius: 1rem;
            background: linear-gradient(135deg, #15803d, #57b236);
            display: flex;
            align-items: center;
            justify-content: center;
        ">
            <img src="{{ asset('images/ikon-toko.webp') }}" alt="" style="width:3rem;height:3rem;object-fit:contain;">
        </div>

        <h1 style="margin-top:1rem;font-size:1.75rem;font-weight:800;color:#15803d;letter-spacing:.05em;">
            LOGIN TOKO
        </h1>
        <p style="margin-top:.35rem;font-size:.75rem;font-weight:600;color:#475569;letter-spacing:.05em;">
            PORTAL OLEH-OLEH SUMBAWA
        </p>

        {{-- Form --}}
        <form method="post" data-form-demo style="margin-top:2rem;text-align:left;">
            @csrf

            {{-- Username --}}
            <label style="display:block;margin-bottom:1rem;">
                <span style="display:block;font-size:.8rem;font-weight:600;color:#374151;margin-bottom:.4rem;">
                    Username
                </span>
                <input
                    name="username"
                    required
                    placeholder="Username toko Anda"
                    autocomplete="username"
                    style="
                        width:100%;
                        box-sizing:border-box;
                        border:1.5px solid #e2e8f0;
                        border-radius:.75rem;
                        padding:.75rem 1rem;
                        font-size:.875rem;
                        color:#0f172a;
                        background:#f8fafc;
                        outline:none;
                        transition:border-color .15s;
                    "
                    onfocus="this.style.borderColor='#15803d'"
                    onblur="this.style.borderColor='#e2e8f0'"
                >
            </label>

            {{-- Password --}}
            <label style="display:block;margin-bottom:.75rem;">
                <span style="display:block;font-size:.8rem;font-weight:600;color:#374151;margin-bottom:.4rem;">
                    Password
                </span>
                <div style="position:relative;">
                    <input
                        id="pwd-toko"
                        name="password"
                        type="password"
                        required
                        placeholder="Password toko Anda"
                        autocomplete="current-password"
                        style="
                            width:100%;
                            box-sizing:border-box;
                            border:1.5px solid #e2e8f0;
                            border-radius:.75rem;
                            padding:.75rem 2.75rem .75rem 1rem;
                            font-size:.875rem;
                            color:#0f172a;
                            background:#f8fafc;
                            outline:none;
                            transition:border-color .15s;
                        "
                        onfocus="this.style.borderColor='#15803d'"
                        onblur="this.style.borderColor='#e2e8f0'"
                    >
                    <button
                        type="button"
                        data-lihat-password="pwd-toko"
                        aria-label="Tampilkan password"
                        aria-pressed="false"
                        style="
                            position:absolute;right:.75rem;top:50%;
                            transform:translateY(-50%);
                            background:none;border:none;cursor:pointer;
                            color:#94a3b8;padding:0;
                        "
                    >
                        <svg style="width:1.1rem;height:1.1rem;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                    </button>
                </div>
            </label>

            {{-- Ingat saya --}}
            <label style="display:flex;align-items:center;gap:.5rem;font-size:.8rem;color:#374151;margin-bottom:1rem;cursor:pointer;">
                <input type="checkbox" name="remember" style="width:1rem;height:1rem;accent-color:#15803d;">
                Ingat saya
            </label>

            {{-- Pesan demo --}}
            <p data-pesan role="status"
               style="display:none;background:#f0fdf4;border:1px solid #bbf7d0;border-radius:.75rem;padding:.75rem 1rem;font-size:.8rem;text-align:center;color:#15803d;margin-bottom:1rem;">
            </p>

            {{-- Tombol submit --}}
            <button
                type="submit"
                style="
                    width:100%;
                    background:#15803d;
                    color:white;
                    border:none;
                    border-radius:.75rem;
                    padding:.85rem 1rem;
                    font-size:.9rem;
                    font-weight:700;
                    cursor:pointer;
                    transition:background .15s;
                    letter-spacing:.01em;
                "
                onmouseover="this.style.background='#166534'"
                onmouseout="this.style.background='#15803d'"
            >
                Masuk ke Dashboard Toko
            </button>
        </form>

        {{-- Link daftar --}}
        <div style="margin-top:1.5rem;padding-top:1.25rem;border-top:1px solid #f1f5f9;font-size:.8rem;color:#64748b;">
            Belum punya akun toko?
            <a href="{{ route('daftar-toko') }}"
               style="color:#15803d;font-weight:700;text-decoration:underline;">
                Daftar Toko Baru
            </a>
        </div>
    </div>
</div>
@endsection
