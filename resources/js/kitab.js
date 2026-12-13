/*
 * Tampilan kitab (laptop/komputer): dua halaman berdampingan, dibalik dari
 * kanan ke kiri seperti kitab Arab, lengkap dengan sampul yang terbuka sendiri.
 * Dipakai untuk PDF (pdf.js) dan mushaf Al-Qur'an (mushaf.js).
 */
const FLIP_MS = 850;
const EASING = 'cubic-bezier(.45, .05, .25, 1)';

/* Jarak kitab ke tepi "meja", sama dengan padding .kitab-meja di kitab.css. */
const GUTTER_X = 112;
const GUTTER_Y_FULL = 24;

const div = (className) => Object.assign(document.createElement('div'), { className });

/*
 * Banyak PC mematikan animasi Windows demi kecepatan. Balikan lembar adalah
 * inti tampilan ini, jadi di sana tetap ada, hanya dibuat jauh lebih singkat.
 */
const pace = () => (window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 0.55 : 1);

/*
 * total      jumlah halaman
 * ratio      lebar : tinggi satu halaman
 * withTitle  halaman 1 ditemani halaman judul di kanannya
 * start      nomor halaman yang dibuka pertama
 * minWidth   lebar halaman terkecil (px) agar huruf tetap terbaca
 * around     tinggi (px) bagian layar di luar kitab: kepala halaman, bilah bawah, dll.
 * paint      (nomor, lebar, signal, bangku) => elemen isi halaman.
 *            "bangku" = tempat tersembunyi seukuran halaman, untuk mengukur tulisan.
 */
export async function openBook(stage, { total, ratio, withTitle = false, start = 1, minWidth = 380, around = 310, paint, onSpread }) {
    const book = stage.querySelector('.kitab');
    const left = book.querySelector('.kitab-sisi.kiri');
    const right = book.querySelector('.kitab-sisi.kanan');
    const spare = book.querySelector('.kitab-simpanan');
    const [cover, title, ending] = ['sampul', 'judul', 'penutup'].map((name) => book.querySelector(`[data-lembar="${name}"]`));
    const bench = div('kitab-ukur');
    book.append(bench);

    // Susunan lembar, berpasangan [kanan, kiri]. Bukaan ke-0 = kitab tertutup.
    const order = [null, cover];
    if (withTitle) order.push(title);
    for (let n = 1; n <= total; n++) order.push(n);
    if (order.length % 2) order.push(ending);
    const last = order.length / 2 - 1;
    const spreadOf = (page) => Math.floor(order.indexOf(page) / 2);
    const first = spreadOf(start);

    const pages = new Map();
    const pageOf = (n) => {
        if (!pages.has(n)) pages.set(n, { el: div('kitab-hal'), width: 0, work: null });
        return pages.get(n);
    };
    const sheet = (i) => (typeof order[i] === 'number' ? pageOf(order[i]).el : order[i] ?? null);
    const pagesAt = (k) => [order[2 * k], order[2 * k + 1]].filter((x) => typeof x === 'number');
    const place = (side, el) => side.replaceChildren(...(el ? [el] : []));

    let current = 0;
    let leaf = null;
    let flip = null;
    let zoom = 1;
    let pageWidth = 0;
    let alive = true;

    async function draw(n) {
        const p = pageOf(n);
        const width = pageWidth;
        if (!width || p.width === width) return;
        p.width = width;
        p.work?.abort();
        const work = new AbortController();
        p.work = work;

        try {
            const content = await paint(n, width, work.signal, bench);
            if (alive && !work.signal.aborted) p.el.replaceChildren(content);
        } catch (error) {
            if (work.signal.aborted) return;
            p.width = 0;
            console.error(`Halaman ${n} gagal ditampilkan`, error);
        }
    }

    /* Gambar bukaan ini serta bukaan sebelum & sesudahnya, kosongkan yang jauh. */
    function prepare(k) {
        const now = pagesAt(k);
        const near = [...now, ...(k < last ? pagesAt(k + 1) : []), ...(k > 1 ? pagesAt(k - 1) : [])];
        const drawing = now.map(draw);
        near.forEach(draw);

        for (const [n, p] of pages) {
            if (near.includes(n) || p.el.isConnected) continue;
            p.work?.abort();
            pages.delete(n);
        }
        return Promise.all(drawing);
    }

    function show(k) {
        place(right, sheet(2 * k));
        place(left, sheet(2 * k + 1));
        book.toggleAttribute('data-tutup', k === 0);

        // Tumpukan kertas di kiri menipis, di kanan menebal, seiring bacaan.
        const thick = Math.min(12, 3 + total / 12);
        const read = last > 1 ? Math.max(0, k - 1) / (last - 1) : 0.5;
        book.style.setProperty('--tebal-kiri', `${Math.max(2, thick * (1 - read))}px`);
        book.style.setProperty('--tebal-kanan', `${Math.max(2, thick * read)}px`);
    }

    /* Selesaikan balikan yang sedang berjalan. */
    function settle() {
        if (!leaf) return;
        flip.onfinish = null;
        flip.cancel();
        leaf.remove();
        leaf = null;
        show(current);
        prepare(current);
    }

    function go(target) {
        target = Math.min(last, Math.max(1, target));
        settle();
        if (target === current) return;

        const from = current;
        const forward = target > from;
        current = target;
        prepare(target);
        onSpread(target);

        // Satu lembar: muka = halaman kiri bukaan awal, balik = halaman kanan bukaan tujuan.
        const low = forward ? from : target;
        const high = forward ? target : from;
        const front = div('kitab-muka kiri');
        const back = div('kitab-muka kanan balik');
        leaf = div(low === 0 ? 'kitab-lembar keras' : 'kitab-lembar');
        front.append(sheet(2 * low + 1), div('kitab-bayang'));
        back.append(sheet(2 * high), div('kitab-bayang'));
        leaf.append(front, back);
        place(right, sheet(2 * low));
        place(left, sheet(2 * high + 1));
        book.append(leaf);
        book.toggleAttribute('data-tutup', false);

        const timing = { duration: FLIP_MS * pace() * (low === 0 ? 1.4 : 1), easing: EASING, fill: 'forwards' };
        const turn = [{ transform: 'rotateY(0deg)' }, { transform: 'rotateY(180deg)' }];
        flip = leaf.animate(forward ? turn : turn.reverse(), timing);
        leaf.querySelectorAll('.kitab-bayang').forEach((el) => el.animate({ opacity: [0, 0.75, 0] }, timing));
        flip.onfinish = settle;
    }

    /* Ukuran kitab: seluruhnya terlihat di layar, tapi hurufnya jangan sampai terlalu kecil. */
    function layout() {
        if (!stage.offsetWidth) return;
        const full = stage.classList.contains('penuh');
        const widest = (stage.offsetWidth - 2 * GUTTER_X) / 2;
        const tallest = full ? stage.offsetHeight - 2 * GUTTER_Y_FULL : window.innerHeight - around;

        let width = Math.min(tallest * ratio, widest);
        if (!full) width = Math.min(Math.max(width, minWidth), widest);
        width = Math.floor(width * zoom);
        if (width === pageWidth) return;

        pageWidth = width;
        book.style.setProperty('--pw', `${width}px`);
        book.style.setProperty('--ph', `${Math.round(width / ratio)}px`);
        stage.classList.toggle('perbesar', zoom > 1);
    }

    let timer;
    const relayout = () => {
        layout();
        clearTimeout(timer);
        timer = setTimeout(() => prepare(current || first), 200);
    };
    const resizeObserver = new ResizeObserver(relayout);
    resizeObserver.observe(stage);
    const classObserver = new MutationObserver(relayout); // masuk/keluar layar penuh
    classObserver.observe(stage, { attributeFilter: ['class'] });
    window.addEventListener('resize', relayout);

    function destroy() {
        alive = false;
        clearTimeout(timer);
        resizeObserver.disconnect();
        classObserver.disconnect();
        window.removeEventListener('resize', relayout);
        settle();
        pages.forEach((p) => p.work?.abort());
        bench.remove();
        place(right, null);
        place(left, cover);
        spare?.append(title, ending);
        book.toggleAttribute('data-tutup', true);
    }

    // Siapkan bukaan pertama dulu, baru sampulnya dibuka.
    layout();
    await prepare(first);
    setTimeout(() => alive && current === 0 && go(first), 450);

    return {
        last,
        pagesAt,
        spreadOf,
        go,
        turn: (step) => go(current + step),
        zoom(value) {
            const x = (stage.scrollLeft + stage.clientWidth / 2) / stage.scrollWidth;
            const y = (stage.scrollTop + stage.clientHeight / 2) / stage.scrollHeight;
            zoom = value;
            layout();
            stage.scrollLeft = x * stage.scrollWidth - stage.clientWidth / 2;
            stage.scrollTop = y * stage.scrollHeight - stage.clientHeight / 2;
            prepare(current);
        },
        destroy,
    };
}
