@extends('layouts.app')

@section('title', 'Event')
@section('description', 'Kabar event, jadwal, dan galeri kegiatan '.$site['site_name'].'.')

@section('content')
    <section class="batik bg-hijau-tua text-krem">
        <div class="mx-auto flex max-w-6xl flex-col gap-3 px-4 pb-8 pt-8 md:px-8 md:pb-10 md:pt-10">
            <h1 class="font-judul text-4xl leading-none md:text-[52px]">Event majelis</h1>
            <p class="text-base leading-relaxed text-abu-muda md:text-[17px]">Kabar, jadwal, dan galeri kegiatan {{ $site['site_name'] }}.</p>
        </div>
    </section>

    @include('partials.event-tabs')

    <section class="mx-auto max-w-6xl px-4 pt-8 md:px-8 md:pt-10">
        <h2 class="flex items-center gap-2.5 font-judul text-[26px] leading-[1.08] md:text-4xl"><span class="text-emas">@include('ornamen.kawung')</span> Event yang akan datang</h2>

        @if ($mendatang->isEmpty())
            <p class="mt-5 rounded-2xl border border-garis bg-white p-6 leading-relaxed text-abu">
                Belum ada event yang dijadwalkan.
                @if (filled($site['telegram_url']))
                    Kabar terbaru ada di <a href="{{ $site['telegram_url'] }}" target="_blank" rel="noopener" class="font-semibold text-hijau underline underline-offset-4">Telegram majelis</a>.
                @endif
            </p>
        @endif

        {{-- Berita utama: event terdekat --}}
        @foreach ($mendatang->take(1) as $event)
            <div class="relative mt-5 grid overflow-hidden rounded-3xl border border-garis bg-white text-tinta hover:border-hijau lg:grid-cols-[minmax(0,3fr)_minmax(0,2fr)]">
                <span class="block lg:*:h-full">@include('partials.event-banner')</span>
                <div class="flex flex-col justify-center gap-3 p-5 md:p-7">
                    @include('partials.event-status')
                    <h3 class="font-judul text-2xl leading-[1.1] text-balance md:text-[32px]"><a href="{{ $event->url() }}" class="after:absolute after:inset-0">{{ $event->title }}</a></h3>
                    @if ($event->description)
                        <span class="leading-relaxed text-[#3B4A43]">{{ $event->cuplikan(110) }}</span>
                    @endif
                    @include('partials.event-jadwal')
                    <span class="pt-1 text-[15px] font-semibold text-hijau">Baca selengkapnya →</span>
                    @include('partials.event-ingat')
                </div>
            </div>
        @endforeach

        @if ($mendatang->count() > 1)
            <div class="mt-4 grid gap-4 sm:grid-cols-2 md:mt-5 md:gap-5 lg:grid-cols-3">
                @foreach ($mendatang->skip(1) as $event)
                    <div class="relative flex min-w-0 flex-col overflow-hidden rounded-3xl border border-garis bg-white text-tinta hover:border-hijau">
                        @include('partials.event-banner')
                        <div class="flex flex-1 flex-col gap-2.5 p-5">
                            @include('partials.event-status')
                            <h3 class="font-judul text-xl leading-[1.1] text-balance"><a href="{{ $event->url() }}" class="after:absolute after:inset-0">{{ $event->title }}</a></h3>
                            @include('partials.event-jadwal')
                            <div class="mt-auto pt-1.5">@include('partials.event-ingat')</div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </section>

    <section id="galeri" class="mx-auto max-w-6xl scroll-mt-24 px-4 pb-16 pt-12 md:px-8 md:pt-16">
        <h2 class="flex items-center gap-2.5 font-judul text-[26px] leading-[1.08] md:text-4xl"><span class="text-emas">@include('ornamen.kawung')</span> Galeri event</h2>

        @if ($galeri->isEmpty())
            <p class="mt-5 rounded-2xl border border-garis bg-white p-6 leading-relaxed text-abu">Setiap event yang sudah terlaksana akan tersimpan di sini.</p>
        @else
            <div class="mt-5 grid grid-cols-2 gap-x-3 gap-y-6 md:gap-x-5 md:gap-y-8 lg:grid-cols-3">
                @foreach ($galeri as $event)
                    <a href="{{ $event->url() }}" class="group flex min-w-0 flex-col gap-2.5 text-tinta">
                        <span class="block overflow-hidden rounded-2xl">
                            @if ($event->photos)
                                <img src="{{ $event->foto()[0] }}" alt="" loading="lazy" class="aspect-video w-full bg-pasir object-cover">
                            @else
                                @include('partials.event-banner')
                            @endif
                        </span>
                        <span class="flex flex-col gap-0.5">
                            <h3 class="font-semibold leading-snug group-hover:text-hijau md:text-lg">{{ $event->title }}</h3>
                            <span class="text-[13px] text-abu">{{ $event->starts_at->translatedFormat('j F Y') }}{{ $event->photos ? ' · '.count($event->photos).' foto' : '' }}</span>
                        </span>
                    </a>
                @endforeach
            </div>

            @if ($galeri->hasPages())
                <div class="mt-8 flex justify-between gap-3 text-[15px] font-semibold text-hijau">
                    <span>@if ($galeri->previousPageUrl())<a href="{{ $galeri->previousPageUrl() }}" class="flex h-11 items-center rounded-full border border-hijau px-5 hover:bg-mint">← Lebih baru</a>@endif</span>
                    <span>@if ($galeri->nextPageUrl())<a href="{{ $galeri->nextPageUrl() }}" class="flex h-11 items-center rounded-full border border-hijau px-5 hover:bg-mint">Lebih lama →</a>@endif</span>
                </div>
            @endif
        @endif
    </section>
@endsection
