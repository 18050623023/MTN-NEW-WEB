@extends('layouts.app')

@php
    use App\Support\Hijri;

    $judul = Hijri::monthName($bulan).' '.$tahun.' H';
    $awal = $hari->first()['tanggal'];
    $akhir = $hari->last()['tanggal'];
    $bulanAwal = Hijri::BULAN_MASEHI[(int) $awal->format('n')];
    $bulanAkhir = Hijri::BULAN_MASEHI[(int) $akhir->format('n')];
    $masehi = match (true) {
        $bulanAwal === $bulanAkhir => $bulanAwal.' '.$awal->format('Y'),
        $awal->format('Y') === $akhir->format('Y') => $bulanAwal.' – '.$bulanAkhir.' '.$akhir->format('Y'),
        default => $bulanAwal.' '.$awal->format('Y').' – '.$bulanAkhir.' '.$akhir->format('Y'),
    };
@endphp

@section('title', 'Kalender '.$judul)
@section('description', 'Kalender Hijriah dan hari besar Islam menurut PBNU, lengkap dengan hari pasaran Jawa.')

@section('content')
    <section class="batik bg-hijau-tua text-krem">
        <div class="mx-auto flex max-w-6xl flex-col gap-3 px-4 pb-8 pt-8 md:px-8 md:pb-10 md:pt-10">
            <h1 class="font-judul text-4xl leading-none md:text-[52px]">Kalender Hijriah</h1>
            <p class="text-base leading-relaxed text-abu-muda md:text-[17px]">
                Hari ini {{ Hijri::labelMasehi($hariIni) }}, bertepatan dengan
                <span class="font-semibold text-emas-muda">{{ $kini['day'] }} {{ Hijri::monthName($kini['month']) }} {{ $kini['year'] }} H</span>.
            </p>
        </div>
    </section>

    <div class="mx-auto grid max-w-6xl items-start gap-5 px-4 pb-14 pt-6 md:px-8 md:pt-10 lg:grid-cols-[minmax(0,1fr)_360px]">
        <section aria-label="Kalender {{ $judul }}" class="rounded-3xl border border-garis bg-white p-3 pb-5 sm:p-6 lg:sticky lg:top-24">
            <div class="flex items-center justify-between gap-2 pb-4">
                <a href="{{ route('kalender', ['bulan' => $sebelumnya]) }}" rel="nofollow" aria-label="Bulan sebelumnya" class="flex size-11 shrink-0 items-center justify-center rounded-full border border-garis hover:border-hijau">@include('partials.icon', ['name' => 'chevron-left', 'class' => 'size-5'])</a>
                <div class="text-center">
                    <h2 class="font-judul text-2xl leading-tight md:text-3xl">{{ $judul }}</h2>
                    <p class="text-sm text-abu">{{ $masehi }}</p>
                </div>
                <a href="{{ route('kalender', ['bulan' => $berikutnya]) }}" rel="nofollow" aria-label="Bulan berikutnya" class="flex size-11 shrink-0 items-center justify-center rounded-full border border-garis hover:border-hijau">@include('partials.icon', ['name' => 'chevron-right', 'class' => 'size-5'])</a>
            </div>

            <div class="grid grid-cols-7 gap-0.5 sm:gap-1">
                @foreach (Hijri::HARI as $nama)
                    <div @class(['pb-2 text-center text-xs font-bold', 'text-[#A63A2B]' => $loop->first, 'text-hijau' => $nama === 'Jumat', 'text-abu' => ! $loop->first && $nama !== 'Jumat'])>
                        <span class="sm:hidden">{{ $loop->first ? $nama : mb_substr($nama, 0, 3) }}</span><span class="hidden sm:inline">{{ $nama }}</span>
                    </div>
                @endforeach

                @for ($i = 0; $i < (int) $awal->format('w'); $i++)
                    <div></div>
                @endfor

                @foreach ($hari as $h)
                    <time datetime="{{ $h['tanggal']->format('Y-m-d') }}" @if ($h['kini']) aria-current="date" @endif @class([
                        'flex min-h-17 flex-col items-center rounded-xl px-0.5 py-1.5 sm:min-h-24',
                        'bg-hijau text-white' => $h['kini'],
                        'bg-pasir' => ! $h['kini'] && $h['peristiwa']->isNotEmpty(),
                    ])>
                        <span @class([
                            'font-judul text-[21px] leading-tight sm:text-2xl',
                            'text-[#A63A2B]' => ! $h['kini'] && $h['tanggal']->format('w') === '0',
                            'text-hijau' => ! $h['kini'] && $h['tanggal']->format('w') === '5',
                        ])>{{ $h['nomor'] }}</span>
                        <span @class(['text-[11px] leading-snug', 'text-abu' => ! $h['kini']])>{{ $h['tanggal']->format('j') }}{{ $h['tanggal']->format('j') === '1' || $loop->first ? ' '.mb_substr(Hijri::BULAN_MASEHI[(int) $h['tanggal']->format('n')], 0, 3) : '' }}</span>
                        <span @class(['text-[11px] leading-snug', 'text-abu' => ! $h['kini']])>{{ $h['pasaran'] }}</span>
                        @foreach ($h['peristiwa'] as $nama)
                            <span @class(['mt-0.5 line-clamp-2 text-center text-[11px] font-bold leading-tight max-sm:sr-only', 'text-emas-tua' => ! $h['kini']])>{{ $nama }}</span>
                        @endforeach
                    </time>
                @endforeach
            </div>

            @if ($peristiwa->isNotEmpty())
                <div class="mt-4 border-t border-garis px-2 pt-4">
                    <h3 class="text-sm text-abu">Hari besar bulan ini</h3>
                    <ul class="divide-y divide-garis">
                        @foreach ($peristiwa as $p)
                            @include('partials.hari-besar', ['peristiwa' => $p])
                        @endforeach
                    </ul>
                </div>
            @endif
        </section>

        @if ($setahun->isNotEmpty())
        <section aria-label="Hari besar {{ $tahun }} H" class="rounded-3xl border border-garis bg-white px-5 pb-2 pt-5">
            <h2 class="font-judul text-2xl">Hari besar {{ $tahun }} H</h2>
            <ul class="divide-y divide-garis">
                @foreach ($setahun as $p)
                    @include('partials.hari-besar', ['peristiwa' => $p])
                @endforeach
            </ul>
        </section>
        @endif

        <p class="text-sm leading-relaxed text-abu lg:col-span-2">
            Dihitung dengan kriteria hisab yang dipakai NU (tinggi hilal 3° dan elongasi 6,4°). Awal bulan yang belum tiba masih perkiraan, kepastiannya menunggu pengumuman PBNU. Hari Hijriah dimulai sejak magrib hari sebelumnya.
        </p>
    </div>
@endsection
