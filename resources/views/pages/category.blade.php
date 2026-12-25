@extends('layouts.app')

@section('title', $category->name)
@section('description', $category->description ?: $category->name.' — '.$site['site_name'])

@section('content')
    <section class="batik bg-hijau-tua text-krem">
        <div class="mx-auto flex max-w-6xl flex-wrap items-end justify-between gap-6 px-4 pb-10 pt-8 md:px-8 md:pb-12 md:pt-10">
            <div class="flex min-w-0 flex-[1_1_520px] flex-col gap-3.5">
                <nav aria-label="Breadcrumb" class="flex gap-2 text-sm text-abu-muda">
                    <a href="{{ route('home') }}" class="hover:text-krem">Beranda</a><span aria-hidden="true">/</span><span class="text-krem">{{ $category->name }}</span>
                </nav>
                <h1 class="font-judul text-4xl leading-none md:text-[52px]">{{ $category->name }}</h1>
                @if ($category->description)
                    <p class="max-w-xl text-base leading-relaxed text-abu-muda md:text-[17px]">{{ $category->description }}</p>
                @endif
                <span class="self-start rounded-full border border-emas/55 px-3.5 py-1.5 text-[13px] font-bold text-emas-muda">{{ $amalans->count() }} amalan</span>
            </div>
            <form action="{{ route('search') }}" method="get" role="search" class="flex h-13 min-w-[260px] flex-[0_1_380px] items-center gap-2.5 rounded-2xl bg-white px-4 text-abu">
                <input type="hidden" name="kategori" value="{{ $category->slug }}">
                @include('partials.icon', ['name' => 'search', 'class' => 'size-5 shrink-0', 'stroke' => 2])
                <input type="search" name="q" aria-label="Cari di {{ $category->name }}" placeholder="Cari di {{ $category->name }}…" class="min-w-0 flex-1 border-0 bg-transparent text-base text-tinta outline-none placeholder:text-abu">
            </form>
        </div>
    </section>

    @include('partials.category-tabs', ['current' => $category->slug])

    <section class="mx-auto max-w-6xl px-4 pb-12 pt-6 md:px-8">
        @if ($amalans->isEmpty())
            <p class="rounded-2xl bg-white p-6 text-abu">Belum ada amalan di kategori ini.</p>
        @else
            <div class="grid gap-3 sm:grid-cols-2 md:gap-5 lg:grid-cols-3">
                @foreach ($amalans as $item)
                    <a href="{{ $item->url() }}" class="group flex min-w-0 items-center gap-3.5 rounded-2xl border border-garis bg-white p-3.5 text-tinta hover:border-hijau sm:flex-col sm:items-stretch sm:gap-3.5 sm:rounded-[20px] sm:p-6">
                        <div class="flex items-center justify-between gap-3">
                            <span class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-mint text-[15px] font-bold text-hijau">{{ $loop->iteration }}</span>
                            <span class="hidden rounded-full bg-pasir px-3 py-1 text-xs font-bold text-emas-tua sm:inline">{{ $item->tag() }}</span>
                        </div>
                        <div class="flex min-w-0 flex-1 flex-col gap-1 sm:gap-2">
                            <span class="font-semibold leading-snug sm:font-judul sm:text-[23px] sm:leading-[1.1]">{{ $item->title }}</span>
                            <span class="text-xs font-semibold text-emas-tua sm:hidden">{{ $item->tag() }}</span>
                            <span class="hidden text-sm text-abu sm:block">
                                {{ $item->lines_count > 0 ? 'Teks Arab · latin · arti' : 'PDF' }}{{ $item->hasAudio() ? ' · audio' : '' }}
                            </span>
                        </div>
                        <span class="hidden border-t border-[#EFEADF] pt-3 text-[15px] font-semibold text-hijau sm:mt-auto sm:block">Baca amalan →</span>
                        <span class="text-abu sm:hidden">@include('partials.icon', ['name' => 'chevron-right', 'class' => 'size-5', 'stroke' => 2])</span>
                    </a>
                @endforeach
            </div>
        @endif
    </section>

    <section class="mx-auto max-w-6xl px-4 pb-12 pt-6 md:px-8">
        <h2 class="font-judul text-3xl md:text-4xl mb-6">Piwulang Guru</h2>
        <div class="grid gap-3 sm:grid-cols-2 md:gap-5 lg:grid-cols-3">
            @php
                $piwulangGuru = [
                    ['title' => 'Piwulang 1: Keutamaan Ilmu', 'url' => '#', 'type' => 'Teks Arab · latin · arti'],
                    ['title' => 'Piwulang 2: Adab Belajar', 'url' => '#', 'type' => 'Teks Arab · latin · arti'],
                    ['title' => 'Piwulang 3: Adab Mengajar', 'url' => '#', 'type' => 'Teks Arab · latin · arti'],
                ];
            @endphp
            @foreach ($piwulangGuru as $item)
                <a href="{{ $item['url'] }}" class="group flex min-w-0 items-center gap-3.5 rounded-2xl border border-garis bg-white p-3.5 text-tinta hover:border-hijau sm:flex-col sm:items-stretch sm:gap-3.5 sm:rounded-[20px] sm:p-6">
                    <div class="flex items-center justify-between gap-3">
                        <span class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-mint text-[15px] font-bold text-hijau">{{ $loop->iteration }}</span>
                        <span class="hidden rounded-full bg-pasir px-3 py-1 text-xs font-bold text-emas-tua sm:inline">Piwulang</span>
                    </div>
                    <div class="flex min-w-0 flex-1 flex-col gap-1 sm:gap-2">
                        <span class="font-semibold leading-snug sm:font-judul sm:text-[23px] sm:leading-[1.1]">{{ $item['title'] }}</span>
                        <span class="text-xs font-semibold text-emas-tua sm:hidden">Piwulang</span>
                        <span class="hidden text-sm text-abu sm:block">{{ $item['type'] }}</span>
                    </div>
                    <span class="hidden border-t border-[#EFEADF] pt-3 text-[15px] font-semibold text-hijau sm:mt-auto sm:block">Baca piwulang →</span>
                    <span class="text-abu sm:hidden">@include('partials.icon', ['name' => 'chevron-right', 'class' => 'size-5', 'stroke' => 2])</span>
                </a>
            @endforeach
        </div>
    </section>
@endsection
