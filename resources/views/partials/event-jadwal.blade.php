{{-- Hari, jam, dan tempat sebuah event. Perlu: $event. --}}
<span class="flex flex-col gap-1.5 text-[15px] leading-snug text-abu">
    <span class="flex gap-2.5">@include('partials.icon', ['name' => 'calendar', 'class' => 'mt-px size-[18px] shrink-0 text-hijau', 'stroke' => 2]) {{ $event->tanggal() }}</span>
    <span class="flex gap-2.5">@include('partials.icon', ['name' => 'clock', 'class' => 'mt-px size-[18px] shrink-0 text-hijau', 'stroke' => 2]) {{ $event->jam() }}</span>
    @if ($event->place)
        <span class="flex gap-2.5">@include('partials.icon', ['name' => 'pin', 'class' => 'mt-px size-[18px] shrink-0 text-hijau', 'stroke' => 2]) {{ $event->place }}</span>
    @endif
</span>
