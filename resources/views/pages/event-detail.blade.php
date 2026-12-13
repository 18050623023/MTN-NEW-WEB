@extends('layouts.app')

@section('title', $event->title)
@section('description', $event->tanggal().', '.$event->jam().($event->place ? ', '.$event->place : ''))

@section('content')
    <section class="batik bg-hijau-tua text-krem">
        <div class="mx-auto flex max-w-6xl flex-col gap-3.5 px-4 pb-8 pt-8 md:px-8 md:pb-10 md:pt-10">
            <nav aria-label="Breadcrumb" class="flex min-w-0 gap-2 text-sm text-abu-muda">
                <a href="{{ route('event') }}" class="hover:text-krem">Event</a><span aria-hidden="true">/</span><span class="truncate text-krem">{{ $event->title }}</span>
            </nav>
            <h1 class="font-judul text-3xl leading-[1.08] text-balance md:text-[46px]">{{ $event->title }}</h1>
            @include('partials.event-status')
        </div>
    </section>

    <div class="mx-auto flex max-w-6xl flex-col gap-7 px-4 pb-16 pt-6 md:px-8 md:pt-10 lg:grid lg:grid-cols-[minmax(0,1fr)_340px] lg:grid-rows-[auto_1fr] lg:items-start lg:gap-x-10 lg:gap-y-8">
        <div class="lg:col-start-1">
            @if ($event->youtubeId())
                @include('partials.youtube', ['id' => $event->youtubeId(), 'judul' => $event->title])
            @else
                <div class="overflow-hidden rounded-2xl">@include('partials.event-banner', ['utuh' => true])</div>
            @endif
        </div>

        {{-- Jadwal --}}
        <aside class="flex flex-col gap-4 rounded-3xl border border-garis bg-white p-5 md:p-6 lg:sticky lg:top-24 lg:col-start-2 lg:row-span-2 lg:row-start-1">
            <h2 class="font-judul text-2xl">Jadwal</h2>
            <div class="flex gap-3.5">
                <span class="mt-0.5 text-hijau">@include('partials.icon', ['name' => 'calendar', 'class' => 'size-5', 'stroke' => 2])</span>
                <span class="flex flex-col gap-0.5"><span class="font-semibold leading-snug">{{ $event->tanggal() }}</span><span class="text-sm text-abu">{{ $event->hijriah() }}</span></span>
            </div>
            <div class="flex gap-3.5">
                <span class="mt-0.5 text-hijau">@include('partials.icon', ['name' => 'clock', 'class' => 'size-5', 'stroke' => 2])</span>
                <span class="font-semibold leading-snug">{{ $event->jam() }}</span>
            </div>
            @if ($event->mapsLink())
                <div class="flex gap-3.5">
                    <span class="mt-0.5 text-hijau">@include('partials.icon', ['name' => 'pin', 'class' => 'size-5', 'stroke' => 2])</span>
                    <span class="flex flex-col gap-0.5">
                        @if ($event->place)
                            <span class="font-semibold leading-snug">{{ $event->place }}</span>
                        @endif
                        <a href="{{ $event->mapsLink() }}" target="_blank" rel="noopener" class="text-sm font-semibold text-hijau hover:underline">Buka di peta →</a>
                    </span>
                </div>
            @endif
            @include('partials.event-ingat')
            @if ($event->rundown)
                <div class="border-t border-garis pt-4">
                    <h3 class="pb-1 text-sm font-bold text-emas-tua">Susunan acara</h3>
                    <ol class="divide-y divide-garis">
                        @foreach ($event->rundown as $acara)
                            <li class="flex gap-3.5 py-2.5 leading-snug">
                                @if (filled($acara['jam'] ?? null))
                                    <span class="w-12 shrink-0 font-bold tabular-nums text-hijau">{{ $acara['jam'] }}</span>
                                @endif
                                <span>{{ $acara['acara'] ?? '' }}</span>
                            </li>
                        @endforeach
                    </ol>
                </div>
            @endif
            <button type="button" x-data="share(@js($event->title), @js($event->url()))" x-on:click="run()" class="flex h-12 items-center justify-center gap-2 rounded-full border border-hijau px-5 text-[15px] font-semibold text-hijau hover:bg-mint">
                @include('partials.icon', ['name' => 'share', 'class' => 'size-[18px]', 'stroke' => 2])
                <span x-text="copied ? 'Link disalin' : 'Bagikan'">Bagikan</span>
            </button>
        </aside>

        <article class="flex min-w-0 flex-col gap-7 lg:col-start-1">
            @if (filled($event->description))
                <div class="flex flex-col gap-6 text-base leading-[1.45] text-[#3B4A43]">
                    @foreach (preg_split("/\R\s*\R/", trim($event->description)) as $paragraf)
                        <p>{!! nl2br(e($paragraf)) !!}</p>
                    @endforeach
                </div>
            @endif

            @if ($event->youtubeId() && $event->poster)
                <div class="overflow-hidden rounded-2xl">@include('partials.event-banner', ['utuh' => true])</div>
            @endif

            @if ($event->photos)
                <section id="foto" class="flex scroll-mt-24 flex-col gap-4">
                    <h2 class="font-judul text-2xl md:text-3xl">Foto kegiatan</h2>
                    @include('partials.galeri', ['foto' => $event->foto(), 'judul' => $event->title])
                </section>
            @endif
        </article>
    </div>
@endsection
