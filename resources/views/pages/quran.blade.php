@extends('layouts.app')

@section('title', "Al-Qur'an")
@section('description', "Al-Qur'an 114 surat lengkap dengan latin dan terjemah bahasa Indonesia — ".$site['site_name'])

@section('content')
    @include('quran.kitab', ['awal' => null])

    {{-- Kepala halaman HP --}}
    <section class="relative overflow-hidden bg-hijau-tua text-krem laptop:hidden">
        <div aria-hidden="true" class="pola-bintang pointer-events-none absolute -right-24 -top-16 size-80 bg-contain opacity-25"></div>
        <div class="relative mx-auto flex max-w-6xl flex-col px-4 pb-8 pt-6 md:px-8">
            <div class="flex flex-col gap-1">
                <p lang="ar" dir="rtl" class="quran text-left text-3xl leading-loose text-emas-muda">اَلْقُرْاٰنُ الْكَرِيْمُ</p>
                <h1 class="font-judul text-4xl leading-none">Al-Qur'an</h1>
                <p class="pt-2 text-abu-muda">114 surat, lengkap dengan latin dan terjemah.</p>
            </div>
            <div x-data="quranTerakhir()">
                <template x-if="t">
                    <a :href="url" class="mt-5 flex items-center gap-3.5 rounded-2xl bg-krem px-4 py-3.5 text-tinta">
                        <span class="flex size-12 shrink-0 items-center justify-center rounded-xl bg-hijau text-emas-muda">
                            @include('partials.icon', ['name' => 'quran', 'class' => 'size-6'])
                        </span>
                        <span class="flex min-w-0 flex-1 flex-col">
                            <span class="text-xs font-bold uppercase tracking-wide text-emas-tua">Lanjutkan membaca</span>
                            <span class="truncate font-semibold" x-text="`${t.nama} · ayat ${t.a}`"></span>
                        </span>
                        @include('partials.icon', ['name' => 'chevron-right', 'class' => 'size-5 text-abu', 'stroke' => 2])
                    </a>
                </template>
            </div>
        </div>
    </section>

    @include('quran.daftar')
@endsection
