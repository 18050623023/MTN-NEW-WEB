{{-- Balik halaman. Kitab Arab dibaca dari kanan: kiri = lanjut. --}}
<div x-show="last > 1" x-cloak class="pointer-events-none absolute inset-x-0 top-0 bottom-16 flex items-center justify-between px-4 text-krem *:pointer-events-auto">
    <button type="button" x-on:click="turn(1)" :disabled="spread >= last" class="flex w-20 flex-col items-center gap-1.5 text-xs font-semibold disabled:invisible">
        <span class="flex size-14 items-center justify-center rounded-full border border-krem/25 bg-hijau-tua/60 hover:bg-hijau">@include('partials.icon', ['name' => 'chevron-left', 'class' => 'size-6', 'stroke' => 2])</span>
        Berikutnya
    </button>
    <button type="button" x-on:click="turn(-1)" :disabled="spread <= 1" class="flex w-20 flex-col items-center gap-1.5 text-xs font-semibold disabled:invisible">
        <span class="flex size-14 items-center justify-center rounded-full border border-krem/25 bg-hijau-tua/60 hover:bg-hijau">@include('partials.icon', ['name' => 'chevron-right', 'class' => 'size-6', 'stroke' => 2])</span>
        Sebelumnya
    </button>
</div>
