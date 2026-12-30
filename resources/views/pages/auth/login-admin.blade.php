@extends('layouts.auth')

@section('title', 'Sign In Super Admin')
@section('background', asset('images/bg-songket.webp'))

@section('content')
    <div class="w-full max-w-lg rounded-3xl border border-white/20 bg-slate-400/30 p-6 text-center text-white shadow-2xl backdrop-blur-md sm:p-10">
        <img src="{{ asset('images/ikon-admin.webp') }}" alt="" class="mx-auto size-20 rounded-2xl  bg-gradient-to-br from-[#5b1f30] to-[#c4506f] p-2 sm:size-24">
        <h1 class="mt-4 text-3xl font-bold text-[#a83253] sm:text-4xl">SIGN IN</h1>
        <p class="mt-2 text-xs font-semibold sm:text-sm">SUPER ADMIN PORTAL OLEH-OLEH SUMBAWA</p>

        {{-- action dan proses login disambungkan pada tahap backend --}}
        <form method="post" data-form-demo class="mt-8 space-y-5 text-left">
            @csrf
            <label class="block"><span class="sr-only">Username</span>
                <input name="username" required placeholder="Username admin" autocomplete="username" class="w-full rounded-xl bg-white/90 px-4 py-3 text-sm text-slate-900 shadow-inner focus:ring-2 focus:ring-white/70"></label>
            @include('partials.input-password', ['nama' => 'password', 'min' => 1, 'placeholder' => 'Password admin', 'autocomplete' => 'current-password'])
            <label class="flex items-center gap-2 text-sm font-semibold"><input type="checkbox" name="remember" class="size-4"> Ingat saya</label>
            <p data-pesan role="status" class="hidden rounded-xl bg-accent-50 p-3 text-center text-sm text-accent-800"></p>
            <div class="text-center">
                <button class="rounded-xl bg-gradient-to-r from-[#5b1f30] to-[#c4506f] px-7 py-3 text-sm font-semibold shadow-lg hover:brightness-110">Masuk Sebagai Admin</button>
            </div>
        </form>

        <div class="mt-7 border-t border-white/30 pt-5 text-sm font-semibold"><a href="{{ route('beranda') }}" class="hover:underline">Kembali ke Halaman Utama</a></div>
    </div>
@endsection
