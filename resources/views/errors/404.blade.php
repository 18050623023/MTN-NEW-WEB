@extends('layouts.app')

@section('title', 'Halaman tidak ditemukan')

@section('content')
    <section class="mx-auto flex max-w-2xl flex-col items-center gap-5 px-4 py-20 text-center md:py-28">
        <div class="pola-bintang size-28 opacity-80"></div>
        <h1 class="font-judul text-3xl md:text-4xl">Halaman tidak ditemukan</h1>
        <p class="leading-relaxed text-abu">Mungkin amalan ini sudah dipindah. Silakan cari lewat kotak pencarian, atau kembali ke beranda.</p>
        <div class="flex flex-wrap justify-center gap-2">
            <a href="{{ route('search') }}" class="flex h-12 items-center rounded-full bg-hijau px-5 font-semibold text-white hover:bg-hijau-tua">Cari amalan</a>
            <a href="{{ route('home') }}" class="flex h-12 items-center rounded-full border border-garis bg-white px-5 font-semibold hover:border-hijau">Ke beranda</a>
        </div>
    </section>
@endsection
