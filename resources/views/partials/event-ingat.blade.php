{{-- Tombol pengingat: menyimpan event ke kalender masing-masing jamaah. Perlu: $event. --}}
@php
    $now = \Illuminate\Support\Carbon::now();
    $starts = $event->starts_at->tz($now->getTimezone());
@endphp
@if ($starts->gt($now))
    <div x-data="{ buka: false, apel: /iPhone|iPad|Macintosh/.test(navigator.userAgent) }" class="relative z-10 flex flex-col gap-2">
        <button type="button" x-on:click="buka = ! buka" :aria-expanded="buka" aria-expanded="false" class="flex h-12 items-center justify-center gap-2 rounded-full bg-hijau px-5 text-[15px] font-semibold text-white hover:bg-hijau-tua">
            @include('partials.icon', ['name' => 'bell', 'class' => 'size-[18px]', 'stroke' => 2])
            Ingatkan saya
        </button>
        <div x-show="buka" x-cloak class="flex flex-col gap-2">
            <p class="px-1 pt-1 text-sm text-abu">Simpan ke kalender Anda:</p>
            @foreach ([
                ['Google Kalender', 'HP Android dan Gmail', \App\Support\Pengingat::google($event), false],
                ['Kalender iPhone', 'Juga untuk Outlook dan lainnya', route('event.kalender', $event), true],
            ] as [$nama, $untuk, $link, $apel])
                <a href="{{ $link }}" @if ($apel) :class="apel && 'order-1'" @else target="_blank" rel="noopener" :class="apel ? 'order-2' : ''" @endif x-on:click="buka = false" class="flex items-center gap-3 rounded-2xl border border-garis bg-white px-4 py-2.5 text-tinta hover:border-hijau">
                    <span class="text-hijau">@include('partials.icon', ['name' => 'calendar', 'class' => 'size-5', 'stroke' => 2])</span>
                    <span class="flex min-w-0 flex-1 flex-col">
                        <span class="font-semibold leading-snug">{{ $nama }}</span>
                        <span class="text-[13px] text-abu">{{ $untuk }}</span>
                    </span>
                    @include('partials.icon', ['name' => 'chevron-right', 'class' => 'size-4 shrink-0 text-abu', 'stroke' => 2])
                </a>
            @endforeach
        </div>
    </div>
@endif
