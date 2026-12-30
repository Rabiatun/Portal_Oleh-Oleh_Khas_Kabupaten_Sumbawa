<div class="relative">
    <input id="{{ $nama }}" name="{{ $nama }}" type="password" required minlength="{{ $min }}" placeholder="{{ $placeholder }}" autocomplete="{{ $autocomplete }}"
           class="w-full rounded-xl bg-white/90 py-3 pl-4 pr-12 text-sm text-slate-900 shadow-inner focus:ring-2 focus:ring-white/70">
    <button type="button" data-lihat-password="{{ $nama }}" aria-pressed="false" aria-label="Tampilkan password"
            class="group absolute inset-y-0 right-0 grid w-12 place-items-center text-slate-700">
        <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.500-7 10-7 10 7 10 7-3.500 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/><path class="group-aria-pressed:hidden" d="m4 4 16 16"/></svg>
    </button>
</div>
