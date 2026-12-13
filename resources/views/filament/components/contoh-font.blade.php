{{-- Contoh tampilan font di Pengaturan situs. Gaya ditulis langsung karena CSS panel admin terpisah dari CSS situs. --}}
@php
    $judul = "font-family:'{$font['font_judul']}',serif; font-weight:{$font['font_judul_tebal']};";
@endphp
<div style="border-radius:16px; overflow:hidden; border:1px solid #E6E0D2; background:#FAF7F0; color:#1C2A24; font-family:'{{ $font['font_isi'] }}',sans-serif;">
    <link rel="stylesheet" href="{{ \App\Support\Huruf::url($font) }}" wire:key="contoh-{{ md5(implode('|', $font)) }}">
    <div style="background:#0B3D2C; color:#FAF7F0; padding:20px 24px;">
        @if (\App\Support\Huruf::pakaiAsli($font, $hias))
            <img src="{{ \App\Models\Setting::gambar('images/himpunan.svg') }}" alt="{{ $hias }}" style="width:min(100%,300px); margin-bottom:10px">
        @else
            <div style="color:#37c8c8; font-family:'{{ \App\Support\Huruf::fontHias($font) }}',cursive; font-size:34px; line-height:1.3;">{{ $hias }}</div>
        @endif
        <div style="{{ $judul }} font-size:26px; line-height:1.2;">{{ $nama }}</div>
    </div>
    <div style="display:flex; flex-direction:column; gap:12px; padding:20px 24px;">
        <div style="{{ $judul }} font-size:22px; line-height:1.25;">{{ $judulContoh }}</div>
        <div style="font-size:15px; line-height:1.6;">Amalan ini dibaca setelah shalat Subuh dan Maghrib, dengan istikomah dan hati yang hadir. <b style="font-weight:600;">Mulai membaca</b></div>
        <div lang="ar" dir="rtl" style="font-family:'{{ $font['font_arab'] }}','Amiri',serif; font-size:30px; line-height:2; text-align:right;">بِسْمِ اللهِ الرَّحْمٰنِ الرَّحِيْمِ، اَلْحَمْدُ لِلّٰهِ رَبِّ الْعَالَمِيْنَ</div>
    </div>
</div>
