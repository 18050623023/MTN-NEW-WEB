@php($filled = in_array($name, ['play', 'pause', 'prev', 'next'], true))
<svg aria-hidden="true" class="{{ $class ?? 'size-5' }}{{ $name === 'hands' ? ' scale-[1.35] overflow-visible' : '' }}" viewBox="0 0 24 24" @if ($filled) fill="currentColor" @else fill="none" stroke="currentColor" stroke-width="{{ $stroke ?? 1.8 }}" stroke-linecap="round" stroke-linejoin="round" @endif>
@switch($name)
    @case('book')<path d="M12 6c-2-1.5-5-2-8-2v14c3 0 6 .5 8 2 2-1.5 5-2 8-2V4c-3 0-6 .5-8 2z"/><path d="M12 6v14"/>@break
    @case('quran')<path d="M12 6c-2.2-1.5-5-2-8.5-2v11c3.5 0 6.3.5 8.5 2 2.2-1.5 5-2 8.5-2V4C17 4 14.2 4.5 12 6z"/><path d="M12 6v11M6 21l6-4 6 4"/>@break
    @case('star')<rect x="6" y="6" width="12" height="12"/><rect x="6" y="6" width="12" height="12" transform="rotate(45 12 12)"/>@break
    @case('moon')<path d="M19 14.5A8 8 0 0 1 9.5 5a8 8 0 1 0 9.5 9.5z"/><path d="M17 4l.6 1.4L19 6l-1.4.6L17 8l-.6-1.4L15 6l1.4-.6z"/>@break
    @case('moon-cloud')<path d="M10.8 10.8a4.8 4.8 0 1 1 6.7 3.6"/><path d="M6.2 20a3 3 0 0 1 .5-5.9 3.5 3.5 0 0 1 7 0 3.2 3.2 0 0 1 2.1 5.9Z"/><path d="M6 4.8l.45 1.05L7.5 6.3l-1.05.45L6 7.8l-.45-1.05L4.5 6.3l1.05-.45z" stroke-width="1.3"/>@break
    @case('moon-circle')<path fill="currentColor" fill-rule="evenodd" stroke="none" d="M12 2.5a9.5 9.5 0 1 0 0 19a9.5 9.5 0 1 0 0-19ZM9.17 5.93A6.7 6.7 0 1 0 18.07 14.83A6.5 6.5 0 0 1 9.17 5.93Z"/>@break
    @case('hands'){{-- dua tangan menengadah berdoa --}}<g transform="translate(-3.9 -3.9) scale(.0324)" stroke-width="31"><path d="M282 771l-54-64c-38-45-56-97-65-145L140 421c-3-24 25-31 46-21 17 8 23 24 27 40l23 82c7 26 22 40 48 48 52 18 84 56 98 110M213 437l49-197a29.5 29.5 0 0 1 59-3M274 446l55-216a30 30 0 0 1 58 14l-47 193M385 264a28.5 28.5 0 0 1 54 24l-41 170M434 323a30 30 0 0 1 56 22l-31 124c-11 44 3 62 13 79 22 42 28 107-6 166"/><path d="M282 771l-54-64c-38-45-56-97-65-145L140 421c-3-24 25-31 46-21 17 8 23 24 27 40l23 82c7 26 22 40 48 48 52 18 84 56 98 110M213 437l49-197a29.5 29.5 0 0 1 59-3M274 446l55-216a30 30 0 0 1 58 14l-47 193M385 264a28.5 28.5 0 0 1 54 24l-41 170M434 323a30 30 0 0 1 56 22l-31 124c-11 44 3 62 13 79 22 42 28 107-6 166" transform="matrix(-1 0 0 1 980 0)"/></g>@break
    @case('headphones')<path d="M4 15v-3a8 8 0 0 1 16 0v3"/><rect x="3" y="14" width="4" height="6" rx="1.5"/><rect x="17" y="14" width="4" height="6" rx="1.5"/>@break
    @case('search')<circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/>@break
    @case('telegram')<path d="M21 4L3 11l6 2.5L11 20l3-4.5 5 3.5z"/><path d="M9 13.5L21 4"/>@break
    @case('facebook')<path d="M15 3h-2.5A3.5 3.5 0 0 0 9 6.5V21M6 11h8"/>@break
    @case('instagram')<rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><path d="M17.5 6.5v.01"/>@break
    @case('youtube')<rect x="2" y="5" width="20" height="14" rx="4"/><path d="M10 9l5 3-5 3z"/>@break
    @case('home')<path d="M4 11l8-7 8 7v9h-5v-6H9v6H4z"/>@break
    @case('bookmark')<path d="M6 3h12v18l-6-4-6 4z"/>@break
    @case('info')<circle cx="12" cy="12" r="9"/><path d="M12 11v6M12 7.5v.5"/>@break
    @case('download')<path d="M12 4v11M7 10l5 5 5-5M5 20h14"/>@break
    @case('chevron-left')<path d="M15 5l-7 7 7 7"/>@break
    @case('chevron-right')<path d="M9 5l7 7-7 7"/>@break
    @case('arrow-right')<path d="M5 12h14M13 6l6 6-6 6"/>@break
    @case('pin')<path d="M12 21s-7-6.2-7-11.5A7 7 0 0 1 19 9.5C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/>@break
    @case('share')<circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><path d="M8.6 13.5l6.8 4M15.4 6.5l-6.8 4"/>@break
    @case('calendar')<rect x="4" y="5" width="16" height="16" rx="2"/><path d="M4 10h16M8 3v4M16 3v4"/>@break
    @case('bell')<path d="M6 10a6 6 0 0 1 12 0c0 4.5 2 6 2 6.5H4S6 14.5 6 10z"/><path d="M10 20a2.2 2.2 0 0 0 4 0"/>@break
    @case('clock')<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>@break
    @case('live')<circle cx="12" cy="12" r="2"/><path d="M8.5 15.5a5 5 0 0 1 0-7M15.5 8.5a5 5 0 0 1 0 7M5.6 18.4a9 9 0 0 1 0-12.8M18.4 5.6a9 9 0 0 1 0 12.8"/>@break
    @case('file')<path d="M14 3H6v18h12V7z"/><path d="M14 3v4h4"/>@break
    @case('phone')<rect x="7" y="2" width="10" height="20" rx="2"/><path d="M11 18h2"/>@break
    @case('plus-circle')<circle cx="12" cy="12" r="8"/><path d="M12 8v8M8 12h8"/>@break
    @case('tasbih')<g fill="currentColor" stroke="none"><circle cx="12" cy="3.2" r="1.2"/><circle cx="15.37" cy="3.87" r="1.2"/><circle cx="18.22" cy="5.78" r="1.2"/><circle cx="20.13" cy="8.63" r="1.2"/><circle cx="20.8" cy="12" r="1.2"/><circle cx="20.13" cy="15.37" r="1.2"/><circle cx="18.22" cy="18.22" r="1.2"/><circle cx="15.37" cy="20.13" r="1.2"/><circle cx="12" cy="20.8" r="1.2"/><circle cx="8.63" cy="20.13" r="1.2"/><circle cx="5.78" cy="18.22" r="1.2"/><circle cx="3.87" cy="15.37" r="1.2"/><circle cx="3.2" cy="12" r="1.2"/><circle cx="3.87" cy="8.63" r="1.2"/><circle cx="5.78" cy="5.78" r="1.2"/><circle cx="8.63" cy="3.87" r="1.2"/><path d="M10.4 6.2L12 5.4l1.6.8-.9 3.1h-1.4z"/></g><path d="M12 4.2v1.3M10.4 5.3h3.2" stroke-width="1"/><path d="M11 9.8v3.4M12 9.6v3.6M13 9.8v3.4" stroke-width="0.85"/>@break
    @case('plus')<path d="M12 5v14M5 12h14"/>@break
    @case('minus')<path d="M5 12h14"/>@break
    @case('expand')<path d="M9 4H4v5M15 4h5v5M9 20H4v-5M15 20h5v-5"/>@break
    @case('x')<path d="M6 6l12 12M18 6L6 18"/>@break
    @case('refresh')<path d="M20 11a8 8 0 1 0-2.3 5.7"/><path d="M20 5v6h-6"/>@break
    @case('play')<path d="M8 5v14l11-7z"/>@break
    @case('pause')<rect x="6" y="5" width="4" height="14" rx="1"/><rect x="14" y="5" width="4" height="14" rx="1"/>@break
    @case('prev')<path d="M18 6v12L9 12z"/><rect x="5" y="6" width="2.5" height="12" rx="1"/>@break
    @case('next')<path d="M6 6v12l9-6z"/><rect x="16.5" y="6" width="2.5" height="12" rx="1"/>@break
    @case('sort')<path d="M8 7l4-4 4 4"/><path d="M4 17h16"/><path d="M8 21l4 4 4-4"/>@break
    @case('shuffle')<path d="M16 3h5v5"/><path d="M4 20L21 3"/><path d="M21 16v5h-5"/><path d="M15 15l6 6"/><path d="M4 4l5 5"/>@break
    @case('repeat-one')<path d="M17 2l4 4-4 4"/><path d="M3 11v-1a4 4 0 0 1 4-4h14"/><path d="M7 22l-4-4 4-4"/><path d="M21 13v1a4 4 0 0 1-4 4H3"/>@break
    @default<circle cx="12" cy="12" r="8"/>
@endswitch
</svg>
