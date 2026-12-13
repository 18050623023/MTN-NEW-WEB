@extends('layouts.app')

@section('title', 'Tentang')

@section('content')
    <section class="batik bg-hijau-tua text-krem">
        <div class="mx-auto flex max-w-5xl flex-wrap items-center gap-8 px-4 py-10 md:px-8 md:py-16">
            <div class="w-40 shrink-0 md:w-56">
                <img src="{{ $photo }}" alt="{{ $site['sakaguru_name'] }}" class="aspect-[4/5] w-full rounded-2xl object-cover">
            </div>
            <div class="flex min-w-0 flex-[1_1_320px] flex-col gap-2">
                <span class="text-xs font-bold uppercase tracking-[0.08em] text-emas-muda">{{ $site['sakaguru_label'] }}</span>
                <h1 class="font-judul text-3xl leading-[1.08] md:text-[44px]">{{ $site['sakaguru_name'] }}</h1>
                <p class="text-abu-muda">{{ $site['site_name'] }}</p>
            </div>
        </div>
    </section>

    <section class="mx-auto flex max-w-3xl flex-col gap-3 px-4 py-10 md:px-8 md:py-14">
        <span class="text-[13px] font-bold uppercase tracking-[0.08em] text-emas-tua">Sekapur Sirih</span>
        <h2 class="font-judul text-2xl leading-[1.08] md:text-4xl">{{ $site['about_title'] }}</h2>
        <div class="mt-4 flex flex-col gap-6 text-base leading-[1.45] text-[#3B4A43]">
            @foreach (preg_split("/\n\s*\n/", trim((string) $site['about_body'])) as $paragraph)
                @if (filled($paragraph))
                    <p>{{ $paragraph }}</p>
                @endif
            @endforeach
            @if (filled($site['about_closing']))
                <p class="font-serif text-[19px] italic leading-[1.3] text-hijau">{{ $site['about_closing'] }}</p>
            @endif
        </div>
    </section>

    @if ($locations->isNotEmpty())
        <section class="mx-auto grid max-w-3xl gap-3 px-4 pb-8 md:grid-cols-2 md:px-8">
            @foreach ($locations as $location)
                <div class="flex flex-col gap-2 rounded-2xl border border-garis bg-white p-5">
                    <span class="flex items-center gap-2 font-bold">
                        @include('partials.icon', ['name' => 'pin', 'class' => 'size-5 text-hijau', 'stroke' => 2])
                        {{ $location->name }}
                    </span>
                    <span class="text-sm leading-relaxed text-abu">{{ $location->address }}</span>
                    <a href="{{ $location->mapsLink() }}" target="_blank" rel="noopener" class="mt-1 text-sm font-semibold text-hijau hover:underline">Buka di peta →</a>
                </div>
            @endforeach
        </section>
    @endif

    <section class="mx-auto flex max-w-3xl flex-wrap gap-3 px-4 pb-16 md:px-8 md:pb-24">
        @foreach (['telegram' => 'Telegram', 'facebook' => 'Facebook', 'instagram' => 'Instagram', 'youtube' => 'YouTube'] as $network => $label)
            @if (filled($site[$network.'_url'] ?? null))
                <a href="{{ $site[$network.'_url'] }}" target="_blank" rel="noopener" @class([
                    'flex h-12 items-center gap-2 rounded-2xl px-5 text-sm font-semibold',
                    'bg-hijau text-white hover:bg-hijau-tua' => $loop->first,
                    'border border-garis bg-white hover:border-hijau' => ! $loop->first,
                ])>
                    @include('partials.icon', ['name' => $network, 'class' => 'size-[18px]', 'stroke' => 2]) {{ $label }}
                </a>
            @endif
        @endforeach
    </section>
@endsection
