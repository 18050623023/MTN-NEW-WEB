{{-- Mushaf berbentuk kitab, khusus laptop. $awal: nomor surat, atau null = lanjutkan bacaan terakhir. --}}
<div
    class="hp:hidden"
    x-data="quranKitab(@js(\App\Support\Quran::dataUrl()), @js($awal))"
    x-on:buka-ayat.window="buka($event.detail)"
    x-on:keydown.escape.window="tutup()"
    x-on:keydown.left.window="turnKey($event, 1)"
    x-on:keydown.right.window="turnKey($event, -1)"
    x-effect="ayat, terpilih()"
>
    <section aria-label="Mushaf Al-Qur'an" class="bg-hijau-tua" :class="full && 'fixed inset-0 z-50 flex flex-col'">
        <div class="relative flex flex-col overflow-clip" :class="full && 'min-h-0 flex-1'">
            <div x-ref="stage" class="kitab-meja" :class="full && 'penuh min-h-0 flex-1'">
                <div class="kitab kitab-quran" data-tutup x-on:click="klik($event)">
                    <div class="kitab-papan"></div>
                    <div class="kitab-sisi kanan"></div>
                    <div class="kitab-sisi kiri"><div class="kitab-hal kitab-sampul" data-lembar="sampul">
                        <div class="kitab-bingkai">
                            <div class="kitab-hiasan pola-bintang"></div>
                            <span class="kitab-kecil">{{ $site['site_name'] }}</span>
                            <span lang="ar" dir="rtl" class="kitab-nama">اَلْقُرْاٰنُ الْكَرِيْمُ</span>
                            <span class="kitab-kecil">Al-Qur'an Al-Karim</span>
                        </div>
                    </div></div>
                </div>
            </div>

            <template x-if="status === 'loading'">
                <p role="status" class="pointer-events-none absolute inset-x-0 top-2 text-center text-sm font-semibold text-emas-muda">Membuka mushaf…</p>
            </template>
            <div x-show="status === 'error'" x-cloak class="absolute inset-0 z-10 flex items-center justify-center bg-hijau-tua/70 p-6">
                <div role="alert" class="flex flex-col items-center gap-4 rounded-3xl bg-white p-8 text-center">
                    <p class="text-abu">Mushaf gagal dimuat. Periksa sambungan internet, lalu coba lagi.</p>
                    <button type="button" x-on:click="load()" class="h-11 rounded-full bg-hijau px-5 text-sm font-semibold text-white hover:bg-hijau-tua">Coba lagi</button>
                </div>
            </div>

            @include('partials.kitab-panah')

            {{-- Laci daftar surat --}}
            <aside x-show="daftar" x-cloak x-transition.opacity aria-label="Daftar surat" class="absolute bottom-16 left-0 top-0 z-20 flex w-96 flex-col bg-krem text-tinta shadow-2xl shadow-black/50">
                @include('quran.daftar', ['laci' => true])
            </aside>

            {{-- Bilah bawah: menempel di tepi bawah layar selama mushaf masih terlihat --}}
            <div class="sticky bottom-0 z-20 grid h-16 shrink-0 grid-cols-[1fr_auto_1fr] items-center gap-6 bg-hijau-tua px-6 text-krem">
                {{-- Arti ayat yang diklik --}}
                <template x-if="ayat">
                    <div class="absolute bottom-full mb-4 flex max-h-80 w-[min(28rem,calc(50%-7rem))] flex-col gap-2 overflow-auto rounded-3xl bg-krem p-6 text-tinta shadow-2xl shadow-black/50" :class="ayat.kiri ? 'left-[calc(50%+1rem)]' : 'right-[calc(50%+1rem)]'">
                        <div class="flex items-center gap-2">
                            <span class="flex-1 font-bold text-hijau" x-text="`QS. ${ayat.surat.latin}: ${ayat.a}`"></span>
                            <button type="button" x-on:click="simpanAyat()" class="flex h-10 items-center gap-2 rounded-full border border-garis bg-white px-4 text-sm font-semibold hover:border-hijau">
                                @include('partials.icon', ['name' => 'bookmark', 'class' => 'size-4', 'stroke' => 2])
                                <span x-text="tersimpan ? 'Tersimpan' : 'Simpan ayat'"></span>
                            </button>
                            <button type="button" x-on:click="ayat = null" aria-label="Tutup arti" class="flex size-10 items-center justify-center rounded-full hover:bg-pasir">
                                @include('partials.icon', ['name' => 'x', 'class' => 'size-5', 'stroke' => 2])
                            </button>
                        </div>
                        <p class="italic leading-relaxed text-hijau" x-text="ayat.latin"></p>
                        <p class="leading-relaxed" x-text="ayat.arti"></p>
                    </div>
                </template>

                <button type="button" x-on:click="daftar = !daftar; if (daftar) $nextTick(() => $root.querySelector('aside input').focus())" :aria-expanded="daftar" class="flex h-11 items-center gap-2.5 justify-self-start rounded-full border border-emas/55 px-5 text-sm font-semibold text-emas-muda hover:bg-krem/10">
                    @include('partials.icon', ['name' => 'search', 'class' => 'size-[18px]', 'stroke' => 2]) Cari surat
                </button>
                <div class="flex items-center gap-4">
                    <span class="text-sm font-semibold tabular-nums" x-text="label"></span>
                    <input type="range" dir="rtl" min="1" :max="last" :value="spread" x-show="last > 1" x-cloak aria-label="Pindah halaman" x-on:change="goTo(Number($event.target.value))" class="w-36 cursor-pointer accent-emas xl:w-64">
                </div>
                <div class="flex items-center justify-end gap-2">
                    <div x-show="full" x-cloak class="flex">
                        <button type="button" x-on:click="setZoom(zoom - 0.25)" :disabled="zoom <= 1" aria-label="Perkecil mushaf" class="flex size-11 items-center justify-center rounded-full hover:bg-krem/10 disabled:opacity-40">
                            @include('partials.icon', ['name' => 'minus', 'class' => 'size-5', 'stroke' => 2.2])
                        </button>
                        <button type="button" x-on:click="setZoom(zoom + 0.25)" :disabled="zoom >= 2.5" aria-label="Perbesar mushaf" class="flex size-11 items-center justify-center rounded-full hover:bg-krem/10 disabled:opacity-40">
                            @include('partials.icon', ['name' => 'plus', 'class' => 'size-5', 'stroke' => 2.2])
                        </button>
                    </div>
                    <button type="button" x-on:click="full ? close() : show()" class="flex h-11 items-center gap-2 rounded-full bg-krem px-5 text-sm font-semibold text-hijau-tua hover:bg-white">
                        <span x-show="!full">@include('partials.icon', ['name' => 'expand', 'class' => 'size-4', 'stroke' => 2])</span>
                        <span x-text="full ? 'Tutup' : 'Layar penuh'">Layar penuh</span>
                    </button>
                </div>
            </div>
        </div>
    </section>
</div>
