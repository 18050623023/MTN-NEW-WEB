<div x-data="volumeNormalizer()" class="mt-4">
    <div class="flex items-center gap-2">
        <svg class="size-4 text-emas-muda" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"></polygon>
            <path d="M19.07 4.93a10 10 0 0 1 0 14.14M15.54 8.46a5 5 0 0 1 0 7.07"></path>
        </svg>
        <span class="text-xs font-bold uppercase tracking-wide text-emas-muda">Volume</span>
        <div class="relative flex-1">
            <input type="range" min="0" max="1" step="0.01" x-model="currentVolume" x-on:input="setVolume($event.target.value)" 
                class="h-1.5 w-full cursor-pointer appearance-none rounded-full bg-[#285E4A] [&::-webkit-slider-thumb]:size-4 [&::-webkit-slider-thumb]:rounded-full [&::-webkit-slider-thumb]:bg-emas">
            <div class="mt-1 flex justify-between text-[10px] text-abu">
                <span x-text="formatVolume(currentVolume)"></span>
                <span x-text="track ? 'Rata: ' + formatVolume(getNormalizedVolume(track.slug)) : ''"></span>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('volumeNormalizer', () => ({
        currentVolume: 1.0,
        
        get track() {
            const player = document.querySelector('[x-data*="player"]');
            if (player) {
                return Alpine.$data(player).track;
            }
            return null;
        },
        
        getNormalizedVolume(slug) {
            if (!slug) return 1.0;
            return Alpine.store('volume').get(slug);
        },
        
        setVolume(value) {
            this.currentVolume = parseFloat(value);
            const player = document.querySelector('[x-data*="player"]');
            if (player) {
                Alpine.$data(player).setVolume(value);
            }
        },
        
        formatVolume(val) {
            return Math.round(val * 100) + '%';
        }
    }));
});
</script>
