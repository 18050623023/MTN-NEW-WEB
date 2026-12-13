/*
 * Mushaf Al-Qur'an 604 halaman dalam bentuk kitab (laptop/komputer).
 * Tiap halaman disusun dari teks ayat, lalu besar hurufnya dipaskan otomatis.
 */
import { openBook } from './kitab.js';

const el = (tag, className, text = '') => Object.assign(document.createElement(tag), { className, textContent: text });
export const angkaArab = (n) => String(n).replace(/\d/g, (d) => '٠١٢٣٤٥٦٧٨٩'[d]);

/*
 * url    alamat data, mis. /quran-data/*.json (tanda * diganti nama file)
 * mulai  [surat, ayat] yang dibuka pertama
 */
export async function openMushaf(stage, url, mulai, onSpread) {
    const ambil = async (nama) => {
        const res = await fetch(url.replace('*', nama));
        if (!res.ok) throw new Error(`Data Al-Qur'an (${nama}) gagal diambil`);
        return res.json();
    };

    const isi = new Map();
    const isiSurat = (n) => {
        if (!isi.has(n)) isi.set(n, ambil(n).catch((error) => (isi.delete(n), Promise.reject(error))));
        return isi.get(n);
    };

    const [{ surat, halaman, juz }, [[basmalah]]] = await Promise.all([
        ambil('index'),
        isiSurat(1),
        document.fonts.load('20px "LPMQ Isep Misbah"', 'ا'),
    ]);

    // Nomor (mulai 1) dari awal terakhir yang tidak melewati ayat ini.
    const cari = (awal, s, a) => awal.findLastIndex(([x, y]) => x < s || (x === s && y <= a)) + 1;
    const halamanDari = (s, a = 1) => cari(halaman, s, a);

    function ayatDiHalaman(p) {
        const daftar = [];
        let [s, a] = halaman[p - 1];
        const akhir = halaman[p] ?? [115, 1];
        while (s < akhir[0] || (s === akhir[0] && a < akhir[1])) {
            daftar.push([s, a]);
            if (a < surat[s - 1].jumlah) a++;
            else [s, a] = [s + 1, 1];
        }
        return daftar;
    }

    async function susun(p) {
        const daftar = ayatDiHalaman(p);
        const nomorSurat = [...new Set(daftar.map(([s]) => s))];
        const teks = new Map(await Promise.all(nomorSurat.map(async (s) => [s, await isiSurat(s)])));

        const hal = el('div', 'mushaf');
        const atas = el('div', 'mushaf-atas');
        atas.append(
            el('span', '', nomorSurat.map((s) => surat[s - 1].latin).join(' · ')),
            el('span', '', `Juz ${cari(juz, ...daftar[0])}`),
        );
        const ruang = el('div', 'mushaf-isi');
        const tulisan = el('div', 'mushaf-tulisan');
        tulisan.lang = 'ar';
        tulisan.dir = 'rtl';

        let baris = null;
        for (const [s, a] of daftar) {
            if (a === 1) {
                tulisan.append(el('div', 'mushaf-surat', `سُوْرَةُ ${surat[s - 1].nama}`));
                if (s !== 1 && s !== 9) tulisan.append(el('div', 'mushaf-basmalah', basmalah));
                baris = null;
            }
            if (!baris) tulisan.append((baris = el('p', 'mushaf-baris')));
            const ayat = el('span', 'mushaf-ayat', teks.get(s)[a - 1][0]);
            ayat.dataset.ayat = `${s}:${a}`;
            // Spasi tak-terputus: nomor ayat tidak boleh pindah baris sendirian.
            ayat.append('\u00a0', el('span', 'mushaf-nomor', `۝${angkaArab(a)}`));
            baris.append(ayat, ' ');
        }

        ruang.append(tulisan);
        hal.append(atas, ruang, el('div', 'mushaf-bawah', angkaArab(p)));
        return hal;
    }

    /* Cari huruf terbesar yang masih muat di satu halaman. */
    function paskan(hal, bangku) {
        bangku.replaceChildren(hal);
        const ruang = hal.querySelector('.mushaf-isi');
        const tulisan = hal.querySelector('.mushaf-tulisan');
        let [kecil, besar] = [2, 7];
        for (let i = 0; i < 8; i++) {
            const tengah = (kecil + besar) / 2;
            hal.style.setProperty('--huruf', `${tengah}cqw`);
            if (tulisan.offsetHeight <= ruang.clientHeight) kecil = tengah;
            else besar = tengah;
        }
        // Jangan dibulatkan: selisih sekecil apa pun bisa menambah satu baris.
        hal.style.setProperty('--huruf', `${kecil}cqw`);
        return hal;
    }

    const book = await openBook(stage, {
        total: halaman.length,
        ratio: 0.68,
        start: halamanDari(...mulai),
        minWidth: 430,
        around: 215,
        onSpread,
        paint: async (p, width, signal, bangku) => {
            const hal = await susun(p);
            signal.throwIfAborted();
            return paskan(hal, bangku);
        },
    });

    return {
        ...book,
        /* Balik ke halaman yang memuat ayat ini. Mengembalikan nomor bukaannya. */
        bukaAyat(s, a = 1) {
            const spread = book.spreadOf(halamanDari(s, a));
            book.go(spread);
            return spread;
        },
        /* Isi satu bukaan: nomor halaman & semua ayatnya. */
        info(spread) {
            const [kanan, kiri] = book.pagesAt(spread);
            return { kanan, kiri, ayat: [...ayatDiHalaman(kanan), ...ayatDiHalaman(kiri)] };
        },
        surat: (s) => surat[s - 1],
        juz: (s, a) => cari(juz, s, a),
        async ayat(s, a) {
            const [arab, latin, arti] = (await isiSurat(s))[a - 1];
            return { s, a, arab, latin, arti, surat: surat[s - 1], kiri: halamanDari(s, a) % 2 === 0 };
        },
    };
}
