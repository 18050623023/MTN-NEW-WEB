@extends('layouts.app')

@section('title', $piwulang->title)
@section('description', $piwulang->description ?: $piwulang->title.' — Piwulang Guru — '.$site['site_name'])

@section('content')
    <section class="batik bg-hijau-tua text-krem">
        <div class="mx-auto flex max-w-6xl flex-wrap items-end justify-between gap-6 px-4 pb-10 pt-8 md:px-8 md:pb-12 md:pt-10">
            <div class="flex min-w-0 flex-[1_1_520px] flex-col gap-3.5">
                <nav aria-label="Breadcrumb" class="flex gap-2 text-sm text-abu-muda">
                    <a href="{{ route('home') }}" class="hover:text-krem">Beranda</a><span aria-hidden="true">/</span><a href="{{ route('category', 'piwulang-guru') }}" class="hover:text-krem">Piwulang Guru</a><span aria-hidden="true">/</span><span class="text-krem">{{ $piwulang->title }}</span>
                </nav>
                <h1 class="font-judul text-4xl leading-none md:text-[52px]">{{ $piwulang->title }}</h1>
                @if ($piwulang->subtitle)
                    <p class="max-w-xl text-base leading-relaxed text-abu-muda md:text-[17px]">{{ $piwulang->subtitle }}</p>
                @endif
                @if ($piwulang->description)
                    <p class="max-w-xl text-base leading-relaxed text-abu-muda md:text-[17px]">{{ $piwulang->description }}</p>
                @endif
                <div class="flex flex-wrap gap-2">
                    <span class="self-start rounded-full border border-emas/55 px-3.5 py-1.5 text-[13px] font-bold text-emas-muda">Audio</span>
                    @if ($piwulang->narrator)
                        <span class="self-start rounded-full border border-emas/55 px-3.5 py-1.5 text-[13px] font-bold text-emas-muda">{{ $piwulang->narrator }}</span>
                    @endif
                </div>
            </div>
        </div>
    </section>

    @include('partials.category-tabs', ['current' => 'piwulang'])

    <section class="mx-auto max-w-6xl px-4 pb-12 pt-6 md:px-8">
        @if ($piwulang->audio_url)
            <div class="rounded-2xl bg-white p-6 shadow-sm">
                <h2 class="mb-4 font-judul text-2xl text-tinta">Putar Audio</h2>
                <audio controls class="w-full" preload="metadata">
                    <source src="{{ $piwulang->audio_url }}" type="audio/mpeg">
                    Browser Anda tidak mendukung audio player.
                </audio>
                <div class="mt-4 text-sm text-abu">
                    @if ($piwulang->duration)
                        <span class="mr-4">Durasi: {{ $piwulang->duration }} menit</span>
                    @endif
                    <span>Narasi: {{ $piwulang->narrator ?? 'Tidak diketahui' }}</span>
                </div>
            </div>
        @else
            <div class="rounded-2xl bg-white p-8 text-center shadow-sm">
                <p class="text-abu">Audio belum tersedia.</p>
                <p class="mt-2 text-sm text-abu">Segera hadir.</p>
            </div>
        @endif
    </section>

    <section class="mx-auto max-w-6xl px-4 pb-12 pt-6 md:px-8">
        <h2 class="mb-6 font-judul text-2xl text-tinta">Lainnya</h2>
        @if ($others->isEmpty())
            <p class="rounded-2xl bg-white p-6 text-abu">Belum ada piwulang lain.</p>
        @else
            <div class="grid gap-3 sm:grid-cols-2 md:gap-5 lg:grid-cols-3">
                @foreach ($others as $item)
                    <a href="{{ $item->url() }}" class="group flex min-w-0 items-center gap-3.5 rounded-2xl border border-garis bg-white p-3.5 text-tinta hover:border-hijau sm:flex-col sm:items-stretch sm:gap-3.5 sm:rounded-[20px] sm:p-6">
                        <div class="flex items-center justify-between gap-3">
                            <span class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-mint text-[15px] font-bold text-hijau">{{ $loop->iteration }}</span>
                            <span class="hidden rounded-full bg-pasir px-3 py-1 text-xs font-bold text-emas-tua sm:inline">Audio</span>
                        </div>
                        <div class="flex min-w-0 flex-1 flex-col gap-1 sm:gap-2">
                            <span class="font-semibold leading-snug sm:font-judul sm:text-[23px] sm:leading-[1.1]">{{ $item->title }}</span>
                            @if ($item->subtitle)
                                <span class="text-sm text-abu">{{ $item->subtitle }}</span>
                            @endif
                        </div>
                        <span class="hidden border-t border-[#EFEADF] pt-3 text-[15px] font-semibold text-hijau sm:mt-auto sm:block">Dengarkan →</span>
                        <span class="text-abu sm:hidden">@include('partials.icon', ['name' => 'chevron-right', 'class' => 'size-5', 'stroke' => 2])</span>
                    </a>
                @endforeach
            </div>
        @endif
    </section>

    <section class="mx-auto max-w-6xl px-4 pb-12 pt-6 md:px-8">
        <div class="flex flex-wrap items-center justify-between gap-4 rounded-2xl bg-white p-6 shadow-sm">
            <div class="flex items-center gap-4">
                @if ($previous)
                    <a href="{{ $previous->url() }}" class="flex flex-col items-start">
                        <span class="text-xs font-bold text-abu">Sebelumnya</span>
                        <span class="font-semibold text-tinta">{{ Str::limit($previous->title, 40) }}</span>
                    </a>
                @else
                    <div class="flex flex-col items-start opacity-50">
                        <span class="text-xs font-bold text-abu">Sebelumnya</span>
                        <span class="font-semibold text-abu">—</span>
                    </div>
                @endif
            </div>
            <a href="{{ route('category', 'piwulang-guru') }}" class="rounded-full bg-mint px-6 py-3 font-semibold text-hijau hover:bg-hijau hover:text-white">
                ← Kembali ke Piwulang Guru
            </a>
            <div class="flex items-center gap-4">
                @if ($next)
                    <a href="{{ $next->url() }}" class="flex flex-col items-end text-right">
                        <span class="text-xs font-bold text-abu">Selanjutnya</span>
                        <span class="font-semibold text-tinta">{{ Str::limit($next->title, 40) }}</span>
                    </a>
                @else
                    <div class="flex flex-col items-end text-right opacity-50">
                        <span class="text-xs font-bold text-abu">Selanjutnya</span>
                        <span class="font-semibold text-abu">—</span>
                    </div>
                @endif
            </div>
        </div>
    </section>
@endsection
