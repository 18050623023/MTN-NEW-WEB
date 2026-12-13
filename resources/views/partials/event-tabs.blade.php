<nav aria-label="Event" class="mx-auto flex max-w-6xl gap-2 px-4 pt-6 md:px-8">
    @foreach (['event' => 'Event & galeri', 'live' => 'Live Event'] as $rute => $nama)
        <a href="{{ route($rute) }}" @if (request()->routeIs($rute)) aria-current="page" @endif @class([
            'flex h-10 items-center gap-2 rounded-full px-4 text-[15px]',
            'bg-hijau font-bold text-white' => request()->routeIs($rute),
            'border border-garis bg-white font-medium text-tinta hover:border-hijau' => ! request()->routeIs($rute),
        ])>
            {{ $nama }}
            @if ($rute === 'live')
                @include('partials.titik-live')
            @endif
        </a>
    @endforeach
</nav>
