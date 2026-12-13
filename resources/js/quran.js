/* Al-Qur'an: daftar & pencarian surat, bacaan per ayat (HP), dan mushaf (laptop). */
import { balikLembar, hp, layarPenuh, simpan } from './bersama.js';

/* Ayat terakhir yang dibaca: { s, a, nama }. */
const TERAKHIR = 'mtn_quran_terakhir';
const alamat = (s, a = 1) => `/quran/${s}${a > 1 ? `#ayat-${a}` : ''}`;

/* Samakan ejaan ("ar rohman" = "Ar-Rahman"). Harus sama dengan Quran::kunci() di PHP. */
const kunci = (teks) => teks.toLowerCase()
    .replace(/^\s*(surat|surah|qs)\b\.?/, '')
    .replace(/[^a-z0-9]/g, '')
    .replace(/sy|sh|ts/g, 's').replace(/dz/g, 'z').replace(/dh/g, 'd').replace(/th/g, 't').replace(/kh/g, 'h').replace(/gh/g, 'g')
    .replace(/q/g, 'k').replace(/o/g, 'a').replace(/v/g, 'f')
    .replace(/([a-z])\1+/g, '$1');

document.addEventListener('alpine:init', () => {
    const { Alpine } = window;

    /* Kartu "Lanjutkan membaca". */
    Alpine.data('quranTerakhir', () => ({
        t: simpan.get(TERAKHIR, null),
        get url() {
            return alamat(this.t.s, this.t.a);
        },
    }));

    /* Daftar 114 surat & 30 juz, dengan pencarian. */
    Alpine.data('daftarSurat', () => ({
        q: '',
        tab: 'surat',

        cocok({ kunci: nama, n }) {
            const q = kunci(this.q);
            if (!q) return true;
            return /^\d+$/.test(q) ? n === q : nama.includes(q);
        },
        get kosong() {
            return this.q !== '' && ![...this.$refs.surat.children].some((item) => this.cocok(item.dataset));
        },
        /* Enter di kotak cari: buka surat pertama yang cocok. */
        bukaPertama() {
            [...this.$refs.surat.children].find((item) => this.cocok(item.dataset))?.querySelector('a').click();
        },
        /* Di laptop, surat dibuka di mushaf yang sudah tampil, tanpa pindah halaman. */
        pilih(event, s, a = 1) {
            if (hp.matches) return;
            event.preventDefault();
            this.$dispatch('buka-ayat', { s, a });
        },
    }));

    /* Bacaan per ayat (HP). */
    Alpine.data('quranBaca', (s, nama) => ({
        kini: 1,
        latin: simpan.get('mtn_latin', true),
        arti: simpan.get('mtn_arti', true),
        ukuran: simpan.get('mtn_quran_ukuran', 32),
        atur: false,
        pesan: '',

        init() {
            // Ayat yang berada di sepertiga atas layar = ayat yang sedang dibaca.
            const observer = new IntersectionObserver((entries) => entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                this.kini = Number(entry.target.dataset.ayat);
                simpan.set(TERAKHIR, { s, a: this.kini, nama });
            }), { rootMargin: '-33% 0px -66% 0px' });
            this.$root.querySelectorAll('[data-ayat]').forEach((item) => observer.observe(item));

            this.$watch('latin', (value) => simpan.set('mtn_latin', value));
            this.$watch('arti', (value) => simpan.set('mtn_arti', value));
            this.$watch('ukuran', (value) => simpan.set('mtn_quran_ukuran', value));
        },
        ubahUkuran(selisih) {
            this.ukuran = Math.min(56, Math.max(22, this.ukuran + selisih));
        },
        keAyat(a) {
            this.atur = false;
            const ayat = document.getElementById(`ayat-${a}`);
            ayat?.scrollIntoView();
            // Ulangi setelah ayat di sekitarnya selesai digambar, karena tingginya bisa berubah.
            setTimeout(() => ayat?.scrollIntoView(), 150);
        },
        kabari(pesan) {
            this.pesan = pesan;
            clearTimeout(this.waktu);
            this.waktu = setTimeout(() => (this.pesan = ''), 1800);
        },
        /* Tombol Simpan & Bagikan di tiap ayat. */
        async aksi(event) {
            const tombol = event.target.closest('[data-aksi]');
            if (!tombol) return;
            const ayat = tombol.closest('[data-ayat]');
            const a = Number(ayat.dataset.ayat);
            const isi = (nama) => ayat.querySelector(nama).textContent.trim();

            if (tombol.dataset.aksi === 'simpan') this.kabari(simpanAyat(this.$store, s, a, nama));
            else this.kabari(await bagikanAyat(s, a, nama, isi('.ayat-arab'), isi('.ayat-arti')));
        },
    }));

    /* Mushaf berbentuk kitab (laptop). `awal` = nomor surat, atau null: lanjutkan bacaan terakhir. */
    Alpine.data('quranKitab', (url, awal = null) => {
        let viewer = null;

        return {
            ...layarPenuh(),
            ...balikLembar(() => viewer),
            inline: true,
            book: true,
            status: 'idle',
            daftar: false,
            ayat: null, // ayat yang sedang ditampilkan artinya
            di: [1, 1], // posisi bacaan: [surat, ayat]
            sorot: false,

            init() {
                this.listenFull();
                const mulai = () => !hp.matches && this.load();
                hp.addEventListener('change', mulai);
                mulai();
            },
            async load() {
                if (this.status === 'loading' || this.status === 'ready') return;
                this.status = 'loading';
                try {
                    const { openMushaf } = await import('./mushaf.js');
                    const ayat = Number(location.hash.match(/^#ayat-(\d+)$/)?.[1] ?? 1);
                    const terakhir = simpan.get(TERAKHIR, null);
                    this.di = awal ? [awal, ayat] : [terakhir?.s ?? 1, terakhir?.a ?? 1];
                    this.sorot = !!awal && ayat > 1;
                    viewer = await openMushaf(this.$refs.stage, url, this.di, (spread) => this.pindah(spread));
                    this.last = viewer.last;
                    this.status = 'ready';
                } catch (error) {
                    console.error(error);
                    this.status = 'error';
                }
            },
            pindah(spread) {
                this.spread = spread;
                this.ayat = null;
                const { ayat } = viewer.info(spread);
                this.catat(...(ayat.find(([s, a]) => s === this.di[0] && a === this.di[1]) ?? ayat[0]));

                // Dibuka lewat tautan ke satu ayat: langsung tunjukkan ayatnya.
                if (this.sorot) this.tampilkan(...this.di);
                this.sorot = false;
            },
            catat(s, a) {
                this.di = [s, a];
                simpan.set(TERAKHIR, { s, a, nama: viewer.surat(s).latin });
            },
            get label() {
                if (this.status !== 'ready') return '';
                const { kanan, kiri } = viewer.info(this.spread);
                return `${viewer.surat(this.di[0]).latin} · Juz ${viewer.juz(...this.di)} · Halaman ${kanan}–${kiri}`;
            },

            /* Dari daftar surat: balik mushaf ke surat/ayat itu. */
            buka({ s, a }) {
                this.daftar = false;
                if (!viewer) return (location.href = alamat(s, a));
                if (!this.full) {
                    history.replaceState(history.state, '', alamat(s, a));
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                }
                this.di = [s, a];
                this.pindah(viewer.bukaAyat(s, a));
            },

            /* Klik ayat: tampilkan artinya. Klik tepi halaman: balik lembar. */
            async klik(event) {
                const span = event.target.closest('.mushaf-ayat');
                if (!span) return this.turnAt(event);
                await this.tampilkan(...span.dataset.ayat.split(':').map(Number));
            },
            async tampilkan(s, a) {
                this.catat(s, a);
                this.ayat = await viewer.ayat(s, a);
            },
            simpanAyat() {
                const { s, a, surat } = this.ayat;
                simpanAyat(this.$store, s, a, surat.latin);
            },
            get tersimpan() {
                return this.ayat && this.$store.saved.has(`quran-${this.ayat.s}-${this.ayat.a}`);
            },
            terpilih() {
                this.$refs.stage.querySelectorAll('.mushaf-ayat').forEach((span) => {
                    span.classList.toggle('dipilih', !!this.ayat && span.dataset.ayat === `${this.ayat.s}:${this.ayat.a}`);
                });
            },

            tutup() {
                if (this.daftar) this.daftar = false;
                else if (this.ayat) this.ayat = null;
                else this.close();
            },
            setZoom(value) {
                this.zoom = Math.min(2.5, Math.max(1, value));
                viewer?.zoom(this.zoom);
            },
            observe() {},
        };
    });
});

/* Simpan/lepas ayat di daftar "Tersimpan". Mengembalikan pesan untuk jamaah. */
function simpanAyat(store, s, a, nama) {
    const slug = `quran-${s}-${a}`;
    store.saved.toggle({ slug, title: `QS. ${nama}: ${a}`, category: "Al-Qur'an", url: alamat(s, a) });
    return store.saved.has(slug) ? `Ayat ${a} disimpan` : `Ayat ${a} dihapus dari simpanan`;
}

async function bagikanAyat(s, a, nama, arab, arti) {
    const url = location.origin + alamat(s, a);
    const text = `${arab}\n\n${arti}\n\n(QS. ${nama}: ${a})`;
    if (navigator.share) {
        await navigator.share({ text, url }).catch(() => {});
        return '';
    }
    try {
        await navigator.clipboard.writeText(`${text}\n${url}`);
        return `Ayat ${a} disalin`;
    } catch {
        return 'Gagal menyalin ayat';
    }
}
