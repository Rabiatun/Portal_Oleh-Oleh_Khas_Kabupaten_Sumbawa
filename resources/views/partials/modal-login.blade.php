<dialog id="modal-login" class="w-[calc(100%-2rem)] max-w-md rounded-3xl bg-cover bg-center p-4 shadow-xl backdrop:bg-black/50 sm:p-6" style="background-image: url('{{ asset('images/bg-songket.webp') }}')">
    <div class="rounded-2xl border border-white/20 bg-black/50 p-6 text-center text-white backdrop-blur-md sm:p-8">
        <span class="mx-auto grid size-16 place-items-center rounded-2xl bg-brand-600">
            <svg class="size-9" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"><path d="M4 10v11h16V10M3 10l2-7h14l2 7H3ZM9 21v-6h6v6"/></svg>
        </span>
        <h2 class="mt-4 text-2xl font-bold tracking-wide">LOGIN TOKO</h2>
        <p class="mt-1 text-xs font-medium">PORTAL OLEH-OLEH SUMBAWA</p>

        <div class="mt-6 space-y-3">
            <a href="{{ route('login') }}"
               class="block w-full rounded-xl bg-brand-600 py-3 text-sm font-semibold text-white hover:bg-brand-700">
                Masuk ke Dashboard Toko
            </a>
            <a href="{{ route('daftar-toko') }}"
               class="block w-full rounded-xl border border-white/40 bg-white/10 py-3 text-sm font-semibold hover:bg-white/20">
                Daftar Toko Baru
            </a>
        </div>

        <button type="button" data-modal-close class="mt-5 text-sm opacity-75 hover:opacity-100 hover:underline">
            Kembali ke Halaman Utama
        </button>
    </div>
</dialog>
