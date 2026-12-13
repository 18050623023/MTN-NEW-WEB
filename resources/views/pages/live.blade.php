@extends('layouts.app')

@section('title', 'Live Event')
@section('description', 'Siaran langsung kegiatan '.$site['site_name'].' lewat YouTube.')

@section('content')
    <section class="batik bg-hijau-tua text-krem">
        <div class="mx-auto flex max-w-6xl flex-col gap-3 px-4 pb-8 pt-8 md:px-8 md:pb-10 md:pt-10">
            <h1 class="font-judul text-4xl leading-none md:text-[52px]">Live Event</h1>
            <p class="text-base leading-relaxed text-abu-muda md:text-[17px]">Ikuti kegiatan {{ $site['site_name'] }} secara langsung dari mana saja.</p>
        </div>
    </section>

    @include('partials.event-tabs')

    <section class="mx-auto max-w-6xl px-4 pb-12 pt-8 md:px-8">
        @if ($utama)
            <div class="flex flex-col gap-5 lg:grid lg:grid-cols-[minmax(0,1fr)_300px] lg:gap-10">
                <div class="flex flex-col gap-2.5 lg:order-last lg:pt-2">
                    @if ($sedangLive)
                        <span class="inline-flex items-center gap-1.5 self-start rounded-full bg-[#B3261E] px-3 py-1 text-[13px] font-bold text-white">
                            <span class="size-2 animate-pulse rounded-full bg-white motion-reduce:animate-none"></span> Sedang live
                        </span>
                    @endif
                    <h2 class="font-judul text-[26px] leading-[1.08] text-balance lg:text-3xl">{{ $utama->title }}</h2>
                    <span class="text-[15px] text-abu">{{ $utama->created_at->translatedFormat('j F Y') }}</span>
                </div>
                @include('partials.youtube', ['id' => $utama->youtubeId(), 'judul' => $utama->title, 'otomatis' => true])
            </div>
        @else
            <div class="flex flex-col items-center gap-4 rounded-3xl border border-garis bg-white px-6 py-12 text-center">
                <span class="flex size-16 items-center justify-center rounded-full bg-mint text-hijau">@include('partials.icon', ['name' => 'live', 'class' => 'size-8'])</span>
                <h2 class="font-judul text-2xl md:text-3xl">Belum ada siaran langsung</h2>
                <p class="max-w-md leading-relaxed text-abu">
                    Saat majelis siaran, videonya tampil di sini.
                    @if ($berikutnya)
                        Event terdekat: <a href="{{ $berikutnya->url() }}" class="font-semibold text-hijau underline underline-offset-4">{{ $berikutnya->title }}</a>, {{ $berikutnya->tanggal() }}.
                    @endif
                </p>
            </div>
        @endif
    </section>

    @if ($lainnya->isNotEmpty())
        <section class="mx-auto max-w-6xl px-4 pb-16 md:px-8">
            <h2 class="flex items-center gap-2.5 font-judul text-[26px] leading-[1.08] md:text-4xl"><span class="text-emas">@include('ornamen.kawung')</span> Siaran sebelumnya</h2>
            <div class="mt-5 grid grid-cols-2 gap-x-3 gap-y-6 md:gap-x-5 lg:grid-cols-3">
                @foreach ($lainnya as $siaran)
                    <a href="{{ route('live', $siaran) }}" class="group flex min-w-0 flex-col gap-2.5 text-tinta">
                        <span class="relative block aspect-video overflow-hidden rounded-2xl bg-hijau-tua">
                            <img src="https://i.ytimg.com/vi/{{ $siaran->youtubeId() }}/hqdefault.jpg" alt="" loading="lazy" class="size-full object-cover">
                            <span class="absolute inset-0 m-auto flex size-12 items-center justify-center rounded-full bg-black/65 text-white group-hover:bg-hijau">@include('partials.icon', ['name' => 'play', 'class' => 'size-6'])</span>
                        </span>
                        <span class="flex flex-col gap-0.5">
                            <h3 class="line-clamp-2 font-semibold leading-snug group-hover:text-hijau md:text-lg">{{ $siaran->title }}</h3>
                            <span class="text-[13px] text-abu">{{ $siaran->created_at->translatedFormat('j F Y') }}</span>
                        </span>
                    </a>
                @endforeach
            </div>
        </section>
    @endif
@endsection
