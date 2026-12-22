@extends('layouts.app')

@section('title', $amalan->title)
@section('description', $amalan->intro ?: $amalan->title.' — '.($amalan->category->name ?? 'Amalan').' Majelis Tasbih Nusantara')
@section('main_class', 'pb-44 lg:pb-0')

@php
    $hasText = $amalan->lines->isNotEmpty();
    $pdf = $amalan->pdfLink();
    $audio = $amalan->audioLink();
    $payload = $amalan->savePayload();
    $kitab = $pdf && ! $hasText; // belum diketik: PDF-nya yang tampil sebagai bacaan utama
    $dua = $pdf && $hasText;     // ada dua-duanya: HP memakai teks, laptop bisa memilih kitab atau teks
    $panjang = $amalan->lines->count() > 20; // bacaan panjang: penghitung diganti penunjuk bagian
@endphp

@section('content')
    <div x-data="reader(@js($dua))" x-init="$store.saved.visit(@js($payload))">

    {{-- Judul & alat baca --}}
    <section @class(['mx-auto flex max-w-6xl flex-col gap-3.5 px-4 pb-5 pt-6 md:px-8 md:pt-9', 'laptop:grid laptop:grid-cols-[1fr_auto] laptop:gap-x-6 laptop:gap-y-1 laptop:pb-4 laptop:pt-5' => $pdf])>
        <nav aria-label="Breadcrumb" @class(['flex flex-wrap gap-2 text-sm text-abu', 'laptop:col-span-2' => $pdf])>
            <a href="{{ route('home') }}" class="hover:text-hijau">Beranda</a><span aria-hidden="true">/</span>
            @if ($amalan->category)
                <a href="{{ $amalan->category->url() }}" class="hover:text-hijau">{{ $amalan->category->name }}</a><span aria-hidden="true">/</span>
            @endif
            <span class="text-tinta">{{ $amalan->title }}</span>
        </nav>
        <h1 @class(['font-judul text-3xl leading-[1.08] md:text-[46px]', 'laptop:text-[32px]' => $pdf])>{{ $amalan->title }}</h1>
        <p class="text-[15px] text-abu">
            {{ $amalan->category->name ?? 'Amalan' }}{{ $amalan->subtitle ? ' · '.$amalan->subtitle : '' }}{{ $amalan->hijriMonthName() ? ' · Bulan '.$amalan->hijriMonthName() : '' }}
        </p>

        <div @class(['flex flex-wrap items-center gap-2 pt-1.5', 'laptop:col-start-2 laptop:row-span-2 laptop:row-start-2' => $pdf])>
            @if ($dua)
                <div role="group" aria-label="Tampilan" class="flex rounded-full border border-hijau bg-white p-0.5 hp:hidden">
                    <button type="button" x-on:click="pilihTampilan('kitab')" :aria-pressed="tampil === 'kitab'" class="h-9 rounded-full px-4 text-sm font-semibold" :class="tampil === 'kitab' ? 'bg-hijau text-white' : 'text-hijau'">Kitab</button>
                    <button type="button" x-on:click="pilihTampilan('teks')" :aria-pressed="tampil === 'teks'" class="h-9 rounded-full px-4 text-sm font-semibold" :class="tampil === 'teks' ? 'bg-hijau text-white' : 'text-hijau'">Latin &amp; arti</button>
                </div>
            @endif
            @if ($hasText)
            <div @class(['flex flex-wrap items-center gap-2', 'laptop:hidden' => $dua]) @if ($dua) :class="{ 'laptop:hidden': tampil === 'kitab' }" @endif>
                <button type="button" x-on:click="toggleLatin()" :aria-pressed="latin" :class="latin ? 'bg-hijau text-white' : 'bg-white text-hijau'" class="h-10 rounded-full border border-hijau px-4 text-sm font-semibold">Latin</button>
                <button type="button" x-on:click="toggleArti()" :aria-pressed="arti" :class="arti ? 'bg-hijau text-white' : 'bg-white text-hijau'" class="h-10 rounded-full border border-hijau px-4 text-sm font-semibold">Arti</button>
                <span aria-hidden="true" class="mx-1 h-6 w-px bg-garis"></span>
                <button type="button" x-on:click="smaller()" aria-label="Perkecil huruf Arab" class="h-10 w-11 rounded-[10px] border border-garis bg-white text-sm font-bold">A−</button>
                <button type="button" x-on:click="bigger()" aria-label="Perbesar huruf Arab" class="h-10 w-11 rounded-[10px] border border-garis bg-white text-lg font-bold">A+</button>
            </div>
            @endif
            <span class="hidden flex-1 md:block"></span>
            @if ($dua)
                <a href="{{ $pdf }}" x-on:click.prevent="$dispatch('buka-pdf')" class="laptop:hidden flex h-10 items-center gap-2 rounded-full border border-garis bg-white px-4 text-sm font-semibold hover:border-hijau">
                    @include('partials.icon', ['name' => 'file', 'class' => 'size-4', 'stroke' => 2]) PDF asli
                </a>
            @endif
            <button type="button" x-on:click="$store.saved.toggle(@js($payload))" class="flex h-10 items-center gap-2 rounded-full border border-garis bg-white px-4 text-sm font-semibold hover:border-hijau" :class="$store.saved.has(@js($amalan->slug)) && 'border-hijau text-hijau'">
                @include('partials.icon', ['name' => 'bookmark', 'class' => 'size-4', 'stroke' => 2])
                <span x-text="$store.saved.has(@js($amalan->slug)) ? 'Tersimpan' : 'Simpan'">Simpan</span>
            </button>
            <button type="button" x-data="share(@js($amalan->title), @js($amalan->url()))" x-on:click="run()" class="flex h-10 items-center gap-2 rounded-full border border-garis bg-white px-4 text-sm font-semibold hover:border-hijau">
                @include('partials.icon', ['name' => 'share', 'class' => 'size-4', 'stroke' => 2])
                <span x-text="copied ? 'Tautan disalin' : 'Bagikan'">Bagikan</span>
            </button>
        </div>
    </section>

    {{-- Reminder Dzikir Pagi & Petang (hanya untuk amalan dzikir) --}}
    @php
        $isDzikir = str_contains(strtolower($amalan->category->name ?? ''), 'dzikir') || 
                   str_contains(strtolower($amalan->title), 'pagi') || 
                   str_contains(strtolower($amalan->title), 'petang');
        $hasReminder = filled($amalan->reminder_time);
    @endphp
    @if ($isDzikir || $hasReminder)
    <div x-data="{ buka: false, apel: /iPhone|iPad|Macintosh/.test(navigator.userAgent), aktif: localStorage.getItem('mtn_reminder_dzikir_' + @js($amalan->slug)) === 'true', hapusModal: false }" class="bg-mint/10 py-4 md:py-6">
        <div class="mx-auto max-w-6xl px-4 md:px-8">
            <div class="relative z-10 flex flex-col gap-2">
                <button type="button" x-on:click="aktif ? (hapusModal = true) : (buka = !buka)" :aria-expanded="buka" :class="aktif ? 'bg-hijau-tua hover:bg-tinta' : 'bg-hijau hover:bg-hijau-tua'" class="flex h-12 items-center justify-center gap-2 rounded-full px-5 text-[15px] font-semibold text-white transition">
                    @include('partials.icon', ['name' => 'bell', 'class' => 'size-[18px]', 'stroke' => 2])
                    <span x-text="aktif ? 'Jangan Ingatkan' : 'Ingatkan Dzikir'"></span>
                </button>

                {{-- Modal hapus reminder --}}
                <div x-show="hapusModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">
                    <div class="rounded-2xl bg-white p-6 max-w-sm w-full shadow-lg">
                        <h3 class="font-semibold text-lg mb-3">Hapus Pengingat?</h3>
                        <p class="text-sm text-[#3B4A43] mb-6">Event dzikir masih ada di kalender HP Anda. Untuk menonaktifkan pengingat:</p>
                        <ol class="text-sm text-[#3B4A43] mb-6 space-y-2 list-decimal list-inside">
                            <li>Buka Kalender di HP</li>
                            <li>Cari event "Dzikir Pagi Petang"</li>
                            <li>Tekan "Edit" atau "Delete"</li>
                            <li>Pilih "Hapus semua acara berulang"</li>
                        </ol>
                        <div class="flex gap-3">
                            <button type="button" x-on:click="hapusModal = false" class="flex-1 rounded-full border border-hijau px-4 py-2.5 text-sm font-semibold text-hijau hover:bg-mint">
                                Nanti
                            </button>
                            <button type="button" x-on:click="localStorage.removeItem('mtn_reminder_dzikir_' + @js($amalan->slug)); aktif = false; hapusModal = false" class="flex-1 rounded-full bg-hijau px-4 py-2.5 text-sm font-semibold text-white hover:bg-hijau-tua">
                                Sudah Dihapus
                            </button>
                        </div>
                    </div>
                </div>

                <div x-show="buka && !aktif" x-cloak class="flex flex-col gap-2">
                    <p class="px-1 pt-1 text-sm text-abu">Simpan ke kalender Anda:</p>
                    @php
                        $dzikir_title = $amalan->title;
                        $dzikir_desc = 'Waktu dzikir ' . $dzikir_title . '. Mari amalkan dengan khusyu\' bersama Majelis Tasbih Nusantara.';
                        
                        // Gunakan reminder_time jika tersedia, fallback ke default
                        if (filled($amalan->reminder_time)) {
                            [$hour, $minute] = explode(':', $amalan->reminder_time);
                            $start_time = $hour . $minute . '00';
                            $duration = $amalan->reminder_duration ?? 60;
                            $end_hour = (int)$hour + intval($duration / 60);
                            $end_minute = ((int)$minute + ($duration % 60));
                            if ($end_minute >= 60) {
                                $end_hour++;
                                $end_minute -= 60;
                            }
                            $end_time = str_pad($end_hour, 2, '0', STR_PAD_LEFT) . str_pad($end_minute, 2, '0', STR_PAD_LEFT) . '00';
                        } else {
                            $start_time = '050000';
                            $end_time = '060000';
                        }
                        
                        $google_link = 'https://calendar.google.com/calendar/u/0/r/eventedit?text=' . urlencode($dzikir_title) . 
                                      '&details=' . urlencode($dzikir_desc) . 
                                      '&location=Majelis%20Tasbih%20Nusantara' .
                                      '&dates=' . date('Ymd') . 'T' . $start_time . '/' . date('Ymd') . 'T' . $end_time;
                    @endphp
                    
                    <a href="{{ $google_link }}" target="_blank" rel="noopener" x-on:click="buka = false; aktif = true; localStorage.setItem('mtn_reminder_dzikir_' + @js($amalan->slug), 'true')" :class="apel ? 'order-2' : ''" class="flex items-center gap-3 rounded-2xl border border-garis bg-white px-4 py-2.5 text-tinta hover:border-hijau">
                        <span class="text-hijau">@include('partials.icon', ['name' => 'calendar', 'class' => 'size-5', 'stroke' => 2])</span>
                        <span class="flex min-w-0 flex-1 flex-col">
                            <span class="font-semibold leading-snug">Google Kalender</span>
                            <span class="text-[13px] text-abu">HP Android dan Gmail</span>
                        </span>
                        @include('partials.icon', ['name' => 'chevron-right', 'class' => 'size-4 shrink-0 text-abu', 'stroke' => 2])
                    </a>
                    
                    <a href="{{ route('dzikir.kalender', $amalan->slug) }}" x-on:click="buka = false; aktif = true; localStorage.setItem('mtn_reminder_dzikir_' + @js($amalan->slug), 'true')" :class="apel && 'order-1'" class="flex items-center gap-3 rounded-2xl border border-garis bg-white px-4 py-2.5 text-tinta hover:border-hijau">
                        <span class="text-hijau">@include('partials.icon', ['name' => 'calendar', 'class' => 'size-5', 'stroke' => 2])</span>
                        <span class="flex min-w-0 flex-1 flex-col">
                            <span class="font-semibold leading-snug">Kalender iPhone</span>
                            <span class="text-[13px] text-abu">Juga untuk Outlook dan lainnya</span>
                        </span>
                        @include('partials.icon', ['name' => 'chevron-right', 'class' => 'size-4 shrink-0 text-abu', 'stroke' => 2])
                    </a>
                </div>
            </div>
        </div>
    </div>
    @endif

    <div x-data="counter({{ $amalan->target() }})">
        @if ($kitab)
            @if ($amalan->intro || $audio)
                <div class="mx-auto flex max-w-6xl flex-col gap-3.5 px-4 pb-5 md:px-8">@include('partials.amalan-pengantar')</div>
            @endif
            @include('partials.pdf-reader', ['inline' => true])
        @elseif ($dua)
            <div :class="{ 'laptop:hidden': tampil !== 'kitab' }">
                @include('partials.pdf-reader', ['inline' => 'laptop'])
            </div>
        @endif

        <section
            @class(['mx-auto flex max-w-6xl items-start gap-7 px-4 pb-16 md:px-8 md:pb-24', 'flex-wrap' => ! $kitab, 'flex-col items-stretch pt-5 md:pt-8' => $kitab, 'laptop:hidden' => $dua])
            @if ($dua) :class="{ 'laptop:hidden': tampil === 'kitab' }" @endif
            @if ($panjang) x-data="bagian(@js($amalan->slug))" @endif
        >

            {{-- Isi amalan --}}
            <div @class(['flex min-w-0 flex-col gap-3.5', 'flex-[1_1_600px]' => ! $kitab])>
                @unless ($kitab)
                    @include('partials.amalan-pengantar')
                @endunless

                @if ($hasText)
                    @if ($panjang)
                        <button type="button" x-show="lanjut" x-cloak x-on:click="ke(lanjut)" class="flex items-center justify-between gap-3 rounded-[20px] bg-pasir px-5 py-4 text-left font-semibold hover:bg-pasir-tua md:px-7">
                            <span>Lanjutkan dari <span x-text="nama(lanjut)"></span></span>
                            @include('partials.icon', ['name' => 'arrow-right', 'class' => 'size-5 shrink-0 text-emas-tua', 'stroke' => 2])
                        </button>
                    @endif
                    @foreach ($amalan->lines as $line)
                        <article @if ($panjang) data-bagian="{{ $line->heading ?: 'Bagian '.$loop->iteration }}" @endif class="flex scroll-mt-24 flex-col gap-3 rounded-[20px] border border-garis bg-white p-5 md:px-7 md:py-6">
                            <div class="flex items-center gap-3">
                                @unless ($panjang && $line->heading)
                                    <span class="nomor-bintang">{{ $loop->iteration }}</span>
                                @endunless
                                @if ($line->heading)
                                    <h2 @class(['flex-1', 'font-judul text-xl text-hijau' => $panjang, 'font-semibold' => ! $panjang])>{{ $line->heading }}</h2>
                                @else
                                    <span class="flex-1"></span>
                                @endif
                                @if ($line->repeat)
                                    <span class="rounded-full bg-pasir px-3 py-1 text-xs font-bold text-emas-tua">{{ $line->repeat }}×</span>
                                @endif
                            </div>
                            @if ($line->arabic)
                                <p lang="ar" dir="rtl" class="arab text-tinta" style="font-size: 32px" :style="`font-size: ${size}px`">{!! nl2br(e($line->arabic)) !!}</p>
                                <script>
                                document.addEventListener('DOMContentLoaded', function() {
                                    document.querySelectorAll('.arab').forEach(function(el) {
                                        el.innerHTML = el.innerHTML.replace(/(^|[\s،])([٠-٩]+)(?=[\s،]|$)/g, '$1<span class="verse-circle">$2</span>');
                                    });
                                });
                                </script>
                            @endif
                            @if ($line->latin)
                                <p x-show="latin" class="text-[17px] italic leading-relaxed text-hijau">{!! nl2br(e($line->latin)) !!}</p>
                            @endif
                            @if ($line->translation)
                                <p x-show="arti" class="leading-relaxed text-abu">{!! nl2br(e($line->translation)) !!}</p>
                            @endif
                            @if ($line->note)
                                <p class="text-sm font-semibold text-emas-tua">{{ $line->note }}</p>
                            @endif
                        </article>
                    @endforeach
                @elseif (! $pdf && ! $audio)
                    <p class="rounded-[20px] border border-dashed border-pasir-tua bg-white p-6 text-center text-abu">Isi amalan ini belum tersedia. Mohon doanya, sedang dilengkapi.</p>
                @elseif (! $pdf)
                    <p class="rounded-[20px] border border-dashed border-pasir-tua bg-white p-6 text-center text-abu">Lirik belum tersedia.</p>
                @endif

                <div class="flex flex-wrap justify-between gap-3 pt-2">
                    @if ($previous)
                        <a href="{{ $previous->url() }}" class="flex flex-col gap-0.5 rounded-2xl border border-garis bg-white px-4 py-3.5 hover:border-hijau">
                            <span class="text-[13px] text-abu">← Sebelumnya</span>
                            <span class="font-semibold">{{ $previous->title }}</span>
                        </a>
                    @else
                        <span></span>
                    @endif
                    @if ($next)
                        <a href="{{ $next->url() }}" class="flex flex-col items-end gap-0.5 rounded-2xl border border-garis bg-white px-4 py-3.5 text-right hover:border-hijau">
                            <span class="text-[13px] text-abu">Berikutnya →</span>
                            <span class="font-semibold">{{ $next->title }}</span>
                        </a>
                    @endif
                </div>
            </div>

            {{-- Samping: penghitung & amalan lain (desktop) --}}
            <aside @class(['flex gap-4 max-lg:hidden', 'min-w-[280px] flex-[0_1_340px] flex-col' => ! $kitab, 'items-start *:first:w-[340px] *:last:flex-1' => $kitab, 'sticky top-24' => $panjang])>
                @if ($panjang)
                    <nav aria-label="Daftar bagian" class="flex flex-col gap-3 rounded-3xl bg-hijau-tua p-6 text-krem">
                        <span class="text-xs font-bold uppercase tracking-[0.08em] text-emas-muda">Daftar bagian</span>
                        <ol x-ref="isi" class="-mr-2 grid max-h-[50vh] grid-cols-2 gap-x-3 overflow-y-auto overscroll-contain pr-2 text-[15px]">
                            @foreach ($amalan->lines as $line)
                                <li><button type="button" x-on:click="ke({{ $loop->index }})" class="w-full rounded-lg px-2 py-1.5 text-left hover:bg-krem/10" :class="kini === {{ $loop->index }} && 'bg-krem/15 font-semibold text-emas-muda'">{{ $line->heading ?: 'Bagian '.$loop->iteration }}</button></li>
                            @endforeach
                        </ol>
                    </nav>
                    @unless ($amalan->slug === 'tawasul')
                    <section aria-label="Penghitung dzikir" class="flex flex-col items-center gap-3.5 rounded-3xl bg-hijau-tua p-6 text-center text-krem">
                        <span class="text-xs font-bold uppercase tracking-[0.08em] text-emas-muda">Penghitung dzikir</span>
                        <button type="button" x-on:click="tap()" aria-label="Tambah hitungan dzikir" class="size-40 rounded-full p-[9px]" :style="ring" style="background: #164A37">
                            <span class="flex size-full flex-col items-center justify-center gap-1 rounded-full bg-hijau-tua">
                                <span class="font-judul text-5xl leading-none" x-text="count">0</span>
                                <span class="text-[13px] text-abu-muda">klik</span>
                            </span>
                        </button>
                        <span class="text-[17px] font-semibold" x-text="done ? `Selesai, ${target}× tercapai` : `${count} dari ${target}×`">0 dari {{ $amalan->target() }}×</span>
                        <button type="button" x-on:click="reset()" class="h-11 rounded-full border border-krem/35 px-5 text-sm font-semibold hover:bg-krem/10">Ulangi hitungan</button>
                    </section>
                    @endunless
                @elseif (!$panjang && $amalan->slug !== 'tawasul')
                <section aria-label="Penghitung dzikir" class="flex flex-col items-center gap-3.5 rounded-3xl bg-hijau-tua p-6 text-center text-krem">
                    <span class="text-xs font-bold uppercase tracking-[0.08em] text-emas-muda">Penghitung dzikir</span>
                    <button type="button" x-on:click="tap()" aria-label="Tambah hitungan dzikir" class="size-40 rounded-full p-[9px]" :style="ring" style="background: #164A37">
                        <span class="flex size-full flex-col items-center justify-center gap-1 rounded-full bg-hijau-tua">
                            <span class="font-judul text-5xl leading-none" x-text="count">0</span>
                            <span class="text-[13px] text-abu-muda">klik</span>
                        </span>
                    </button>
                    <span class="text-[17px] font-semibold" x-text="done ? `Selesai, ${target}× tercapai` : `${count} dari ${target}×`">0 dari {{ $amalan->target() }}×</span>
                    <button type="button" x-on:click="reset()" class="h-11 rounded-full border border-krem/35 px-5 text-sm font-semibold hover:bg-krem/10">Ulangi hitungan</button>
                </section>
                @endif

                @if ($others->isNotEmpty())
                    <div class="flex flex-col rounded-[20px] border border-garis bg-white p-5">
                        <span class="pb-2 font-bold">Amalan lain di {{ $amalan->category->name ?? 'kategori ini' }}</span>
                        @foreach ($others as $other)
                            <a href="{{ $other->url() }}" class="border-t border-[#EFEADF] py-2.5 text-[15px] hover:text-hijau">{{ $other->title }}</a>
                        @endforeach
                        @if ($amalan->category)
                            <a href="{{ $amalan->category->url() }}" class="border-t border-[#EFEADF] pt-2.5 text-[15px] font-semibold text-hijau">Semua {{ strtolower($amalan->category->name) }} →</a>
                        @endif
                    </div>
                @endif
            </aside>

            {{-- Penunjuk bagian (HP), di atas navigasi bawah --}}
            @if ($panjang)
                <nav aria-label="Pindah bagian" class="fixed inset-x-0 bottom-[calc(4rem+env(safe-area-inset-bottom))] z-30 lg:hidden">
                    <div class="mx-auto flex max-w-md items-center gap-2 rounded-t-3xl bg-hijau-tua px-3 py-2 text-krem shadow-[0_-8px_24px_rgba(0,0,0,0.15)]">
                        <button type="button" x-on:click="ke(kini - 1)" :disabled="kini <= 0" aria-label="Bagian sebelumnya" class="flex size-12 shrink-0 items-center justify-center rounded-full hover:bg-krem/10 disabled:opacity-40">
                            @include('partials.icon', ['name' => 'chevron-left', 'class' => 'size-5', 'stroke' => 2.2])
                        </button>
                        <label class="relative flex min-w-0 flex-1 flex-col items-center leading-tight">
                            <span class="font-semibold" x-text="nama(kini)">{{ $amalan->lines->first()->heading }}</span>
                            <span class="text-xs text-abu-muda">Ketuk untuk pindah</span>
                            <select aria-label="Pilih bagian" class="absolute inset-0 size-full cursor-pointer opacity-0" :value="kini" x-on:change="ke(Number($event.target.value))">
                                @foreach ($amalan->lines as $line)
                                    <option class="text-tinta" value="{{ $loop->index }}">{{ $line->heading ?: 'Bagian '.$loop->iteration }}</option>
                                @endforeach
                            </select>
                        </label>
                        <button type="button" x-on:click="ke(kini + 1)" :disabled="kini >= {{ $amalan->lines->count() - 1 }}" aria-label="Bagian berikutnya" class="flex size-12 shrink-0 items-center justify-center rounded-full hover:bg-krem/10 disabled:opacity-40">
                            @include('partials.icon', ['name' => 'chevron-right', 'class' => 'size-5', 'stroke' => 2.2])
                        </button>
                    </div>
                </nav>
            @endif
        </section>

        {{-- Penghitung (mobile), di atas navigasi bawah --}}
        @unless ($amalan->slug === 'tawasul')
        <section aria-label="Penghitung dzikir" class="fixed inset-x-0 bottom-[calc(4rem+env(safe-area-inset-bottom))] z-30 lg:hidden">
            <div class="mx-auto flex max-w-md items-center gap-4 rounded-t-3xl bg-hijau-tua px-5 py-3 text-krem shadow-[0_-8px_24px_rgba(0,0,0,0.15)]">
                <button type="button" x-on:click="tap()" aria-label="Tambah hitungan dzikir" class="size-[76px] shrink-0 rounded-full p-1.5" :style="ring" style="background: #164A37">
                    <span class="flex size-full items-center justify-center rounded-full bg-hijau-tua font-judul text-2xl" x-text="count">0</span>
                </button>
                <div class="flex min-w-0 flex-1 flex-col gap-0.5">
                    <span class="text-[11px] font-bold uppercase tracking-[0.08em] text-emas-muda">Penghitung dzikir</span>
                    <span class="font-semibold" x-text="done ? `Selesai, ${target}×` : `${count} dari ${target}×`">0 dari {{ $amalan->target() }}×</span>
                </div>
                <button type="button" x-on:click="reset()" aria-label="Ulangi hitungan" class="flex size-11 items-center justify-center rounded-full border border-krem/35 hover:bg-krem/10">
                    @include('partials.icon', ['name' => 'refresh', 'class' => 'size-5', 'stroke' => 2])
                </button>
            </div>
        </section>
        @endunless
    </div>
</div>
@endsection
