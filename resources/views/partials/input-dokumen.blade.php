<label class="block rounded-xl border border-dashed border-white/50 bg-white/10 p-3">
    <span class="block text-sm font-semibold">{{ $label }} <span class="text-red-300">*</span></span>
    <span class="mt-0.5 block text-xs text-white/80">{{ $keterangan }} · Maks. 5 MB</span>
    <input type="file" name="{{ $nama }}" required accept="{{ $accept }}" data-maks-mb="5"
           class="mt-2 block w-full text-xs file:mr-3 file:cursor-pointer file:rounded-lg file:border-0 file:bg-white file:px-3 file:py-2 file:text-xs file:font-semibold file:text-brand-700">
</label>
