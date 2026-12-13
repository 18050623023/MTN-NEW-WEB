<div class="mx-auto max-w-6xl px-4 pt-6 md:px-8">
    <div class="-mx-4 flex gap-2 overflow-x-auto px-4 pb-1 md:mx-0 md:flex-wrap md:px-0">
        @foreach ($navCategories as $tabCategory)
            <a href="{{ $tabCategory->url() }}" @class([
                'flex h-10 shrink-0 items-center rounded-full px-4 text-[15px]',
                'bg-hijau font-bold text-white' => $current === $tabCategory->slug,
                'border border-garis bg-white font-medium text-tinta hover:border-hijau' => $current !== $tabCategory->slug,
            ])>{{ $tabCategory->name }}</a>
        @endforeach
    </div>
</div>
