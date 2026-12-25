import Alpine from 'alpinejs';
import { balikLembar, hp, layarPenuh, simpan } from './bersama.js';
import './quran.js';
import './reminder.js';

// Dark mode store
Alpine.store('darkMode', {
    enabled: simpan.get('mtn_dark_mode', false),
    toggle() {
        this.enabled = !this.enabled;
        simpan.set('mtn_dark_mode', this.enabled);
        document.documentElement.classList.toggle('dark', this.enabled);
    },
    init() {
        document.documentElement.classList.toggle('dark', this.enabled);
    }
});

// Queue store (local only)
Alpine.store('queue', {
    items: simpan.get('mtn_queue', []),
    i: 0,

    add(track) {
        if (!this.items.some(t => t.slug === track.slug)) {
            this.items.push(track);
            simpan.set('mtn_queue', this.items);
        }
    },
    remove(slug) {
        this.items = this.items.filter(t => t.slug !== slug);
        if (this.i >= this.items.length) this.i = Math.max(0, this.items.length - 1);
        simpan.set('mtn_queue', this.items);
    },
    move(from, to) {
        if (from === to) return;
        const [removed] = this.items.splice(from, 1);
        this.items.splice(to, 0, removed);
        simpan.set('mtn_queue', this.items);
    },
    clear() {
        this.items = [];
        this.i = 0;
        simpan.set('mtn_queue', []);
    },
    current() {
        return this.items[this.i] || null;
    },
    next() {
        if (this.i < this.items.length - 1) {
            this.i++;
        } else {
            this.i = 0; // loop back
        }
        simpan.set('mtn_queue_items_i', this.i);
        return this.items[this.i];
    },
    prev() {
        if (this.i > 0) {
            this.i--;
        } else {
            this.i = this.items.length - 1;
        }
        simpan.set('mtn_queue_items_i', this.i);
        return this.items[this.i];
    },
    load(index, autoplay = true) {
        this.i = index;
        simpan.set('mtn_queue_items_i', this.i);
        return this.items[index];
    }
});

// Volume normalization store (per-track)
Alpine.store('volume', {
    defaults: 1.0,
    tracks: simpan.get('mtn_volume_tracks', {}),

    set(slug, value) {
        this.tracks[slug] = value;
        simpan.set('mtn_volume_tracks', this.tracks);
    },

    get(slug) {
        return this.tracks[slug] ?? this.defaults;
    }
});

window.Alpine = Alpine;

document.addEventListener('alpine:init', () => {
    /* Amalan tersimpan & riwayat bacaan. */
    Alpine.store('saved', {
        items: simpan.get('mtn_tersimpan', []),
        history: simpan.get('mtn_riwayat', []),

        has(slug) {
            return this.items.some((i) => i.slug === slug);
        },
        toggle(item) {
            this.items = this.has(item.slug)
                ? this.items.filter((i) => i.slug !== item.slug)
                : [item, ...this.items];
            simpan.set('mtn_tersimpan', this.items);
        },
        remove(slug) {
            this.items = this.items.filter((i) => i.slug !== slug);
            simpan.set('mtn_tersimpan', this.items);
        },
        visit(item) {
            this.history = [{ ...item, at: Date.now() }, ...this.history.filter((i) => i.slug !== item.slug)].slice(0, 20);
            simpan.set('mtn_riwayat', this.history);
        },
        clearHistory() {
            this.history = [];
            simpan.set('mtn_riwayat', []);
        },
    });

    /* Pengaturan tampilan bacaan: latin, arti, ukuran huruf Arab. */
    Alpine.data('reader', (dua = false) => ({
        tampil: dua ? simpan.get('mtn_tampil', 'kitab') : 'teks', // laptop: kitab atau teks
        latin: simpan.get('mtn_latin', true),
        arti: simpan.get('mtn_arti', true),
        size: simpan.get('mtn_ukuran', 32),

        pilihTampilan(tampil) {
            this.tampil = tampil;
            simpan.set('mtn_tampil', tampil);
        },
        toggleLatin() {
            this.latin = !this.latin;
            simpan.set('mtn_latin', this.latin);
        },
        toggleArti() {
            this.arti = !this.arti;
            simpan.set('mtn_arti', this.arti);
        },
        bigger() {
            this.size = Math.min(56, this.size + 4);
            simpan.set('mtn_ukuran', this.size);
        },
        smaller() {
            this.size = Math.max(22, this.size - 4);
            simpan.set('mtn_ukuran', this.size);
        },
    }));

    /* Bacaan panjang yang terbagi-bagi (mis. Jausyan Kabir): penunjuk & pengingat bagian. */
    Alpine.data('bagian', (slug) => ({
        kini: 0,
        lanjut: 0, // bagian terakhir yang dibaca sebelumnya

        init() {
            const kunci = `mtn_bagian_${slug}`;
            const daftar = this.daftar();
            this.lanjut = Math.min(simpan.get(kunci, 0), daftar.length - 1);

            // Bagian yang berada di sepertiga atas layar = yang sedang dibaca.
            const observer = new IntersectionObserver((entries) => entries.forEach(({ isIntersecting, target }) => {
                if (!isIntersecting) return;
                this.kini = daftar.indexOf(target);
                if (this.kini > 0) simpan.set(kunci, this.kini < daftar.length - 1 ? this.kini : 0);
            }), { rootMargin: '-33% 0px -66% 0px' });
            daftar.forEach((item) => observer.observe(item));

            // Daftar di samping (laptop) ikut bergeser ke bagian yang sedang dibaca.
            this.$watch('kini', (i) => {
                const isi = this.$refs.isi;
                const butir = isi?.children[i];
                if (butir) isi.scrollTop += butir.getBoundingClientRect().top - isi.getBoundingClientRect().top - isi.clientHeight / 2;
            });
        },
        daftar() {
            return [...this.$root.querySelectorAll('[data-bagian]')];
        },
        nama(i) {
            return this.daftar()[i]?.dataset.bagian ?? '';
        },
        ke(i) {
            this.lanjut = 0;
            this.$nextTick(() => this.daftar()[i]?.scrollIntoView());
        },
    }));

    /* Pembaca PDF di dalam halaman: gulir di HP/tablet, berbentuk kitab di laptop. */
    Alpine.data('pdfReader', (url, inline = false) => {
        // Di luar data Alpine, karena objek PDF.js tidak boleh dibungkus proxy.
        let doc = null;
        let viewer = null;
        let pinch = null;

        return {
            ...layarPenuh(),
            ...balikLembar(() => viewer),
            inline: inline === 'laptop' ? !hp.matches : inline,
            book: !hp.matches,
            status: 'idle',
            page: 1,
            total: 0,

            get maxZoom() {
                return this.book ? 2.5 : 4;
            },
            get label() {
                const pages = this.book ? this.status === 'ready' && viewer.pagesAt(this.spread) : [this.page];
                return pages?.length ? `Halaman ${pages.join('–')} dari ${this.total}` : `${this.total} halaman`;
            },

            init() {
                this.listenFull();
                hp.addEventListener('change', () => this.switchMode());

                this.listenPinch();
                if (this.inline) this.load();
            },

            async load() {
                if (this.status === 'loading' || this.status === 'ready') return;
                this.status = 'loading';
                const book = this.book;
                try {
                    const { loadPdf, openPdfBook, openScroll } = await import('./pdf.js');
                    doc ??= await loadPdf(url);
                    this.total = doc.numPages;

                    const opened = book
                        ? await openPdfBook(doc, this.$refs.stage, (spread) => (this.spread = spread))
                        : await openScroll(doc, this.$refs.pages, (page) => (this.page = page));
                    if (book !== this.book) return opened.destroy();

                    viewer = opened;
                    this.last = viewer.last ?? 1;
                    this.status = 'ready';
                    this.$nextTick(() => this.observe());
                } catch (error) {
                    console.error(error);
                    if (book === this.book) this.status = 'error';
                }
            },
            /* Jendela diperkecil/diperbesar melewati batas HP <-> laptop. */
            switchMode() {
                this.book = !hp.matches;
                if (inline === 'laptop') this.inline = this.book;
                this.spread = this.page = this.zoom = 1;
                viewer?.destroy();
                viewer = null;
                if (this.status === 'idle' && !this.inline) return;
                this.status = 'idle';
                this.$nextTick(() => this.load());
            },
            observe() {
                viewer?.observe?.(this.full ? this.$refs.scroller : null);
            },

            open(page = 1) {
                if (this.full) return;
                this.show();
                this.$nextTick(() => {
                    this.load();
                    this.observe();
                    if (this.book) return;
                    viewer?.goTo(page);
                    this.$refs.scroller.focus({ preventScroll: true });
                });
            },
            tapPage(event) {
                if (this.full) return;
                this.open(Number(event.target.closest('.pdf-hal')?.dataset.page || 1));
            },

            /* Perbesar/perkecil dengan titik (x, y) di layar tetap di tempatnya. */
            setZoom(value, x = null, y = null, redraw = true) {
                if (this.book) {
                    this.zoom = Math.min(this.maxZoom, Math.max(1, value));
                    viewer?.zoom(this.zoom);
                    return;
                }
                const s = this.$refs.scroller;
                const rect = s.getBoundingClientRect();
                const dx = x === null ? s.clientWidth / 2 : x - rect.left;
                const dy = y === null ? s.clientHeight / 2 : y - rect.top;
                const left = (s.scrollLeft + dx) / s.scrollWidth;
                const top = (s.scrollTop + dy) / s.scrollHeight;

                this.zoom = Math.min(this.maxZoom, Math.max(1, value));
                this.$refs.pages.style.setProperty('--zoom', this.zoom);

                s.scrollLeft = left * s.scrollWidth - dx;
                s.scrollTop = top * s.scrollHeight - dy;
                if (redraw) viewer?.redraw();
            },
            /* Cubit dua jari untuk memperbesar, saat layar penuh. */
            listenPinch() {
                const s = this.$refs.scroller;
                const gap = ([a, b]) => Math.hypot(a.clientX - b.clientX, a.clientY - b.clientY);

                s.addEventListener('touchstart', ({ touches }) => {
                    pinch = this.full && touches.length === 2 ? { gap: gap(touches), zoom: this.zoom } : null;
                }, { passive: true });
                s.addEventListener('touchmove', (event) => {
                    if (!pinch || event.touches.length !== 2) return;
                    if (event.cancelable) event.preventDefault();
                    const [a, b] = event.touches;
                    this.setZoom(pinch.zoom * (gap(event.touches) / pinch.gap), (a.clientX + b.clientX) / 2, (a.clientY + b.clientY) / 2, false);
                }, { passive: false });
                const end = () => {
                    if (!pinch) return;
                    pinch = null;
                    viewer?.redraw();
                };
                s.addEventListener('touchend', end);
                s.addEventListener('touchcancel', end);
            },
        };
    });

    /* Galeri foto event: foto dibuka sebesar layar, digeser, ditutup dengan tombol Kembali atau Esc. */
    Alpine.data('galeri', (foto) => {
        let sentuhan = null; // posisi jari saat mulai menggeser

        return {
            ...layarPenuh(),
            book: false,
            inline: false,
            foto,
            i: 0,

            init() {
                this.listenFull();
            },
            setZoom() {},
            observe() {},
            buka(i) {
                this.i = i;
                this.show();
            },
            geser(langkah) {
                if (this.full) this.i = (this.i + langkah + this.foto.length) % this.foto.length;
            },
            sentuh({ touches }) {
                sentuhan = touches.length === 1 ? touches[0].clientX : null;
            },
            lepas({ changedTouches }) {
                if (sentuhan === null) return;
                const jarak = changedTouches[0].clientX - sentuhan;
                sentuhan = null;
                if (Math.abs(jarak) > 40) this.geser(jarak < 0 ? 1 : -1);
            },
        };
    });

    /* Penghitung dzikir (tasbih digital). */
    Alpine.data('counter', (target = 33) => ({
        count: 0,
        target,

        get done() {
            return this.count >= this.target;
        },
        get ring() {
            const deg = Math.min(1, this.count / this.target) * 360;
            return `background: conic-gradient(#C9A227 ${deg}deg, #164A37 0deg)`;
        },
        tap() {
            this.count++;
            if (navigator.vibrate) {
                navigator.vibrate(this.count === this.target ? [80, 60, 80] : 12);
            }
        },
        reset() {
            this.count = 0;
        },
    }));

    /* Pemutar tembang dzikir dengan daftar putar. */
    Alpine.data('player', (tracks = [], start = 0) => ({
        tracks,
        i: start,
        playing: false,
        current: 0,
        duration: 0,
        loading: false,
        autoplayMode: 'sequential', // 'sequential' | 'shuffle' | 'repeat-one'
        counter: 0,
        target: 33,

        get track() {
            return this.tracks[this.i] || null;
        },
        get pct() {
            return this.duration ? (this.current / this.duration) * 100 : 0;
        },
        init() {
            const a = this.$refs.audio;
            a.addEventListener('timeupdate', () => {
                this.current = a.currentTime;
                this.duration = a.duration || 0;
            });
            a.addEventListener('loadedmetadata', () => (this.duration = a.duration || 0));
            a.addEventListener('play', () => (this.playing = true));
            a.addEventListener('pause', () => (this.playing = false));
            a.addEventListener('waiting', () => (this.loading = true));
            a.addEventListener('playing', () => (this.loading = false));
            a.addEventListener('ended', () => this.onEnded());
            if (this.track) a.src = this.track.src;
            this.initCounter();
            // Set volume dari store
            const vol = this.getVolume();
            a.volume = vol;
        },
        onEnded() {
            if (this.autoplayMode === 'repeat-one') {
                this.$refs.audio.play().catch(() => {});
            } else {
                this.next(true);
            }
        },
        load(index, autoplay = true) {
            if (!this.tracks[index]) return;
            this.i = index;
            this.current = 0;
            this.duration = 0;
            const a = this.$refs.audio;
            a.src = this.track.src;
            // Set volume dari store per track
            const vol = this.getVolume();
            a.volume = vol;
            if (autoplay) a.play().catch(() => {});
            this.initCounter();
        },
        pick(index) {
            index === this.i ? this.toggle() : this.load(index);
        },
        toggle() {
            const a = this.$refs.audio;
            if (!a.src && this.track) a.src = this.track.src;
            a.paused ? a.play().catch(() => {}) : a.pause();
        },
        next(auto = false) {
            if (this.autoplayMode === 'shuffle') {
                // Random next track, exclude current
                const nextIndex = this.randomNext();
                this.load(nextIndex);
            } else {
                // Sequential
                if (this.i < this.tracks.length - 1) this.load(this.i + 1);
                else if (!auto) this.load(0);
            }
        },
        prev() {
            if (this.autoplayMode === 'shuffle') {
                const prevIndex = this.randomPrev();
                this.load(prevIndex);
            } else {
                this.load(this.i > 0 ? this.i - 1 : this.tracks.length - 1);
            }
        },
        randomNext() {
            if (this.tracks.length <= 1) return this.i;
            let idx;
            do {
                idx = Math.floor(Math.random() * this.tracks.length);
            } while (idx === this.i);
            return idx;
        },
        randomPrev() {
            if (this.tracks.length <= 1) return this.i;
            let idx;
            do {
                idx = Math.floor(Math.random() * this.tracks.length);
            } while (idx === this.i);
            return idx;
        },
        setMode(mode) {
            this.autoplayMode = mode;
        },
        seek(event) {
            if (!this.duration) return;
            const rect = event.currentTarget.getBoundingClientRect();
            this.$refs.audio.currentTime = ((event.clientX - rect.left) / rect.width) * this.duration;
        },
        // Volume control dengan normalization per track
        getVolume() {
            const track = this.track;
            if (!track) return 1.0;
            const savedVolume = Alpine.store('volume').get(track.slug);
            return savedVolume;
        },
        setVolume(value) {
            const track = this.track;
            if (!track) return;
            Alpine.store('volume').set(track.slug, value);
            this.$refs.audio.volume = value;
        },
        // Counter putaran per sesi
        initCounter() {
            const key = `mtn_counter_${this.track?.slug || 'unknown'}`;
            this.counter = simpan.get(key, 0);
            this.target = 33; // default, bisa disesuaikan
        },
        incrementCounter() {
            this.counter++;
            simpan.set(`mtn_counter_${this.track?.slug || 'unknown'}`, this.counter);
            if (navigator.vibrate) {
                navigator.vibrate(this.counter >= this.target ? [80, 60, 80] : 12);
            }
        },
        resetCounter() {
            this.counter = 0;
            simpan.set(`mtn_counter_${this.track?.slug || 'unknown'}`, 0);
        },
        // Download audio (open in same tab)
        downloadTrack() {
            if (!this.track || !this.track.id) return;
            window.location.href = `/download/audio/${this.track.id}`;
        },
        showQueueModal() {
            const modal = document.querySelector('[x-data="queueModal"]');
            if (modal) {
                Alpine.$data(modal).open = true;
            }
        },
        // Queue
        addToQueue() {
            if (this.track) {
                Alpine.store('queue').add(this.track);
            }
        },
        removeFromQueue(slug) {
            Alpine.store('queue').remove(slug);
        },
        get queueCount() {
            return Alpine.store('queue').items.length;
        },
        fmt(seconds) {
            if (!seconds || !isFinite(seconds)) return '0:00';
            const m = Math.floor(seconds / 60);
            return `${m}:${String(Math.floor(seconds % 60)).padStart(2, '0')}`;
        },
    }));

    /* Reminder Dzikir Pagi & Petang */
    Alpine.data('reminder', () => ({
        enabled: localStorage.getItem('mtn_reminder_enabled') === 'true',
        schedules: [
            { name: 'Pagi', start: 5, startMin: 0, end: 6, endMin: 0 },
            { name: 'Petang', start: 15, startMin: 30, end: 16, endMin: 0 },
        ],
        checkInterval: null,
        
        async init() {
            console.log('Reminder init, enabled:', this.enabled);
            if (this.enabled) {
                this.start();
            }
        },
        
        start() {
            if (this.checkInterval) return;
            console.log('Reminder started');
            this.checkInterval = setInterval(() => this.check(), 60000);
            this.check();
        },
        
        stop() {
            if (this.checkInterval) {
                clearInterval(this.checkInterval);
                this.checkInterval = null;
            }
            console.log('Reminder stopped');
        },
        
        check() {
            const now = new Date();
            const hours = now.getHours();
            const minutes = now.getMinutes();
            
            for (const schedule of this.schedules) {
                const startTime = schedule.start * 60 + schedule.startMin;
                const endTime = schedule.end * 60 + schedule.endMin;
                const currentTime = hours * 60 + minutes;
                
                if (currentTime >= startTime && currentTime < endTime) {
                    this.notify(schedule);
                }
            }
        },
        
        notify(schedule) {
            console.log('Notify:', schedule.name);
            if ('Notification' in window && Notification.permission === 'granted') {
                new Notification(`Saatnya Dzikir ${schedule.name}`, {
                    body: `Waktu dzikir ${schedule.name} telah tiba. Mari amalkan dengan khusyu'`,
                    icon: '/images/logo.webp',
                    tag: `dzikir-${schedule.name}`,
                    requireInteraction: true,
                });
            }
            
            if (navigator.vibrate) {
                navigator.vibrate([200, 100, 200, 100, 200]);
            }
        },
        
        async toggle() {
            console.log('Toggle called, enabled before:', this.enabled);
            
            this.enabled = !this.enabled;
            localStorage.setItem('mtn_reminder_enabled', this.enabled);
            console.log('Toggle enabled after:', this.enabled);
            
            if (this.enabled) {
                this.start();
            } else {
                this.stop();
            }
        },
    }));
});

/* Tombol Bagikan: pakai Web Share API atau copy ke clipboard. */
Alpine.data('share', (title, url) => ({
    copied: false,

    async run() {
        if (navigator.share) {
            try {
                await navigator.share({ title, url });
                return;
            } catch {
                // Fallback ke clipboard
            }
        }
        try {
            await navigator.clipboard.writeText(`${title}\n${url}`);
            this.copied = true;
            setTimeout(() => (this.copied = false), 2000);
        } catch {
            alert('Gagal membagikan. Coba salin manual.');
        }
    },
}));

Alpine.start();

/* Titik merah di menu Event & Live saat majelis sedang siaran langsung. */
fetch('/live/status')
    .then((jawab) => jawab.json())
    .then(({ live }) => document.querySelectorAll('[data-titik-live]').forEach((titik) => (titik.hidden = !live)))
    .catch(() => {});

/* Simpan halaman yang pernah dibuka agar tetap bisa dibaca tanpa sinyal. */
if ('serviceWorker' in navigator && (location.protocol === 'https:' || location.hostname === '127.0.0.1' || location.hostname === 'localhost')) {
    window.addEventListener('load', () => navigator.serviceWorker.register('/sw.js').catch(() => {}));
}
