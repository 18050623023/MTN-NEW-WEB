@php
    $tabs = [
        ['route' => 'home', 'label' => 'Beranda', 'icon' => 'home'],
        ['route' => 'quran', 'label' => "Al-Qur'an", 'icon' => 'quran'],
        ['route' => 'event', 'label' => 'Event', 'icon' => 'calendar', 'juga' => 'live'],
        ['route' => 'saved', 'label' => 'Tersimpan', 'icon' => 'bookmark'],
        ['route' => 'about', 'label' => 'Tentang', 'icon' => 'info'],
    ];
@endphp
<nav aria-label="Navigasi bawah" class="fixed inset-x-0 bottom-0 z-40 border-t border-garis bg-white pb-[env(safe-area-inset-bottom)] lg:hidden">
    <div class="mx-auto grid h-16 max-w-md grid-cols-5">
        @foreach ($tabs as $tab)
            @php($active = request()->routeIs($tab['route'], $tab['route'].'.*', $tab['juga'] ?? ''))
            <a href="{{ route($tab['route']) }}" @class([
                'flex flex-col items-center justify-center gap-1 text-xs',
                'font-bold text-hijau' => $active,
                'font-medium text-abu' => ! $active,
            ]) @if ($active) aria-current="page" @endif>
                <span class="relative">
                    @include('partials.icon', ['name' => $tab['icon'], 'class' => 'size-[22px]', 'stroke' => 2])
                    @if (isset($tab['juga']))
                        @include('partials.titik-live', ['class' => 'absolute -right-1.5 -top-1'])
                    @endif
                </span>
                {{ $tab['label'] }}
            </a>
        @endforeach
    </div>
</nav>
