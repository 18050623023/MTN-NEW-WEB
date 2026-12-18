{{--
    Pembaca PDF di dalam halaman (tanpa tab baru & tanpa penampil bawaan browser).
    - HP & tablet : halaman digulir ke bawah.
    - Laptop      : tampil seperti kitab terbuka, lembarnya bisa dibalik.
    $inline = true : langsung tampil di halaman amalan.
    $inline = false: hanya muncul layar penuh saat tombol "PDF asli" ditekan.
    Harus berada di dalam x-data="counter(...)" karena memakai penghitung dzikir.
--}}
<div
    x-data="pdfReader(@js($amalan->pdfReaderUrl()), @js($inline))"
    x-on:buka-pdf.window="open()"
    x-on:keydown.escape.window="full && close()"
    x-on:keydown.left.window="turnKey($event, 1)"
    x-on:keydown.right.window="turnKey($event, -1)"
    x-show="inline || full"
    x-cloak
>
    <section aria-label="Bacaan {{ $amalan->title }}" class="bg-pasir" :class="full && 'fixed inset-0 z-50 flex flex-col'" style="background-image: url('{{ asset('images/logo-1.jpg') }}'); background-size: cover; background-position: center; background-attachment: fixed;">

        {{-- Bilah atas saat layar penuh (HP & tablet) --}}
        <div x-show="full && !book" x-cloak class="shrink-0 bg-hijau-tua pt-[env(safe-area-inset-top)] text-krem">
            <div class="flex h-14 items-center gap-1 pl-1 pr-2">
                <button type="button" x-on:click="close()" aria-label="Kembali" class="flex size-12 shrink-0 items-center justify-center rounded-full hover:bg-krem/10">
                    @include('partials.icon', ['name' => 'chevron-left', 'class' => 'size-6', 'stroke' => 2])
                </button>
                <div class="flex min-w-0 flex-1 flex-col">
                    <span class="truncate font-semibold leading-tight">{{ $amalan->title }}</span>
                    <span class="text-xs text-abu-muda" x-show="total" x-text="label"></span>
                </div>
                <button type="button" x-on:click="setZoom(zoom - 0.25)" :disabled="zoom <= 1" aria-label="Perkecil" class="flex size-11 items-center justify-center rounded-full hover:bg-krem/10 disabled:opacity-40">
                    @include('partials.icon', ['name' => 'minus', 'class' => 'size-5', 'stroke' => 2.2])
                </button>
                <button type="button" x-on:click="setZoom(zoom + 0.25)" :disabled="zoom >= maxZoom" aria-label="Perbesar" class="flex size-11 items-center justify-center rounded-full hover:bg-krem/10 disabled:opacity-40">
                    @include('partials.icon', ['name' => 'plus', 'class' => 'size-5', 'stroke' => 2.2])
                </button>
            </div>
        </div>

        {{-- ==================== HP & tablet: gulir ==================== --}}
        <div x-show="!full && !book" class="flex items-center gap-2 px-4 py-3">
            <span class="min-w-0 flex-1 text-sm font-semibold text-emas-tua" x-text="total ? `${total} halaman` : 'Bacaan'">Bacaan</span>
            <a href="{{ route('pdf', ['slug' => $amalan->slug, 'unduh' => 1]) }}" download="{{ $amalan->pdfDownloadFilename() }}" aria-label="Unduh PDF" class="flex size-11 items-center justify-center rounded-full border border-garis bg-white">
                @include('partials.icon', ['name' => 'download', 'class' => 'size-[18px]', 'stroke' => 2])
            </a>
            <button type="button" x-on:click="open()" class="flex h-11 items-center gap-2 rounded-full bg-hijau px-5 text-sm font-semibold text-white hover:bg-hijau-tua">
                @include('partials.icon', ['name' => 'expand', 'class' => 'size-4', 'stroke' => 2]) Layar penuh
            </button>
        </div>

        <div x-ref="scroller" x-show="!book" tabindex="-1" class="outline-none" :class="full && 'min-h-0 flex-1 touch-pan-x touch-pan-y overflow-auto overscroll-contain pb-[env(safe-area-inset-bottom)]'">
            <div x-show="status === 'loading'" class="flex flex-col items-center gap-3 px-4 py-16 text-sm font-semibold text-emas-tua" role="status">
                <span class="size-9 animate-spin rounded-full border-[3px] border-pasir-tua border-t-hijau"></span>
                Memuat bacaan…
            </div>
            <div x-show="status === 'error'" x-cloak class="px-4 py-12">@include('partials.pdf-gagal')</div>
            <div x-ref="pages" x-show="status === 'ready'" x-on:click="tapPage($event)"></div>
        </div>

        {{-- ==================== Laptop: kitab ==================== --}}
        <div x-show="book" class="relative flex flex-col" :class="full && 'min-h-0 flex-1'">
            <div x-ref="stage" class="kitab-meja" :class="full && 'penuh min-h-0 flex-1'">
                <div class="kitab" data-tutup x-on:click="turnAt($event)">
                    <div class="kitab-papan"></div>
                    <div class="kitab-sisi kanan"></div>
                    <div class="kitab-sisi kiri"><div class="kitab-hal kitab-sampul" data-lembar="sampul">
                        <div class="kitab-bingkai">
                            <div class="kitab-hiasan pola-bintang"></div>
                            <span class="kitab-kecil">{{ $amalan->category->name ?? 'Amalan' }}</span>
                            <span class="kitab-nama">{{ $amalan->title }}</span>
                            <span class="kitab-kecil">{{ $site['site_name'] }}</span>
                        </div>
                    </div></div>
                    <div class="kitab-simpanan" hidden>
                        <div class="kitab-hal kitab-kertas" data-lembar="judul">
                            <div class="kitab-bingkai">
                                <div class="kitab-hiasan pola-bintang"></div>
                                <img src="{{ asset('images/logoresmimtn.png') }}" alt="" class="relative w-[16cqw]">
                                <span class="kitab-nama">{{ $amalan->title }}</span>
                                <span class="kitab-kecil">{{ $amalan->subtitle ?: $site['site_name'] }}</span>
                            </div>
                        </div>
                        <div class="kitab-hal kitab-kertas" data-lembar="penutup">
                            <div class="kitab-bingkai"><div class="kitab-hiasan pola-bintang"></div></div>
                        </div>
                    </div>
                </div>
            </div>

            <template x-if="status === 'loading'">
                <p role="status" class="pointer-events-none absolute inset-x-0 top-3 text-center text-sm font-semibold text-emas-muda">Membuka kitab…</p>
            </template>
            <div x-show="status === 'error'" x-cloak class="absolute inset-0 z-10 flex items-center justify-center bg-hijau-tua/70 p-6">
                <div class="rounded-3xl bg-white p-8">@include('partials.pdf-gagal')</div>
            </div>

            @include('partials.kitab-panah')

            {{-- Bilah bawah --}}
            <div class="grid h-16 shrink-0 grid-cols-[1fr_auto_1fr] items-center gap-6 bg-hijau-tua px-6 text-krem">
                <div class="flex items-center gap-1">
                    <button type="button" x-on:click="tap()" aria-label="Tambah hitungan dzikir" class="flex h-11 items-center gap-2.5 rounded-full border border-emas/55 pl-4 pr-5 text-sm hover:bg-krem/10">
                        <span class="font-semibold text-emas-muda">Tasbih</span>
                        <span class="min-w-[4.5ch] text-left font-bold tabular-nums" x-text="`${count} / ${target}`">0</span>
                    </button>
                    <button type="button" x-on:click="reset()" x-show="count" x-cloak aria-label="Ulangi hitungan" class="flex size-11 items-center justify-center rounded-full hover:bg-krem/10">
                        @include('partials.icon', ['name' => 'refresh', 'class' => 'size-[18px]', 'stroke' => 2])
                    </button>
                </div>

                <div class="flex items-center gap-4">
                    <span class="text-sm font-semibold tabular-nums" x-show="total" x-text="label"></span>
                    <input type="range" dir="rtl" min="1" :max="last" :value="spread" x-show="last > 1" x-cloak aria-label="Pindah halaman" x-on:input="spread = Number($event.target.value)" x-on:change="goTo(Number($event.target.value))" class="w-40 cursor-pointer accent-emas xl:w-64">
                </div>

                <div class="flex items-center justify-end gap-2">
                    <div x-show="full" x-cloak class="flex">
                        <button type="button" x-on:click="setZoom(zoom - 0.25)" :disabled="zoom <= 1" aria-label="Perkecil kitab" class="flex size-11 items-center justify-center rounded-full hover:bg-krem/10 disabled:opacity-40">
                            @include('partials.icon', ['name' => 'minus', 'class' => 'size-5', 'stroke' => 2.2])
                        </button>
                        <button type="button" x-on:click="setZoom(zoom + 0.25)" :disabled="zoom >= maxZoom" aria-label="Perbesar kitab" class="flex size-11 items-center justify-center rounded-full hover:bg-krem/10 disabled:opacity-40">
                            @include('partials.icon', ['name' => 'plus', 'class' => 'size-5', 'stroke' => 2.2])
                        </button>
                    </div>
                    <a x-show="!full" href="{{ route('pdf', ['slug' => $amalan->slug, 'unduh' => 1]) }}" download="{{ $amalan->pdfDownloadFilename() }}" class="flex h-11 items-center gap-2 rounded-full px-4 text-sm font-semibold hover:bg-krem/10">
                        @include('partials.icon', ['name' => 'download', 'class' => 'size-[18px]', 'stroke' => 2]) Unduh
                    </a>
                    <button type="button" x-show="!full" x-on:click="open()" class="flex h-11 items-center gap-2 rounded-full bg-krem px-5 text-sm font-semibold text-hijau-tua hover:bg-white">
                        @include('partials.icon', ['name' => 'expand', 'class' => 'size-4', 'stroke' => 2]) Layar penuh
                    </button>
                    <button type="button" x-show="full" x-cloak x-on:click="close()" class="flex h-11 items-center gap-2 rounded-full bg-krem px-5 text-sm font-semibold text-hijau-tua hover:bg-white">
                        @include('partials.icon', ['name' => 'x', 'class' => 'size-4', 'stroke' => 2]) Tutup
                    </button>
                </div>
            </div>
        </div>
    </section>
</div>
