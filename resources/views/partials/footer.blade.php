<footer class="batik bg-hijau-tua text-krem hp:-mt-16 laptop:mt-4" style="--batik-kuat: .09">
    {{-- HP: tanpa alamat panjang (alamatnya ada di halaman Tentang). --}}
    <div class="px-4 pt-5 max-lg:pb-[calc(4rem+env(safe-area-inset-bottom))] laptop:hidden">
        <div class="mx-auto max-w-2xl">
            <div class="grid gap-2.5 sm:grid-cols-2">
                @foreach ($footerLocations as $footerLocation)
                    <a href="{{ $footerLocation->mapsLink() }}" target="_blank" rel="noopener" class="flex items-center gap-3 py-1.5">
                        <span class="flex shrink-0 items-center justify-center text-emas-muda">
                            @include('partials.icon', ['name' => 'pin', 'class' => 'size-[18px]', 'stroke' => 1.8])
                        </span>
                        <span class="flex min-w-0 flex-1 flex-col">
                            <span class="text-sm font-bold leading-snug max-[359px]:text-[13px]">{{ $footerLocation->name }}</span>
                            <span class="text-xs text-krem/90">Buka di peta</span>
                        </span>
                        @include('partials.icon', ['name' => 'chevron-right', 'class' => 'size-4 shrink-0 text-emas-muda', 'stroke' => 2])
                    </a>
                @endforeach
            </div>

            <div class="mt-4 flex items-center justify-between gap-3">
                <span class="text-sm font-normal text-emas-muda">Ikuti kami</span>
                <div class="flex gap-2.5">
                    @foreach (['telegram' => 'Telegram', 'facebook' => 'Facebook', 'instagram' => 'Instagram', 'youtube' => 'YouTube'] as $network => $label)
                        @if (filled($site[$network.'_url'] ?? null))
                            <a href="{{ $site[$network.'_url'] }}" target="_blank" rel="noopener" aria-label="{{ $label }}" class="flex size-10 items-center justify-center rounded-full border border-krem/25 text-krem hover:border-emas-muda hover:text-emas-muda">
                                @include('partials.icon', ['name' => $network, 'class' => 'size-[18px]', 'stroke' => 2])
                            </a>
                        @endif
                    @endforeach
                </div>
            </div>

            <div class="mt-4 flex flex-col gap-1 border-t border-krem/15 py-3 text-center text-xs text-abu-muda">
                <span>© {{ now()->year }} {{ $site['site_name'] }}</span>
                @if (filled($site['developer_credit']))
                    <span>{{ $site['developer_credit'] }}</span>
                @endif
            </div>
        </div>
    </div>

    {{-- Laptop --}}
    <div class="hp:hidden">
        <div class="mx-auto flex max-w-6xl flex-wrap gap-x-5 gap-y-6 px-4 pb-6 pt-8 md:gap-x-10 md:px-8">
            <div class="flex min-w-0 flex-[1_1_220px] flex-col gap-2">
                <div class="flex items-center gap-3">
                    <span class="flex size-10 shrink-0 items-center justify-center rounded-lg bg-krem p-1">
                        <img src="{{ asset('images/logo.webp') }}" alt="" width="40" height="35" class="h-7 w-auto">
                    </span>
                    <span class="font-judul text-lg leading-tight">{{ $site['site_name'] }}</span>
                </div>
                <p class="text-[13px] leading-relaxed text-abu-muda">{{ $site['footer_text'] }}</p>
            </div>

            @foreach ($footerLocations as $footerLocation)
                <div class="flex min-w-0 flex-[1_1_150px] flex-col gap-1.5">
                    <span class="text-sm font-bold text-emas-muda">{{ $footerLocation->name }}</span>
                    <span class="text-[13px] leading-relaxed text-abu-muda">{{ $footerLocation->address }}</span>
                    <a href="{{ $footerLocation->mapsLink() }}" target="_blank" rel="noopener" class="text-[13px] font-semibold text-krem underline decoration-emas/60 underline-offset-4 hover:text-emas-muda">Buka di peta</a>
                </div>
            @endforeach

            <div class="flex flex-none flex-col gap-2">
                <span class="text-sm font-normal text-emas-muda">Ikuti kami</span>
                <div class="flex gap-2.5">
                    @foreach (['telegram' => 'Telegram', 'facebook' => 'Facebook', 'instagram' => 'Instagram', 'youtube' => 'YouTube'] as $network => $label)
                        @if (filled($site[$network.'_url'] ?? null))
                            <a href="{{ $site[$network.'_url'] }}" target="_blank" rel="noopener" aria-label="{{ $label }}" class="flex size-10 items-center justify-center rounded-full border border-krem/25 text-krem hover:border-emas-muda hover:text-emas-muda">
                                @include('partials.icon', ['name' => $network, 'class' => 'size-[18px]', 'stroke' => 2])
                            </a>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>
        <div class="mx-auto flex max-w-6xl flex-wrap justify-between gap-3 border-t border-krem/15 px-4 pt-4 text-[13px] text-abu-muda md:px-8 lg:pb-5">
            <span>© {{ now()->year }} {{ $site['site_name'] }}</span>
            @if (filled($site['developer_credit']))
                <span>{{ $site['developer_credit'] }}</span>
            @endif
        </div>
    </div>
</footer>
