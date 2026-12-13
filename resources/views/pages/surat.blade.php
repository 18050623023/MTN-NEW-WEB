@extends('layouts.app')

@section('title', 'Surat '.$surat['latin'])
@section('description', 'Surat '.$surat['latin'].' ('.$surat['arti'].'), '.$surat['jumlah'].' ayat, lengkap dengan latin dan terjemah — '.$site['site_name'])
@section('header_class', 'hp:hidden')

@php
    $payload = ['slug' => 'quran-'.$surat['n'], 'title' => 'Surat '.$surat['latin'], 'category' => "Al-Qur'an", 'url' => $surat['url']];
@endphp

@section('content')
    <div x-data x-init="$store.saved.visit(@js($payload))"></div>

    @include('quran.kitab', ['awal' => $surat['n']])
    <div class="hp:hidden">@include('quran.daftar')</div>

    {{-- ==================== HP & tablet: bacaan per ayat ==================== --}}
    <div
        x-data="quranBaca({{ $surat['n'] }}, @js($surat['latin']))"
        x-on:click="aksi($event)"
        :class="{ 'tanpa-latin': !latin, 'tanpa-arti': !arti }"
        :style="{ '--ukuran': `${ukuran}px` }"
        class="laptop:hidden"
    >
        {{-- Bilah atas seperti aplikasi --}}
        <div class="sticky top-0 z-40 bg-hijau-tua pt-[env(safe-area-inset-top)] text-krem">
            <div class="mx-auto flex h-14 max-w-3xl items-center gap-1 px-1">
                <a href="{{ route('quran') }}" aria-label="Kembali ke daftar surat" class="flex size-12 shrink-0 items-center justify-center rounded-full">
                    @include('partials.icon', ['name' => 'chevron-left', 'class' => 'size-6', 'stroke' => 2])
                </a>
                <div class="flex min-w-0 flex-1 flex-col">
                    <span class="truncate font-semibold leading-tight">{{ $surat['n'] }}. {{ $surat['latin'] }}</span>
                    <span class="text-xs text-abu-muda">Ayat <span x-text="kini">1</span> dari {{ $surat['jumlah'] }}</span>
                </div>
                <button type="button" x-on:click="atur = true" aria-label="Atur tampilan" class="flex h-11 items-center gap-1 rounded-full px-4 font-judul hover:bg-krem/10">
                    <span class="text-sm">A</span><span class="text-xl">A</span>
                </button>
            </div>
            <div class="h-[3px] bg-hijau-muda"><div class="h-full bg-emas" :style="{ width: `${kini / {{ $surat['jumlah'] }} * 100}%` }"></div></div>
        </div>

        {{-- Kepala surat --}}
        <section class="relative overflow-hidden bg-hijau-tua text-center text-krem">
            <div aria-hidden="true" class="pola-bintang pointer-events-none absolute left-1/2 top-1/2 size-96 -translate-x-1/2 -translate-y-1/2 bg-contain opacity-25"></div>
            <div class="relative flex flex-col items-center gap-1 px-4 pb-9 pt-5">
                <p lang="ar" dir="rtl" class="quran text-[44px] leading-[1.9] text-emas-muda">{{ $surat['nama'] }}</p>
                <h1 class="font-judul text-2xl">{{ $surat['latin'] }}</h1>
                <p class="text-sm text-abu-muda">{{ $surat['arti'] }} · {{ $surat['jumlah'] }} ayat · {{ $surat['tempat'] }}</p>
            </div>
        </section>

        <div class="mx-auto max-w-3xl">
            @if ($basmalah)
                <p lang="ar" dir="rtl" class="quran px-4 pb-1 pt-6 text-center text-3xl leading-[2] text-hijau-tua">{{ $basmalah }}</p>
            @endif

            @foreach ($ayat as [$arab, $latin, $arti])
                <article id="ayat-{{ $loop->iteration }}" data-ayat="{{ $loop->iteration }}" class="ayat-hp">
                    <div class="flex items-center justify-between">
                        <span class="nomor-bintang">{{ $loop->iteration }}</span>
                        <span class="-mr-2 flex text-abu">
                            <button type="button" data-aksi="simpan" aria-label="Simpan ayat {{ $loop->iteration }}" class="flex size-11 items-center justify-center rounded-full active:bg-mint">@include('partials.icon', ['name' => 'bookmark', 'class' => 'size-5', 'stroke' => 2])</button>
                            <button type="button" data-aksi="bagikan" aria-label="Bagikan ayat {{ $loop->iteration }}" class="flex size-11 items-center justify-center rounded-full active:bg-mint">@include('partials.icon', ['name' => 'share', 'class' => 'size-5', 'stroke' => 2])</button>
                        </span>
                    </div>
                    <p lang="ar" dir="rtl" class="quran ayat-arab">{{ $arab }}</p>
                    <p class="ayat-latin">{{ $latin }}</p>
                    <p class="ayat-arti">{{ $arti }}</p>
                </article>
            @endforeach

            <nav aria-label="Surat lain" class="grid grid-cols-2 gap-3 px-4 pb-10 pt-6">
                @if ($previous)
                    <a href="{{ $previous['url'] }}" class="flex min-w-0 flex-col gap-0.5 rounded-2xl border border-garis bg-white px-4 py-3.5">
                        <span class="text-[13px] text-abu">← Sebelumnya</span>
                        <span class="truncate font-semibold">{{ $previous['latin'] }}</span>
                    </a>
                @else
                    <span></span>
                @endif
                @if ($next)
                    <a href="{{ $next['url'] }}" class="flex min-w-0 flex-col items-end gap-0.5 rounded-2xl border border-garis bg-white px-4 py-3.5">
                        <span class="text-[13px] text-abu">Berikutnya →</span>
                        <span class="max-w-full truncate font-semibold">{{ $next['latin'] }}</span>
                    </a>
                @endif
            </nav>
        </div>

        {{-- Lembar pengaturan --}}
        <div x-show="atur" x-cloak x-transition.opacity class="fixed inset-0 z-50 flex items-end bg-black/40" x-on:click.self="atur = false" x-on:keydown.escape.window="atur = false">
            <div role="dialog" aria-label="Atur tampilan" class="flex w-full flex-col gap-5 rounded-t-3xl bg-krem px-5 pb-[calc(1.5rem+env(safe-area-inset-bottom))] pt-3">
                <span aria-hidden="true" class="mx-auto h-1.5 w-11 rounded-full bg-pasir-tua"></span>
                <p lang="ar" dir="rtl" class="quran truncate text-center leading-[2]" :style="{ fontSize: `${ukuran}px` }">بِسْمِ اللّٰهِ</p>
                <div class="flex items-center gap-3">
                    <span class="flex-1 font-semibold">Besar huruf Arab</span>
                    <button type="button" x-on:click="ubahUkuran(-2)" aria-label="Perkecil huruf" class="h-12 w-14 rounded-xl border border-garis bg-white text-sm font-bold">A−</button>
                    <button type="button" x-on:click="ubahUkuran(2)" aria-label="Perbesar huruf" class="h-12 w-14 rounded-xl border border-garis bg-white text-lg font-bold">A+</button>
                </div>
                <div class="flex items-center gap-3">
                    <span class="flex-1 font-semibold">Tampilkan</span>
                    <button type="button" x-on:click="latin = !latin" :aria-pressed="latin" :class="latin ? 'bg-hijau text-white' : 'bg-white text-hijau'" class="h-11 rounded-full border border-hijau px-5 text-sm font-semibold">Latin</button>
                    <button type="button" x-on:click="arti = !arti" :aria-pressed="arti" :class="arti ? 'bg-hijau text-white' : 'bg-white text-hijau'" class="h-11 rounded-full border border-hijau px-5 text-sm font-semibold">Arti</button>
                </div>
                <form class="flex items-center gap-3" x-on:submit.prevent="keAyat($refs.ayat.value)">
                    <label for="ke-ayat" class="flex-1 font-semibold">Langsung ke ayat</label>
                    <input id="ke-ayat" x-ref="ayat" type="number" inputmode="numeric" min="1" max="{{ $surat['jumlah'] }}" required placeholder="1–{{ $surat['jumlah'] }}" class="h-12 w-24 rounded-xl border border-garis bg-white px-3 text-center text-base">
                    <button type="submit" class="h-12 rounded-xl bg-hijau px-5 font-semibold text-white">Buka</button>
                </form>
            </div>
        </div>

        <p x-show="pesan" x-cloak x-transition.opacity x-text="pesan" role="status" class="fixed inset-x-0 bottom-24 z-50 mx-auto w-fit rounded-full bg-tinta px-5 py-2.5 text-sm font-semibold text-white"></p>
    </div>
@endsection
