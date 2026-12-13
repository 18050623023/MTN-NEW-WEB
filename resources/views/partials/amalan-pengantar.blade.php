@if ($amalan->intro)
    <div class="rounded-[20px] bg-pasir px-5 py-4 text-[15px] leading-relaxed text-[#4A4636] md:px-7">{!! nl2br(e($amalan->intro)) !!}</div>
@endif

@if ($audio)
    <div class="flex flex-col gap-3 rounded-[20px] bg-hijau-tua p-5 text-krem md:px-7">
        <span class="text-xs font-bold uppercase tracking-[0.08em] text-emas-muda">Dengarkan</span>
        <audio controls preload="none" src="{{ $audio }}" class="w-full"></audio>
    </div>
@endif
