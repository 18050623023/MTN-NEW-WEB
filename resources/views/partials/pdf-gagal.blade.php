<div class="flex flex-col items-center gap-4 text-center" role="alert">
    <p class="text-abu">Bacaan tidak tersedia. Periksa sambungan internet, lalu coba lagi.</p>
    <div class="flex flex-wrap justify-center gap-2">
        <button type="button" x-on:click="load()" class="h-11 rounded-full bg-hijau px-5 text-sm font-semibold text-white hover:bg-hijau-tua">Coba lagi</button>
        <a href="{{ $amalan->pdfLink() }}" class="flex h-11 items-center rounded-full border border-garis bg-white px-5 text-sm font-semibold">Buka file PDF</a>
    </div>
</div>
