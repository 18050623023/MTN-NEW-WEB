@extends('layouts.app')

@section('title', $category->name)
@section('description', $category->description ?: $category->name.' — '.$site['site_name'])

@section('content')
<div x-data="player(@js($tracks), {{ $start }})">
    <audio x-ref="audio" preload="none"></audio>

    <section class="mx-auto flex max-w-6xl flex-wrap items-end justify-between gap-6 px-4 pb-4 pt-6 md:px-8 md:pb-6 md:pt-10">
        <div class="flex min-w-0 flex-[1_1_520px] flex-col gap-3">
            <nav aria-label="Breadcrumb" class="flex gap-2 text-sm text-abu">
                <a href="{{ route('home') }}" class="hover:text-hijau">Beranda</a><span aria-hidden="true">/</span><span class="text-tinta">{{ $category->name }}</span>
            </nav>
            <h1 class="font-judul text-4xl leading-none md:text-[52px]">{{ $category->name }}</h1>
            <p class="max-w-2xl text-base leading-relaxed text-abu md:text-[17px]">{{ $amalans->count() }} tembang. {{ $category->description }}</p>
        </div>
    </section>

    @include('partials.category-tabs', ['current' => $category->slug])

    <section class="mx-auto flex max-w-6xl flex-wrap items-start gap-6 px-4 pb-16 pt-6 md:px-8 md:pb-24">

        {{-- Pemutar --}}
        <div class="flex min-w-[280px] flex-[1_1_340px] flex-col gap-4 lg:sticky lg:top-24 lg:flex-[0_1_380px]">
            <div class="flex flex-col items-center gap-4 rounded-3xl bg-hijau-tua p-6 text-krem md:p-7">
                <div class="flex size-36 items-center justify-center rounded-3xl bg-hijau-muda md:size-44">
                    <div class="pola-bintang size-28 opacity-90 md:size-32" :class="playing && 'animate-[spin_24s_linear_infinite]'"></div>
                </div>
                <div class="flex flex-col items-center gap-1 text-center">
                    <span class="text-xs font-bold uppercase tracking-[0.08em] text-emas-muda" x-text="loading ? 'Memuat…' : (playing ? 'Sedang diputar' : 'Siap diputar')">Siap diputar</span>
                    <span class="font-judul text-2xl leading-[1.1]" x-text="track ? track.title : 'Belum ada audio'"></span>
                </div>
                <div class="flex w-full flex-col gap-1.5">
                    <div class="h-2 w-full cursor-pointer rounded-full bg-[#285E4A]" x-on:click="seek($event)" role="progressbar" aria-label="Posisi audio" :aria-valuenow="Math.round(pct)" aria-valuemin="0" aria-valuemax="100">
                        <div class="h-2 rounded-full bg-emas-muda" :style="`width: ${pct}%`" style="width: 0%"></div>
                    </div>
                    <div class="flex justify-between text-xs text-abu-muda"><span x-text="fmt(current)">0:00</span><span x-text="fmt(duration)">0:00</span></div>
                </div>
                <div class="flex w-full items-center gap-3">
                    <svg class="size-5 text-krem/80" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 5L6 9H2v6h4l5 4V5z"></path></svg>
                    <input type="range" min="0" max="1" step="0.05" x-model.number="volume" x-on:input="setVolume($event.target.value)" class="flex-1 h-1.5 rounded-full appearance-none cursor-pointer bg-[#285E4A] [&::-webkit-slider-thumb]:size-4 [&::-webkit-slider-thumb]:rounded-full [&::-webkit-slider-thumb]:bg-emas" aria-label="Volume">
                    <svg class="size-5 text-krem/80" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"></polygon><path d="M19.07 4.93a10 10 0 0 1 0 14.14M15.54 8.46a5 5 0 0 1 0 7.07"></path></svg>
                </div>
                
                @include('partials.volume-normalizer')
                <div class="flex items-center gap-5">
                    <button type="button" x-on:click="prev()" aria-label="Sebelumnya" class="flex size-11 items-center justify-center rounded-full hover:bg-krem/10">
                        @include('partials.icon', ['name' => 'prev', 'class' => 'size-6'])
                    </button>
                    <button type="button" x-on:click="toggle()" :aria-label="playing ? 'Jeda' : 'Putar'" class="flex size-[68px] items-center justify-center rounded-full bg-krem text-hijau-tua hover:bg-white">
                        <span x-show="!playing">@include('partials.icon', ['name' => 'play', 'class' => 'size-7'])</span>
                        <span x-show="playing" x-cloak>@include('partials.icon', ['name' => 'pause', 'class' => 'size-7'])</span>
                    </button>
                    <button type="button" x-on:click="next()" aria-label="Berikutnya" class="flex size-11 items-center justify-center rounded-full hover:bg-krem/10">
                        @include('partials.icon', ['name' => 'next', 'class' => 'size-6'])
                    </button>
                </div>
                <div class="flex flex-wrap justify-center gap-2" x-show="track">
                    <a :href="track && track.url" class="flex h-10 items-center rounded-full border border-krem/35 px-4 text-[13px] font-semibold hover:bg-krem/10">Lirik & detail</a>
                    <button type="button" x-on:click="showQueueModal" class="flex h-10 items-center rounded-full border border-krem/35 px-4 text-[13px] font-semibold hover:bg-krem/10">Queue <span x-text="queueCount" class="ml-1 rounded-full bg-hijau px-1.5 text-[10px] text-white"></span></button>
                    <button type="button" x-on:click="downloadTrack" class="flex h-10 items-center rounded-full border border-krem/35 px-4 text-[13px] font-semibold hover:bg-krem/10">Unduh MP3</button>
                </div>

                {{-- Mode autoplay selector --}}
                <div class="flex items-center justify-center gap-1.5">
                    <button type="button" x-on:click="setMode('sequential')" :aria-label="autoplayMode === 'sequential' ? 'Urut (aktif)' : 'Urut'" class="flex size-9 items-center justify-center rounded-full text-krem" :class="autoplayMode === 'sequential' ? 'bg-emas' : 'bg-hijau-muda/50 hover:bg-hijau-muda/70'">
                        @include('partials.icon', ['name' => 'sort', 'class' => 'size-5'])
                    </button>
                    <button type="button" x-on:click="setMode('shuffle')" :aria-label="autoplayMode === 'shuffle' ? 'Acak (aktif)' : 'Acak'" class="flex size-9 items-center justify-center rounded-full text-krem" :class="autoplayMode === 'shuffle' ? 'bg-emas' : 'bg-hijau-muda/50 hover:bg-hijau-muda/70'">
                        @include('partials.icon', ['name' => 'shuffle', 'class' => 'size-5'])
                    </button>
                    <button type="button" x-on:click="setMode('repeat-one')" :aria-label="autoplayMode === 'repeat-one' ? 'Ulangi (aktif)' : 'Ulangi'" class="flex size-9 items-center justify-center rounded-full text-krem" :class="autoplayMode === 'repeat-one' ? 'bg-emas' : 'bg-hijau-muda/50 hover:bg-hijau-muda/70'">
                        @include('partials.icon', ['name' => 'repeat-one', 'class' => 'size-5'])
                    </button>
                </div>
            </div>

            @include('partials.queue-modal')
        </div>

        {{-- Daftar putar --}}
        <div class="min-w-0 flex-[1_1_520px] rounded-3xl border border-garis bg-white p-2 md:p-4">
            <ol class="grid gap-x-3 gap-y-1 md:grid-cols-2">
                @php($trackIndex = 0)
                @foreach ($amalans as $item)
                    @if ($item->hasAudio())
                        <li>
                            <button type="button" x-on:click="pick({{ $trackIndex }})" class="flex min-h-[52px] w-full items-center gap-3 rounded-xl px-2.5 py-1.5 text-left hover:bg-mint/60" :class="i === {{ $trackIndex }} && 'bg-mint'">
                                <span class="flex size-9 shrink-0 items-center justify-center rounded-full text-xs font-bold" :class="i === {{ $trackIndex }} ? 'bg-hijau text-white' : 'bg-[#F3F0E8] text-abu'">{{ $loop->iteration }}</span>
                                <span class="flex-1 text-[15px] font-semibold leading-snug">{{ $item->title }}</span>
                                <span class="text-[11px] font-bold tracking-wide text-hijau" x-show="i === {{ $trackIndex }}" x-text="playing ? 'DIPUTAR' : 'DIJEDA'" x-cloak></span>
                            </button>
                        </li>
                        @php($trackIndex++)
                    @else
                        <li>
                            <a href="{{ $item->url() }}" class="flex min-h-[52px] w-full items-center gap-3 rounded-xl px-2.5 py-1.5 hover:bg-mint/60">
                                <span class="flex size-9 shrink-0 items-center justify-center rounded-full bg-[#F3F0E8] text-xs font-bold text-abu">{{ $loop->iteration }}</span>
                                <span class="flex-1 text-[15px] font-semibold leading-snug">{{ $item->title }}</span>
                                <span class="text-[11px] font-bold tracking-wide text-emas-tua">{{ $item->hasPdf() ? 'PDF' : 'TEKS' }}</span>
                            </a>
                        </li>
                    @endif
                @endforeach
            </ol>
        </div>
    </section>
</div>
@endsection
