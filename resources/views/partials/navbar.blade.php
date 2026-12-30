@php
    $menu = [
        'beranda'   => __('Beranda'),
        'katalog'   => __('Katalog'),
        'toko'      => __('Toko'),
        'tersimpan' => __('Tersimpan'),
    ];
    $locale = app()->getLocale();
@endphp
<header class="sticky top-0 z-40 rounded-b-2xl bg-white shadow-md">
    <div class="mx-auto flex h-20 max-w-[1800px] items-center justify-between gap-4 px-4 sm:px-8 lg:px-12">
        <a href="{{ route('beranda') }}" class="flex min-w-0 items-center gap-3">
            <img src="{{ asset('images/logo-sumbawa.webp') }}" alt="Lambang Kabupaten Sumbawa" class="h-14 w-auto">
            <img src="{{ asset('images/logo-uts.webp') }}" alt="Universitas Teknologi Sumbawa" class="hidden h-14 w-auto sm:block">
            <span class="leading-tight">
                <span class="block text-sm font-semibold sm:text-base">Portal Oleh-Oleh Khas</span>
                <span class="block text-xs sm:text-sm">Kabupaten Sumbawa</span>
            </span>
        </a>

        <nav class="hidden items-center gap-2 lg:flex">
            @foreach ($menu as $rute => $label)
                <a href="{{ route($rute) }}"
                   class="rounded-xl border px-4 py-2 text-sm font-medium xl:px-6 {{ request()->routeIs($rute) ? 'border-brand-100 bg-brand-100 text-brand-700 shadow-sm' : 'border-transparent text-slate-700 hover:bg-brand-50' }}">
                    {{ $label }}
                </a>
            @endforeach
        </nav>

        <div class="flex items-center gap-2">
            {{-- Language switcher --}}
            <div class="hidden items-center gap-1 rounded-xl border border-slate-200 bg-slate-50 p-1 sm:flex">
                <a href="{{ route('lang.switch', 'id') }}"
                   class="rounded-lg px-3 py-1 text-xs font-semibold transition-all
                          {{ $locale === 'id' ? 'bg-brand-600 text-white shadow-sm' : 'text-slate-500 hover:bg-white hover:text-slate-900' }}">
                    ID
                </a>
                <a href="{{ route('lang.switch', 'en') }}"
                   class="rounded-lg px-3 py-1 text-xs font-semibold transition-all
                          {{ $locale === 'en' ? 'bg-brand-600 text-white shadow-sm' : 'text-slate-500 hover:bg-white hover:text-slate-900' }}">
                    ENG
                </a>
            </div>

            <button type="button" data-modal-open="modal-login"
                class="hidden rounded-xl border border-brand-600 px-4 py-2 text-sm font-medium text-brand-600 hover:bg-brand-50 sm:block">
                {{ __('Login Toko') }}
            </button>

            <button type="button" data-menu-toggle aria-expanded="false" aria-controls="menu-mobile" aria-label="Menu"
                class="rounded-xl border border-brand-600 p-2 text-brand-600 lg:hidden">
                <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/>
                </svg>
            </button>
        </div>
    </div>

    {{-- Mobile menu --}}
    <nav id="menu-mobile" class="hidden space-y-1 border-t border-slate-100 px-4 py-3 lg:hidden">
        @foreach ($menu as $rute => $label)
            <a href="{{ route($rute) }}"
               class="block rounded-xl px-4 py-2.5 text-sm font-medium
                      {{ request()->routeIs($rute) ? 'bg-brand-100 text-brand-700' : 'text-slate-700 hover:bg-brand-50' }}">
                {{ $label }}
            </a>
        @endforeach

        {{-- Language switcher mobile --}}
        <div class="flex gap-2 px-4 pb-1 pt-2">
            <a href="{{ route('lang.switch', 'id') }}"
               class="rounded-lg border px-3 py-1 text-xs font-semibold transition-all
                      {{ $locale === 'id' ? 'border-brand-600 bg-brand-600 text-white' : 'border-slate-200 text-slate-500 hover:border-brand-600 hover:text-brand-600' }}">
                ID
            </a>
            <a href="{{ route('lang.switch', 'en') }}"
               class="rounded-lg border px-3 py-1 text-xs font-semibold transition-all
                      {{ $locale === 'en' ? 'border-brand-600 bg-brand-600 text-white' : 'border-slate-200 text-slate-500 hover:border-brand-600 hover:text-brand-600' }}">
                ENG
            </a>
        </div>

        <button type="button" data-modal-open="modal-login"
            class="block w-full rounded-xl px-4 py-2.5 text-left text-sm font-medium text-brand-600 hover:bg-brand-50 sm:hidden">
            {{ __('Login Toko') }}
        </button>
    </nav>
</header>
