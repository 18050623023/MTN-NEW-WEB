{{-- Galeri foto: ketuk foto untuk melihatnya sebesar layar. Perlu: $foto (alamat gambar), $judul. --}}
<div x-data="galeri(@js($foto))">
    <div class="grid grid-cols-3 gap-1.5 md:grid-cols-4 md:gap-2.5">
        @foreach ($foto as $alamat)
            <button type="button" x-on:click="buka({{ $loop->index }})" aria-label="Perbesar foto {{ $loop->iteration }}" class="group aspect-square overflow-hidden rounded-xl bg-pasir">
                <img src="{{ $alamat }}" alt="{{ $judul }}, foto {{ $loop->iteration }}" loading="lazy" class="size-full object-cover transition-transform duration-300 group-hover:scale-105">
            </button>
        @endforeach
    </div>

    <template x-if="full">
        <div
            role="dialog" aria-modal="true" aria-label="Foto {{ $judul }}"
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/95 text-white"
            x-on:keydown.escape.window="close()"
            x-on:keydown.left.window="geser(-1)"
            x-on:keydown.right.window="geser(1)"
            x-on:touchstart.passive="sentuh($event)"
            x-on:touchend.passive="lepas($event)"
            x-on:click.self="close()"
        >
            <img :src="foto[i]" alt="{{ $judul }}" class="max-h-full max-w-full object-contain">
            <span x-show="foto.length > 1" x-text="`${i + 1} / ${foto.length}`" class="absolute left-4 top-5 rounded-full bg-black/50 px-3 py-1 text-sm font-semibold tabular-nums"></span>
            <button type="button" x-on:click="close()" aria-label="Tutup" class="absolute right-3 top-3 flex size-12 items-center justify-center rounded-full bg-black/50 hover:bg-white/15">
                @include('partials.icon', ['name' => 'x', 'class' => 'size-6', 'stroke' => 2])
            </button>
            <button type="button" x-show="foto.length > 1" x-on:click="geser(-1)" aria-label="Foto sebelumnya" class="absolute left-3 flex size-12 items-center justify-center rounded-full bg-black/50 hover:bg-white/15">
                @include('partials.icon', ['name' => 'chevron-left', 'class' => 'size-6', 'stroke' => 2])
            </button>
            <button type="button" x-show="foto.length > 1" x-on:click="geser(1)" aria-label="Foto berikutnya" class="absolute right-3 flex size-12 items-center justify-center rounded-full bg-black/50 hover:bg-white/15">
                @include('partials.icon', ['name' => 'chevron-right', 'class' => 'size-6', 'stroke' => 2])
            </button>
        </div>
    </template>
</div>
