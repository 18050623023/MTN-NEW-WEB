{{-- Daftar 114 surat + pencarian. $laci = true: versi ramping di dalam mushaf (laptop). --}}
@php($laci ??= false)
<div x-data="daftarSurat()" @class(['flex flex-col', 'min-h-0 flex-1 gap-3 p-4' => $laci, 'mx-auto max-w-6xl gap-5 px-4 pb-12 pt-6 md:px-8 md:pb-20 laptop:pt-10' => ! $laci])>
    @if (! $laci)
        <h2 class="hidden font-judul text-4xl laptop:block">Daftar surat</h2>
    @endif

    <div class="flex items-center gap-2.5 rounded-2xl border border-garis bg-white px-4 text-abu focus-within:border-hijau">
        @include('partials.icon', ['name' => 'search', 'class' => 'size-5 shrink-0', 'stroke' => 2])
        <input type="search" x-model="q" x-on:input="tab = 'surat'" x-on:keydown.enter.prevent="bukaPertama()" aria-label="Cari surat" placeholder="Cari surat: Yasin, 36, atau Sapi…" class="h-13 min-w-0 flex-1 border-0 bg-transparent text-base text-tinta outline-none placeholder:text-abu">
    </div>

    @if (! $laci)
        <div role="tablist" class="grid max-w-md grid-cols-2 gap-1 rounded-xl bg-[#EFEADF] p-1 max-sm:max-w-none">
            <button type="button" role="tab" x-on:click="tab = 'surat'" :aria-selected="tab === 'surat'" :class="tab === 'surat' ? 'bg-white text-hijau shadow-sm' : 'text-abu'" class="h-10 rounded-[9px] text-sm font-semibold">114 Surat</button>
            <button type="button" role="tab" x-on:click="tab = 'juz'; q = ''" :aria-selected="tab === 'juz'" :class="tab === 'juz' ? 'bg-white text-hijau shadow-sm' : 'text-abu'" class="h-10 rounded-[9px] text-sm font-semibold">30 Juz</button>
        </div>
    @endif

    <ul x-ref="surat" x-show="tab === 'surat'" @class(['min-h-0 flex-1 overflow-y-auto overscroll-contain' => $laci, 'grid gap-2.5 sm:grid-cols-2 laptop:grid-cols-3 laptop:gap-4' => ! $laci])>
        @foreach ($daftar as $item)
            <li data-n="{{ $item['n'] }}" data-kunci="{{ $item['kunci'] }}" x-show="cocok($el.dataset)">
                <a href="{{ $item['url'] }}" x-on:click="pilih($event, {{ $item['n'] }})" @class(['flex items-center gap-3.5 hover:bg-mint/60', 'rounded-xl px-2 py-2' => $laci, 'rounded-2xl border border-garis bg-white px-3.5 py-3 hover:border-hijau' => ! $laci])>
                    <span class="nomor-bintang">{{ $item['n'] }}</span>
                    <span class="flex min-w-0 flex-1 flex-col">
                        <span class="truncate font-semibold">{{ $item['latin'] }}</span>
                        <span class="truncate text-xs text-abu">{{ $item['arti'] }} · {{ $item['jumlah'] }} ayat</span>
                    </span>
                    <span lang="ar" dir="rtl" class="quran shrink-0 text-xl leading-loose text-hijau">{{ $item['nama'] }}</span>
                </a>
            </li>
        @endforeach
    </ul>
    <p x-show="kosong" x-cloak class="rounded-2xl border border-dashed border-pasir-tua bg-white p-5 text-center text-abu">Surat tidak ditemukan. Coba nama lain, atau nomor suratnya (1–114).</p>

    @if (! $laci)
        <ul x-show="tab === 'juz'" x-cloak class="grid gap-2.5 sm:grid-cols-2 laptop:grid-cols-3 laptop:gap-4">
            @foreach ($juz as $item)
                <li>
                    <a href="{{ $item['url'] }}" x-on:click="pilih($event, {{ $item['surat']['n'] }}, {{ $item['ayat'] }})" class="flex items-center gap-3.5 rounded-2xl border border-garis bg-white px-3.5 py-3 hover:border-hijau hover:bg-mint/60">
                        <span class="nomor-bintang">{{ $item['n'] }}</span>
                        <span class="flex min-w-0 flex-col">
                            <span class="font-semibold">Juz {{ $item['n'] }}</span>
                            <span class="truncate text-xs text-abu">Mulai {{ $item['surat']['latin'] }} ayat {{ $item['ayat'] }}</span>
                        </span>
                    </a>
                </li>
            @endforeach
        </ul>
    @endif
</div>
