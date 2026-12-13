{{-- Pemutar YouTube di dalam halaman. Perlu: $id (kode video), $judul. Opsional: $otomatis = true (langsung diputar). --}}
<div class="aspect-video overflow-hidden rounded-2xl bg-black">
    <iframe src="https://www.youtube-nocookie.com/embed/{{ $id }}?rel=0&playsinline=1{{ ($otomatis ?? false) ? '&autoplay=1' : '' }}" title="{{ $judul }}" referrerpolicy="strict-origin-when-cross-origin" allow="accelerometer; autoplay; clipboard-write; encrypted-media; fullscreen; gyroscope; picture-in-picture; web-share" allowfullscreen class="size-full"></iframe>
</div>
