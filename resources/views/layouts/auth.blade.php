<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') · Portal Oleh-Oleh Khas Sumbawa</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="relative isolate flex min-h-dvh flex-col bg-[#4a1630]">
    <div class="fixed inset-0 -z-10 bg-cover bg-center" style="background-image: url('@yield('background')')"></div>

    <div class="p-4 sm:p-6">
        <a href="{{ route('beranda') }}" class="inline-flex items-center gap-3 rounded-xl px-3 py-2 text-sm font-semibold text-white hover:bg-white/10">
            <span aria-hidden="true">←</span> Kembali ke Portal
        </a>
    </div>

    <main class="flex flex-1 items-start justify-center px-4 py-10 pb-12">
        @yield('content')
    </main>
</body>
</html>
