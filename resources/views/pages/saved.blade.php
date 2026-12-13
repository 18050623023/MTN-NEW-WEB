@extends('layouts.app')

@section('title', 'Tersimpan')

@section('content')
<div x-data="{ tab: 'simpan' }" class="mx-auto flex max-w-3xl flex-col gap-5 px-4 pb-16 pt-6 md:px-8 md:pt-10">
    <h1 class="font-judul text-3xl md:text-[44px]">Tersimpan</h1>

    <div role="tablist" class="grid grid-cols-2 gap-1 rounded-xl bg-[#EFEADF] p-1">
        <button type="button" role="tab" x-on:click="tab = 'simpan'" :aria-selected="tab === 'simpan'" :class="tab === 'simpan' ? 'bg-white text-hijau shadow-sm' : 'text-abu'" class="h-10 rounded-[9px] text-sm font-semibold">Amalan disimpan</button>
        <button type="button" role="tab" x-on:click="tab = 'riwayat'" :aria-selected="tab === 'riwayat'" :class="tab === 'riwayat' ? 'bg-white text-hijau shadow-sm' : 'text-abu'" class="h-10 rounded-[9px] text-sm font-semibold">Riwayat</button>
    </div>

    <div x-show="tab === 'simpan'" class="flex flex-col gap-2">
        <template x-for="item in $store.saved.items" :key="item.slug">
            <div class="flex items-center gap-3 rounded-2xl border border-garis bg-white p-2 pr-3">
                <a :href="item.url" class="flex min-w-0 flex-1 items-center gap-3 rounded-xl p-1.5 hover:bg-mint/50">
                    <span class="flex size-10 shrink-0 items-center justify-center rounded-[10px] bg-mint text-hijau">
                        @include('partials.icon', ['name' => 'bookmark', 'class' => 'size-[18px]', 'stroke' => 2])
                    </span>
                    <span class="flex min-w-0 flex-col">
                        <span class="truncate font-semibold" x-text="item.title"></span>
                        <span class="text-xs text-abu" x-text="item.category"></span>
                    </span>
                </a>
                <button type="button" x-on:click="$store.saved.remove(item.slug)" :aria-label="'Hapus ' + item.title" class="flex size-10 items-center justify-center rounded-full text-abu hover:bg-pasir hover:text-tinta">
                    @include('partials.icon', ['name' => 'x', 'class' => 'size-4', 'stroke' => 2])
                </button>
            </div>
        </template>
        <p x-show="!$store.saved.items.length" class="rounded-2xl border border-dashed border-pasir-tua bg-white p-6 text-center leading-relaxed text-abu">
            Belum ada amalan yang disimpan. Tekan tombol <strong>Simpan</strong> di halaman amalan agar mudah dibuka lagi.
        </p>
    </div>

    <div x-show="tab === 'riwayat'" x-cloak class="flex flex-col gap-2">
        <template x-for="item in $store.saved.history" :key="item.slug">
            <a :href="item.url" class="flex items-center gap-3 rounded-2xl border border-garis bg-white p-3.5 hover:border-hijau">
                <span class="flex size-10 shrink-0 items-center justify-center rounded-[10px] bg-pasir text-emas-tua">
                    @include('partials.icon', ['name' => 'book', 'class' => 'size-[18px]'])
                </span>
                <span class="flex min-w-0 flex-col">
                    <span class="truncate font-semibold" x-text="item.title"></span>
                    <span class="text-xs text-abu" x-text="item.category"></span>
                </span>
            </a>
        </template>
        <p x-show="!$store.saved.history.length" class="rounded-2xl border border-dashed border-pasir-tua bg-white p-6 text-center text-abu">Belum ada riwayat bacaan.</p>
        <button type="button" x-show="$store.saved.history.length" x-on:click="$store.saved.clearHistory()" class="self-start text-sm font-semibold text-abu underline underline-offset-4 hover:text-tinta">Hapus riwayat</button>
    </div>

    <p class="rounded-2xl bg-pasir px-4 py-3.5 text-sm leading-relaxed text-[#4A4636]">Daftar ini tersimpan di HP/laptop Anda sendiri, tanpa perlu akun. Amalan yang pernah dibuka juga tetap bisa dibaca saat tidak ada sinyal.</p>
</div>
@endsection
