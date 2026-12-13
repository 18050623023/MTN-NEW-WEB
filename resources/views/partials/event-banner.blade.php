{{--
    Banner event: gambar unggahan pengurus, atau banner batik otomatis.
    Perlu: $event. Opsional: $utuh = true (gambar tidak dipotong menjadi 16 : 9).
--}}
@if ($event->poster)
    <img src="{{ $event->posterUrl() }}" alt="{{ $event->title }}" @class(['w-full bg-pasir', 'aspect-video object-cover' => ! ($utuh ?? false)])>
@else
    <span aria-hidden="true" class="banner-event batik block w-full">
        <span class="banner-event-isi">
            <img src="{{ asset('images/logo.webp') }}" alt="">
            <span class="banner-event-majelis">{{ $site['site_name'] }}</span>
            <span @class(['banner-event-nama font-judul', 'panjang' => mb_strlen($event->title) > 45])>{{ $event->title }}</span>
            <span class="banner-event-tanggal">{{ $event->starts_at->translatedFormat('j F Y') }}</span>
        </span>
    </span>
@endif
