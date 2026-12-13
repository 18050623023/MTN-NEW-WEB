{{-- Satu baris hari besar. Perlu: $peristiwa (lihat App\Support\Kalender). --}}
@php
    $lewat = $peristiwa['status'] === 'Sudah lewat';
    $tautan = $peristiwa['amalan']?->url();
@endphp
<li>
    <{{ $tautan ? 'a' : 'div' }} @if ($tautan) href="{{ $tautan }}" @endif @class(['flex min-h-12 items-center gap-4 py-3', 'opacity-55' => $lewat])>
        <span class="flex w-9 shrink-0 flex-col items-center leading-none">
            <span class="font-judul text-[22px]">{{ $peristiwa['mulai']->format('j') }}</span>
            <span class="mt-1 text-[11px] font-bold uppercase text-emas-tua">{{ mb_substr(\App\Support\Hijri::BULAN_MASEHI[(int) $peristiwa['mulai']->format('n')], 0, 3) }}</span>
        </span>
        <span class="flex min-w-0 flex-1 flex-col gap-0.5">
            <span class="font-semibold leading-snug">{{ $peristiwa['nama'] }}</span>
            <span class="text-[13px] text-abu">{{ $peristiwa['tanggal'] }} · {{ $peristiwa['status'] }}</span>
        </span>
        @if ($tautan)
            @include('partials.icon', ['name' => 'chevron-right', 'class' => 'size-4 shrink-0 text-abu'])
        @endif
    </{{ $tautan ? 'a' : 'div' }}>
</li>
