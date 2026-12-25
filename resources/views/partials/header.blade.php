@php
    $current = $activeCategory ?? null;
    $menu = [
        [route('home'), 'Beranda', request()->routeIs('home')],
        [route('quran'), "Al-Qur'an", request()->routeIs('quran*')],
        ...$navCategories->map(fn ($kategori) => [$kategori->url(), $kategori->name, $current === $kategori->slug]),
        [route('event'), 'Event & Live', request()->routeIs('event*', 'live')],
    ];
@endphp
<header class="sticky top-0 z-40 border-b border-garis bg-krem/95 backdrop-blur lis-tetes @yield('header_class')">
    <div class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-4 py-3 md:px-8">
        <a href="{{ route('home') }}" class="flex min-w-0 items-center gap-3 lg:shrink-0">
            <img src="{{ asset('images/logo.webp') }}" alt="Logo {{ $site['site_name'] }}" width="50" height="44" class="h-10 w-auto shrink-0 md:h-11">
            <span class="flex min-w-0 flex-col">
                <span class="font-judul text-[17px] leading-tight md:text-xl lg:whitespace-nowrap lg:max-xl:text-lg">{{ $site['site_name'] }}</span>
                @if (filled($site['tagline']))
                    <span class="hidden truncate text-xs text-abu sm:block">{{ $site['tagline'] }}</span>
                @endif
            </span>
        </a>

        <nav aria-label="Menu utama" class="hidden items-center gap-0.5 lg:flex">
            @foreach ($menu as [$alamat, $nama, $aktif])
                <a href="{{ $alamat }}" @class([
                    'relative whitespace-nowrap rounded-full px-2 py-2.5 text-sm xl:px-[9px] xl:text-[15px]',
                    'bg-mint font-bold text-hijau' => $aktif,
                    'font-medium text-tinta hover:bg-mint/70' => ! $aktif,
                ])>
                    {{ $nama }}
                    @if ($nama === 'Event & Live')
                        @include('partials.titik-live', ['class' => 'absolute -right-0.5 top-1.5'])
                    @endif
                </a>
            @endforeach
        </nav>

        <div class="flex shrink-0 items-center gap-2">
            <button type="button" x-data="{ init() { this.store = Alpine.store('darkMode') } }" @click="store.toggle()" aria-label="Toggle dark mode" @class([
                'flex size-11 items-center justify-center rounded-full border',
                'border-hijau bg-hijau text-white' => request()->routeIs('search'),
                'border-garis bg-white text-tinta hover:border-hijau' => ! request()->routeIs('search'),
            ])>
                @include('partials.icon', ['name' => 'moon', 'class' => 'size-5', 'stroke' => 2])
            </button>
            <a href="{{ route('search') }}" aria-label="Cari amalan" @class([
                'flex size-11 items-center justify-center rounded-full border',
                'border-hijau bg-hijau text-white' => request()->routeIs('search'),
                'border-garis bg-white text-tinta hover:border-hijau' => ! request()->routeIs('search'),
            ])>
                @include('partials.icon', ['name' => 'search', 'class' => 'size-5', 'stroke' => 2])
            </a>
            @if (filled($site['telegram_url']))
                <a href="{{ $site['telegram_url'] }}" target="_blank" rel="noopener" aria-label="Gabung Telegram" class="hidden h-11 items-center justify-center gap-2 rounded-full bg-hijau px-4 text-sm font-semibold text-white hover:bg-hijau-tua sm:flex lg:max-xl:w-11 lg:max-xl:px-0">
                    @include('partials.icon', ['name' => 'telegram', 'class' => 'size-[18px]', 'stroke' => 2])
                    <span class="lg:max-xl:hidden"><span class="lg:hidden">Gabung</span> Telegram</span>
                </a>
            @endif
        </div>
    </div>
</header>
