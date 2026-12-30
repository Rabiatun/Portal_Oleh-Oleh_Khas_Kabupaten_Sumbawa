<footer class="bg-[#0f3f2e] text-white">
    <div class="mx-auto max-w-[1800px] px-6 py-12 sm:px-10 lg:py-16">
        <div class="grid gap-10 sm:grid-cols-2 lg:grid-cols-[2fr_1fr_1fr]">
            <div class="sm:col-span-2 lg:col-span-1">
                <div class="flex items-center gap-4">
                    <img src="{{ asset('images/logo-sumbawa.webp') }}" alt="" class="h-16 w-auto">
                    <img src="{{ asset('images/logo-uts.webp') }}" alt="" class="h-16 w-auto">
                    <p class="leading-tight"><span class="block font-semibold">Portal Oleh-Oleh Khas</span><span class="text-sm">Kabupaten Sumbawa, Nusa Tenggara Barat</span></p>
                </div>
                <p class="mt-6 max-w-xl text-sm sm:text-base">{{ __('Portal informasi produk oleh-oleh khas Kabupaten Sumbawa, Nusa Tenggara Barat.') }}</p>
                <p class="mt-2 text-sm text-gold">{{ __('Autentik · Berkualitas · Terpercaya') }}</p>
            </div>
            <div>
                <h3 class="font-semibold">{{ __('Tautan') }}</h3>
                <ul class="mt-4 space-y-3 text-sm">
                    <li><a class="hover:underline" href="{{ route('beranda') }}">{{ __('Beranda') }}</a></li>
                    <li><a class="hover:underline" href="{{ route('katalog') }}">{{ __('Katalog') }}</a></li>
                    <li><a class="hover:underline" href="{{ route('toko') }}">{{ __('Toko') }}</a></li>
                    <li><a class="hover:underline" href="{{ route('tersimpan') }}">{{ __('Tersimpan') }}</a></li>
                    <li><a class="hover:underline" href="{{ route('daftar-toko') }}">{{ __('Daftar Toko') }}</a></li>
                </ul>
            </div>
            <div>
                <h3 class="font-semibold">{{ __('Kontak') }}</h3>
                <ul class="mt-4 space-y-3 text-sm">
                    <li class="flex items-center gap-3">
                        <svg class="size-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linejoin="round" d="M12 21s7-6.2 7-12a7 7 0 1 0-14 0c0 5.800 7 12 7 12Z"/><circle cx="12" cy="9" r="2.5"/></svg>
                        Kabupaten Sumbawa, NTB
                    </li>
                    <li>
                        <a href="mailto:info@oleholehsumbawa.id" class="flex items-center gap-3 break-all hover:underline">
                            <svg class="size-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
                            info@oleholehsumbawa.id
                        </a>
                    </li>
                </ul>
            </div>
        </div>
        <p class="mt-10 border-t border-white/70 pt-8 text-center text-sm font-medium">© 2026 Portal Oleh-Oleh Sumbawa. Hak Cipta Dilindungi.</p>
    </div>
</footer>
