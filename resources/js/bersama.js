/* Alat kecil yang dipakai bersama oleh app.js dan quran.js. */

/* Penyimpanan di HP jamaah (aman bila localStorage tidak tersedia). */
export const simpan = {
    get(key, fallback) {
        try {
            const raw = localStorage.getItem(key);
            return raw === null ? fallback : JSON.parse(raw);
        } catch {
            return fallback;
        }
    },
    set(key, value) {
        try {
            localStorage.setItem(key, JSON.stringify(value));
        } catch {
            /* abaikan */
        }
    },
};

/* Dibuka dari HP/tablet? Harus sama dengan varian `hp` di resources/css/app.css. */
export const hp = window.matchMedia('(max-width: 1023px), (pointer: coarse)');

/*
 * Bagian komponen Alpine: layar penuh seperti aplikasi. Tombol Kembali dan Esc
 * menutupnya. Komponen pemakai menyediakan: book, inline, setZoom(), observe().
 */
export function layarPenuh() {
    let closing = false;

    return {
        full: false,

        listenFull() {
            // Sisa status "layar penuh" bila halaman dimuat ulang.
            if (history.state?.penuh) history.replaceState(null, '');

            // Tombol Kembali menutup layar penuh, bukan keluar dari halaman.
            window.addEventListener('popstate', () => this.full && this.hide());
            document.addEventListener('fullscreenchange', () => {
                if (this.book && !document.fullscreenElement) this.close();
            });
        },
        show() {
            // Jaga tinggi halaman agar posisi gulir tidak melompat saat kembali.
            if (this.inline) this.$root.style.minHeight = `${this.$root.offsetHeight}px`;
            this.full = true;
            history.pushState({ penuh: true }, '');
            document.documentElement.style.overflow = 'hidden';
            if (this.book) document.documentElement.requestFullscreen?.().catch(() => {});
        },
        close() {
            if (!this.full || closing) return;
            closing = true;
            history.back();
        },
        hide() {
            closing = false;
            this.full = false;
            this.setZoom(1);
            document.documentElement.style.overflow = '';
            if (document.fullscreenElement) document.exitFullscreen();
            this.$nextTick(() => {
                this.$root.style.minHeight = '';
                this.observe();
            });
        },
    };
}

/* Bagian komponen Alpine: membalik lembar kitab. +1 = lanjut, -1 = kembali. */
export const balikLembar = (viewer) => ({
    spread: 1,
    last: 1,
    zoom: 1,

    turn(step) {
        viewer()?.turn?.(step);
    },
    goTo(spread) {
        viewer()?.go?.(spread);
    },
    turnAt(event) {
        const box = event.currentTarget.getBoundingClientRect();
        this.turn(event.clientX < box.left + box.width / 2 ? 1 : -1);
    },
    turnKey(event, step) {
        if (!this.book || !(this.inline || this.full)) return;
        if (event.altKey || event.ctrlKey || event.metaKey || event.target.closest?.('input, textarea, select, audio')) return;
        this.turn(step);
    },
});
