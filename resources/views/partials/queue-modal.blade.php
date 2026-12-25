<div x-data="queueModal()" x-show="open" x-transition.opacity x-on:keydown.escape="open = false" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">
    <div class="flex max-h-[80vh] w-full max-w-lg flex-col rounded-3xl bg-white shadow-2xl">
        <div class="flex items-center justify-between border-b border-garis px-6 py-4">
            <h3 class="font-judul text-2xl text-tinta">Playlist / Queue</h3>
            <button type="button" x-on:click="open = false" class="flex size-8 items-center justify-center rounded-full hover:bg-abu/20">
                @include('partials.icon', ['name' => 'close', 'class' => 'size-5'])
            </button>
        </div>
        
        <div class="flex-1 overflow-y-auto px-6 py-4">
            <template x-if="queue.length === 0">
                <div class="flex flex-col items-center justify-center py-12 text-center">
                    <svg class="size-12 text-abu" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M11 5L6 9H2v6h4l5 4V5z"></path>
                    </svg>
                    <p class="mt-3 text-sm text-abu">Belum ada lagu di queue</p>
                    <button type="button" x-on:click="open = false" class="mt-4 rounded-full bg-hijau px-4 py-2 text-sm font-semibold text-white">Mulai Putar</button>
                </div>
            </template>
            
            <template x-for="(track, index) in queue" :key="track.slug">
                <div class="group flex items-center gap-3 rounded-xl bg-[#F8F6EF] px-4 py-3 hover:bg-mint/50" x-data="{ track, index }">
                    <span class="flex size-7 shrink-0 items-center justify-center rounded-full bg-white text-xs font-bold text-abu" x-text="index + 1"></span>
                    
                    <div class="flex-1 min-w-0">
                        <p class="font-medium text-tinta" x-text="track.title"></p>
                        <p class="text-xs text-abu" x-text="track.category_name || 'Tembang'"></p>
                    </div>
                    
                    <button type="button" x-on:click="playNow(track)" class="flex size-9 items-center justify-center rounded-full bg-hijau text-white hover:bg-hijau-tua" title="Putar sekarang">
                        @include('partials.icon', ['name' => 'play', 'class' => 'size-4'])
                    </button>
                    
                    <button type="button" x-on:click="remove(track.slug)" class="flex size-8 items-center justify-center rounded-full text-abu hover:bg-red-100 hover:text-red-500" title="Hapus dari queue">
                        @include('partials.icon', ['name' => 'close', 'class' => 'size-4'])
                    </button>
                </div>
            </template>
        </div>
        
        <div class="border-t border-garis px-6 py-4">
            <div class="flex items-center justify-between">
                <span class="text-xs text-abu" x-text="`Total: ${queue.length} lagu`"></span>
                <button type="button" x-on:click="clear()" class="text-xs font-semibold text-red-500 hover:text-red-600" x-show="queue.length > 0">Hapus Semua</button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('queueModal', () => ({
        open: false,
        
        get queue() {
            return Alpine.store('queue').items;
        },
        
        playNow(track) {
            this.open = false;
            const player = document.querySelector('[x-data*="player"]');
            if (player) {
                const playerAlpine = Alpine.$data(player);
                const index = playerAlpine.tracks.findIndex(t => t.slug === track.slug);
                if (index !== -1) {
                    playerAlpine.load(index, true);
                }
            }
        },
        
        remove(slug) {
            Alpine.store('queue').remove(slug);
        },
        
        clear() {
            Alpine.store('queue').clear();
        }
    }));
});
</script>
