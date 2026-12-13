@extends('layouts.app')

@section('title', $q !== '' ? 'Cari "'.$q.'"' : 'Cari amalan')

@section('content')
    <section class="batik bg-hijau-tua text-krem">
        <div class="mx-auto flex max-w-3xl flex-col gap-4 px-4 py-8 md:px-8 md:py-12">
            <h1 class="font-judul text-3xl md:text-[44px]">Cari amalan</h1>
            <form action="{{ route('search') }}" method="get" role="search" class="flex gap-2 rounded-2xl bg-white p-2">
                @if ($selected !== '')
                    <input type="hidden" name="kategori" value="{{ $selected }}">
                @endif
                <label for="q" class="sr-only">Kata kunci</label>
                <div class="flex flex-1 items-center gap-2.5 px-2.5 text-abu">
                    @include('partials.icon', ['name' => 'search', 'class' => 'size-5 shrink-0', 'stroke' => 2])
                    <input id="q" name="q" type="search" value="{{ $q }}" placeholder="mis. sholawat, asma'ul husna, rajab…" autofocus class="min-w-0 flex-1 border-0 bg-transparent text-[17px] text-tinta outline-none placeholder:text-abu">
                </div>
                <button type="submit" class="h-12 rounded-xl bg-hijau px-5 text-[15px] font-semibold text-white hover:bg-hijau-muda">Cari</button>
            </form>
            @if ($suggestions->isNotEmpty())
                <div class="flex flex-wrap items-center gap-2">
                    <span class="text-sm text-abu-muda">Coba:</span>
                    @foreach ($suggestions as $suggestion)
                        <a href="{{ $suggestion->url() }}" class="rounded-full bg-krem/10 px-3.5 py-2 text-sm text-krem hover:bg-krem/20">{{ $suggestion->title }}</a>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <section class="mx-auto flex max-w-3xl flex-col gap-4 px-4 pb-16 pt-6 md:px-8 md:pb-24">
        @if ($q === '')
            <p class="rounded-2xl border border-garis bg-white p-6 text-abu">Ketik nama surat Al-Qur'an, judul amalan, atau sepotong bacaannya (latin atau arti). Minimal 2 huruf.</p>
        @elseif (mb_strlen($q) < 2)
            <p class="rounded-2xl border border-garis bg-white p-6 text-abu">Kata kunci terlalu pendek. Ketik minimal 2 huruf.</p>
        @else
            <div class="flex flex-wrap items-center justify-between gap-3">
                <span class="text-abu">{{ $results->count() + $surat->count() }} hasil untuk “{{ $q }}”</span>
                <div role="group" aria-label="Saring hasil" class="flex flex-wrap gap-2">
                    <a href="{{ route('search', ['q' => $q]) }}" @class([
                        'flex h-10 items-center rounded-full border px-4 text-sm font-semibold',
                        'border-hijau bg-hijau text-white' => $selected === '',
                        'border-garis bg-white hover:border-hijau' => $selected !== '',
                    ])>Semua ({{ $total }})</a>
                    @foreach ($categories as $filterCategory)
                        @if ($counts->get($filterCategory->slug))
                            <a href="{{ route('search', ['q' => $q, 'kategori' => $filterCategory->slug]) }}" @class([
                                'flex h-10 items-center rounded-full border px-4 text-sm font-semibold',
                                'border-hijau bg-hijau text-white' => $selected === $filterCategory->slug,
                                'border-garis bg-white hover:border-hijau' => $selected !== $filterCategory->slug,
                            ])>{{ $filterCategory->name }} ({{ $counts->get($filterCategory->slug) }})</a>
                        @endif
                    @endforeach
                </div>
            </div>

            @foreach ($surat as $item)
                <a href="{{ $item['url'] }}" class="flex items-center gap-4 rounded-2xl border border-garis bg-white px-4 py-3.5 hover:border-hijau md:px-5 md:py-4">
                    <span class="nomor-bintang">{{ $item['n'] }}</span>
                    <span class="flex min-w-0 flex-1 flex-col gap-0.5">
                        <span class="font-semibold md:text-[17px]">Surat {{ $item['latin'] }}</span>
                        <span class="text-sm text-abu">Al-Qur'an · {{ $item['arti'] }} · {{ $item['jumlah'] }} ayat</span>
                    </span>
                    <span lang="ar" dir="rtl" class="quran text-xl leading-loose text-hijau">{{ $item['nama'] }}</span>
                </a>
            @endforeach

            @forelse ($results as $result)
                <a href="{{ $result->url() }}" class="flex items-center gap-4 rounded-2xl border border-garis bg-white px-4 py-3.5 hover:border-hijau md:px-5 md:py-4">
                    <span class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-mint text-hijau">
                        @include('partials.icon', ['name' => $result->hasAudio() ? 'headphones' : ($result->category->icon ?? 'book'), 'class' => 'size-5'])
                    </span>
                    <span class="flex min-w-0 flex-1 flex-col gap-0.5">
                        <span class="font-semibold md:text-[17px]">{{ $result->title }}</span>
                        <span class="text-sm text-abu">{{ $result->category->name ?? '' }}{{ $result->hasAudio() ? ' · audio' : '' }}{{ $result->subtitle ? ' · '.$result->subtitle : '' }}</span>
                    </span>
                    <span class="hidden text-sm font-semibold text-hijau sm:inline">{{ $result->hasAudio() ? 'Dengarkan →' : 'Baca →' }}</span>
                </a>
            @empty
                @if ($surat->isEmpty())
                <div class="rounded-2xl border border-garis bg-white p-6 text-abu">
                    Belum ditemukan. Coba kata lain, atau lihat
                    @foreach ($categories as $emptyCategory)
                        <a href="{{ $emptyCategory->url() }}" class="font-semibold text-hijau underline underline-offset-4">{{ $emptyCategory->name }}</a>{{ $loop->last ? '.' : ',' }}
                    @endforeach
                </div>
                @endif
            @endforelse
        @endif
    </section>
@endsection
