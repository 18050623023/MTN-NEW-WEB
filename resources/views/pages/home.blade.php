@extends('layouts.app')

@section('content')
    {{-- Tampilan awal HP: Sang Sakaguru --}}
    <section class="bg-hijau-tua text-krem laptop:hidden">
        <a href="{{ route('about') }}" class="sakaguru-hp">
            <img src="{{ $photo }}" alt="{{ $site['sakaguru_name'] }}" fetchpriority="high" class="sakaguru-foto">
            <span class="sakaguru-nama">
                @if (\App\Support\Huruf::pakaiAsli(\App\Support\Huruf::atur($site), $site['hero_eyebrow']))
                    <img src="{{ \App\Models\Setting::gambar('images/himpunan.svg') }}" alt="{{ $site['hero_eyebrow'] }}" width="971" height="134" class="sakaguru-hias">
                @elseif (filled($site['hero_eyebrow']))
                    <span class="sakaguru-hias">{{ $site['hero_eyebrow'] }}</span>
                @endif
                <span class="sakaguru-label">{{ $site['sakaguru_label'] }}</span>
                <h1 class="font-judul text-[clamp(1.375rem,7.1vw,2.75rem)] leading-[1.12] text-balance">{{ $site['sakaguru_name'] }}</h1>
            </span>
        </a>
    </section>

    {{-- Hero laptop --}}
    <section class="potret-latar batik overflow-hidden bg-hijau-tua text-krem hp:hidden">
        <figure class="potret">
            <img src="{{ $photo }}" alt="{{ $site['sakaguru_name'] }}" class="potret-foto">
        </figure>

        <div class="potret-tinggi relative mx-auto flex max-w-6xl items-center px-8 pb-10 pt-14">
            <div class="potret-teks flex flex-col">
                @if (filled($site['hero_eyebrow']))
                    <span class="self-start rounded-full border border-emas px-3.5 py-1.5 text-xs font-semibold uppercase tracking-[0.08em] text-emas-muda md:text-[13px]">{{ $site['hero_eyebrow'] }}</span>
                @endif
                <p class="potret-kalimat mb-8 mt-6 leading-normal text-abu-muda text-balance">{{ $site['hero_title'] }}</p>
                <span aria-hidden="true" class="border-t border-white/50"></span>
                <h1 class="potret-nama mb-8 mt-7 font-judul leading-[1.12] tracking-tight text-balance">{{ $site['sakaguru_name'] }}</h1>
                <span aria-hidden="true" class="border-t border-white/50"></span>
            </div>
        </div>
    </section>

    <div aria-hidden="true" class="-mt-[26px] lis-tumpal relative text-emas hp:hidden"></div>

    {{-- Ikatan Ruhani (ringkas) --}}
    <section class="border-b border-garis bg-white">
        <div class="mx-auto flex max-w-6xl flex-wrap items-start gap-x-14 gap-y-7 px-4 py-10 md:px-8 md:py-16">
            <div class="flex min-w-0 flex-[1_1_360px] flex-col gap-2">
                <span class="flex items-center gap-2 text-[13px] font-bold uppercase tracking-[0.08em] text-emas-tua">@include('ornamen.kawung') Sekapur Sirih</span>
                <h2 class="font-judul text-[26px] leading-[1.08] md:text-4xl">{{ $site['about_title'] }}</h2>
            </div>
            <div x-data="{ buka: false }" class="flex min-w-0 flex-[1_1_520px] flex-col gap-6 text-base leading-[1.45] text-[#3B4A43]">
                @foreach (preg_split("/\n\s*\n/", trim((string) $site['about_body'])) as $paragraph)
                    @if ($loop->first)
                        <p x-show="! buka">{{ rtrim(Str::words($paragraph, 12, ''), ' ,.;:') }}…</p>
                    @endif
                    <p x-show="buka" x-cloak>{{ $paragraph }}</p>
                @endforeach
                @if (filled($site['about_closing']))
                    <p x-show="buka" x-cloak class="font-serif text-[19px] italic leading-[1.3] text-hijau">{{ $site['about_closing'] }}</p>
                @endif
                <button type="button" x-on:click="buka = ! buka" :aria-expanded="buka" x-text="buka ? 'Tutup' : 'Baca selengkapnya'" class="flex h-11 items-center self-start rounded-full border border-hijau px-5 text-[15px] font-semibold text-hijau hover:bg-mint">Baca selengkapnya</button>
            </div>
        </div>
    </section>

    {{-- Kategori --}}
    <section class="mx-auto w-full max-w-6xl px-4 pb-10 pt-14 md:px-8 md:pt-20 hp:pb-6">
        <div class="mb-8 flex flex-wrap items-end justify-between gap-4">
            <div class="flex flex-col gap-2">
                <span class="flex items-center gap-2 text-[13px] font-bold uppercase tracking-[0.08em] text-emas-tua">@include('ornamen.kawung') Senarai Amalan</span>
                <h2 class="font-judul text-3xl md:text-4xl">Himpunan amalan</h2>
            </div>
            <p class="max-w-md text-base leading-relaxed text-abu">Setiap amalan bisa dibaca langsung, lengkap dengan teks Arab, latin, dan arti.</p>
        </div>

        <div class="grid grid-cols-2 gap-3 md:gap-5 lg:grid-cols-4">
            @foreach ($categories as $category)
                <a href="{{ $category->url() }}" class="batik-pojok group flex min-w-0 flex-col gap-3 rounded-2xl border border-emas/40 bg-white p-4 text-tinta hover:border-emas md:gap-4 md:rounded-[20px] md:p-7">
                    <div class="flex items-center justify-between">
                        <span class="flex size-11 items-center justify-center rounded-xl bg-mint text-hijau md:size-13">
                            @include('partials.icon', ['name' => $category->icon, 'class' => 'size-6'])
                        </span>
                        <span class="hidden text-[13px] font-semibold text-abu md:inline">
                            {{ $category->amalans_count }} {{ $category->isAudio() ? 'audio' : 'amalan' }}
                        </span>
                    </div>
                    <div class="flex flex-col gap-0.5">
                        <h3 class="font-judul text-lg md:text-[26px]">{{ $category->name }}</h3>
                        <span class="text-[13px] text-abu md:hidden">{{ $category->amalans_count }} {{ $category->isAudio() ? 'audio' : 'amalan' }}</span>
                    </div>
                    <ul class="hidden flex-col gap-2 text-[15px] text-[#3B4A43] md:flex">
                        @foreach ($category->amalans->take(3) as $item)
                            <li class="truncate">{{ $item->title }}</li>
                        @endforeach
                    </ul>
                    <span class="mt-auto hidden text-[15px] font-semibold text-hijau md:inline">
                        {{ $category->isAudio() ? 'Dengarkan' : 'Lihat semua' }} →
                    </span>
                </a>
            @endforeach
        </div>
    </section>

    {{-- Piwulang Guru --}}
    <section class="mx-auto max-w-6xl px-4 pb-12 pt-6 md:px-8 md:pb-20">
        <div class="mb-8 flex flex-wrap items-end justify-between gap-4">
            <div class="flex flex-col gap-2">
                <span class="flex items-center gap-2 text-[13px] font-bold uppercase tracking-[0.08em] text-emas-tua">@include('ornamen.kawung') Piwulang Guru</span>
                <h2 class="font-judul text-3xl md:text-4xl">Kumpulan piwulang dari Sang Sakaguru</h2>
            </div>
            <p class="max-w-md text-base leading-relaxed text-abu">Materi pengajaran dan nasihat spiritual dari Sang Sakaguru.</p>
        </div>
        <div class="grid grid-cols-2 gap-3 md:gap-5 lg:grid-cols-4">
            @php
                $piwulangGuru = [
                    ['title' => 'Piwulang 1: Keutamaan Ilmu', 'category' => 'Piwulang', 'type' => 'Teks Arab · latin · arti', 'url' => '#', 'icon' => 'book-open'],
                    ['title' => 'Piwulang 2: Adab Belajar', 'category' => 'Piwulang', 'type' => 'Teks Arab · latin · arti', 'url' => '#', 'icon' => 'book-open'],
                    ['title' => 'Piwulang 3: Adab Mengajar', 'category' => 'Piwulang', 'type' => 'Teks Arab · latin · arti', 'url' => '#', 'icon' => 'book-open'],
                    ['title' => 'Piwulang 4: Tazkiyatun Nafs', 'category' => 'Piwulang', 'type' => 'Teks Arab · latin · arti', 'url' => '#', 'icon' => 'book-open'],
                ];
            @endphp
            @foreach ($piwulangGuru as $item)
                <a href="{{ $item['url'] }}" class="batik-pojok group flex min-w-0 flex-col gap-3 rounded-2xl border border-emas/40 bg-white p-4 text-tinta hover:border-emas md:gap-4 md:rounded-[20px] md:p-7">
                    <div class="flex items-center justify-between">
                        <span class="flex size-11 items-center justify-center rounded-xl bg-mint text-hijau md:size-13">
                            @include('partials.icon', ['name' => $item['icon'], 'class' => 'size-6'])
                        </span>
                        <span class="hidden text-[13px] font-semibold text-abu md:inline">
                            {{ $item['category'] }}
                        </span>
                    </div>
                    <div class="flex flex-col gap-0.5">
                        <h3 class="font-judul text-lg md:text-[26px]">{{ $item['title'] }}</h3>
                        <span class="text-[13px] text-abu md:hidden">{{ $item['category'] }}</span>
                    </div>
                    <ul class="hidden flex-col gap-2 text-[15px] text-[#3B4A43] md:flex">
                        <li class="truncate">{{ $item['type'] }}</li>
                    </ul>
                    <span class="mt-auto hidden text-[15px] font-semibold text-hijau md:inline">
                        Baca piwulang →
                    </span>
                </a>
            @endforeach
        </div>
    </section>

    {{-- Amalan bulan ini --}}
    <section class="mx-auto max-w-6xl px-4 pb-4 pt-6 md:px-8 md:pb-10">
        <div @class(['batik flex flex-col gap-5 rounded-3xl bg-pasir p-6 md:p-10', 'laptop:grid laptop:grid-cols-2 laptop:items-start laptop:gap-12' => $hariBesar->isNotEmpty()]) style="--batik: #7A4A25; --batik-kuat: .1">
            <div class="flex min-w-0 flex-col gap-5">
                <div class="flex flex-wrap items-start gap-x-8 gap-y-4">
                    <div class="flex min-w-0 flex-1 basis-56 flex-col gap-2">
                        <span class="flex items-center gap-2 text-[13px] font-bold uppercase tracking-[0.08em] text-emas-tua">@include('ornamen.kawung') Amalan bulan ini · {{ $hijriMonthName }}</span>
                        <h2 class="font-judul text-3xl leading-[1.08] md:text-4xl">{{ $hijri['day'] }} {{ $hijriMonthName }} {{ $hijri['year'] }} H</h2>
                        <p class="text-[17px] font-semibold text-emas-tua">{{ $jawa }}</p>
                    </div>
                    @if ($site['show_prayer_schedule'] ?? true)
                        <x-prayer-schedule class="w-full shrink-0 sm:w-[330px]" />
                    @endif
                </div>
                @foreach ($hariBesarIni as $peristiwa)
                    <a href="{{ $peristiwa['amalan']?->url() ?? route('kalender') }}" class="flex flex-col gap-0.5 rounded-2xl border-2 border-emas bg-white px-4 py-3.5 hover:ring-2 hover:ring-emas/30">
                        <span class="text-[13px] font-bold text-emas-tua">{{ $peristiwa['status'] }}</span>
                        <span class="font-judul text-xl leading-[1.1]">{{ $peristiwa['nama'] }}</span>
                        @if ($peristiwa['keterangan'])
                            <span class="text-sm leading-relaxed text-abu">{{ $peristiwa['keterangan'] }}</span>
                        @endif
                        @if ($peristiwa['amalan'])
                            <span class="mt-1 text-sm font-semibold text-hijau">Baca {{ $peristiwa['amalan']->title }} →</span>
                        @endif
                    </a>
                @endforeach
                <div class="flex flex-col gap-2.5">
                    @forelse ($monthly as $item)
                        <a href="{{ $item->url() }}" class="flex items-center gap-3.5 rounded-2xl bg-white px-4 py-3.5 text-tinta hover:ring-2 hover:ring-hijau/30">
                            <span @class(['flex size-11 shrink-0 items-center justify-center rounded-xl', 'bg-hijau text-white' => $item->hasAudio(), 'bg-mint text-hijau' => ! $item->hasAudio()])>
                                @include('partials.icon', ['name' => $item->hasAudio() ? 'play' : ($item->category->icon ?? 'book'), 'class' => 'size-5'])
                            </span>
                            <span class="flex min-w-0 flex-col gap-0.5">
                                <span class="font-semibold">{{ $item->title }}</span>
                                <span class="text-[13px] text-abu">{{ $item->category->name ?? '' }}{{ $item->subtitle ? ' · '.$item->subtitle : '' }}</span>
                            </span>
                        </a>
                    @empty
                        <p class="rounded-2xl bg-white/70 px-4 py-3.5 text-[15px] text-[#4A4636]">Belum ada amalan khusus untuk bulan {{ $hijriMonthName }}. Silakan pilih dari himpunan amalan di atas.</p>
                    @endforelse
                </div>
            </div>
            @if ($hariBesar->isNotEmpty())
                <div class="rounded-2xl bg-white px-4 pt-3.5">
                    <h3 class="text-sm text-abu">Hari besar Islam terdekat</h3>
                    <ul class="divide-y divide-garis">
                        @foreach ($hariBesar as $peristiwa)
                            @include('partials.hari-besar')
                        @endforeach
                    </ul>
                    <a href="{{ route('kalender') }}" class="flex min-h-12 items-center justify-between gap-3 border-t border-garis text-[15px] font-semibold text-hijau">
                        Lihat kalender lengkap
                        @include('partials.icon', ['name' => 'chevron-right', 'class' => 'size-4 shrink-0'])
                    </a>
                </div>
            @endif
        </div>
    </section>

    {{-- Fitur --}}
    @php
        $features = [
            ['search', 'Bisa dicari', 'Ketik sepotong lafaz atau judul, amalan langsung ketemu.'],
            ['phone', 'Nyaman di HP', 'Huruf Arab besar dan ukurannya bisa diatur sendiri.'],
            ['tasbih', 'Penghitung dzikir', 'Tasbih digital di setiap amalan, cukup ketuk layar.'],
            ['download', 'Bisa dibuka offline', 'Amalan yang pernah dibuka tetap tampil tanpa sinyal.'],
        ];
    @endphp
    <section class="mx-auto grid max-w-6xl gap-6 px-4 py-14 sm:grid-cols-2 md:px-8 lg:grid-cols-4">
        @foreach ($features as [$featureIcon, $featureTitle, $featureText])
            <div class="flex items-start gap-3.5">
                <span class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-mint text-hijau">
                    @include('partials.icon', ['name' => $featureIcon, 'class' => 'size-5', 'stroke' => 2])
                </span>
                <div class="flex flex-col gap-1">
                    <span class="font-bold">{{ $featureTitle }}</span>
                    <span class="text-sm leading-relaxed text-abu">{{ $featureText }}</span>
                </div>
            </div>
        @endforeach
    </section>
@endsection
