/*
 * Mesin pembaca PDF (PDF.js). File ini cukup besar, jadi baru diunduh
 * saat jamaah membuka amalan yang berupa PDF.
 */
import * as pdfjs from 'pdfjs-dist/legacy/build/pdf.min.mjs';
import workerUrl from 'pdfjs-dist/legacy/build/pdf.worker.min.mjs?url';
import { openBook } from './kitab.js';

pdfjs.GlobalWorkerOptions.workerSrc = workerUrl;

// Hosting beberapa server mengirim .js sebagai application/x-javascript,
// yang ditolak browser untuk module worker PDF.js. Pakai route lokal yang
// paksa Content-Type: text/javascript.
pdfjs.GlobalWorkerOptions.workerSrc = '/pdf-worker';

/* Batas ukuran gambar per halaman, agar memori HP tidak habis. */
const MAX_PIXELS = 6_000_000;

export const loadPdf = (url) => pdfjs.getDocument({ url, isEvalSupported: false, rangeChunkSize: 262144 }).promise;

/* Mulai menggambar satu halaman, setajam lebar tampilannya (dalam piksel CSS). */
export function startRender(page, width) {
    const base = page.getViewport({ scale: 1 });
    const sharp = (width / base.width) * Math.min(Math.max(window.devicePixelRatio || 1, 2), 3);
    const limit = Math.sqrt(MAX_PIXELS / (base.width * base.height));
    const viewport = page.getViewport({ scale: Math.min(sharp, limit) });

    const canvas = document.createElement('canvas');
    canvas.width = Math.floor(viewport.width);
    canvas.height = Math.floor(viewport.height);
    canvas.setAttribute('role', 'img');
    canvas.setAttribute('aria-label', `Halaman ${page.pageNumber}`);

    return { canvas, task: page.render({ canvasContext: canvas.getContext('2d', { alpha: false }), viewport }) };
}

/* Tampilan kitab (laptop). */
export async function openPdfBook(doc, stage, onSpread) {
    const { width, height } = (await doc.getPage(1)).getViewport({ scale: 1 });
    const total = doc.numPages;

    return openBook(stage, {
        total,
        ratio: width / height,
        // Selebaran 2 atau 4 halaman langsung berpasangan, selain itu halaman 1
        // ditemani halaman judul di kanannya.
        withTitle: total !== 2 && total !== 4,
        onSpread,
        async paint(n, pageWidth, signal) {
            const page = await doc.getPage(n);
            signal.throwIfAborted();
            const { canvas, task } = startRender(page, pageWidth);
            signal.addEventListener('abort', () => task.cancel());
            await task.promise;
            return canvas;
        },
    });
}

/* Tampilan gulir ke bawah (HP & tablet). */
export async function openScroll(doc, container, onPage) {
    const first = (await doc.getPage(1)).getViewport({ scale: 1 });
    const pages = Array.from({ length: doc.numPages }, (_, i) => {
        const el = document.createElement('div');
        el.className = 'pdf-hal';
        el.dataset.page = i + 1;
        el.style.aspectRatio = `${first.width} / ${first.height}`;
        return { el, number: i + 1, near: false, width: 0, task: null };
    });
    container.replaceChildren(...pages.map((p) => p.el));
    const byElement = new Map(pages.map((p) => [p.el, p]));

    /* Gambar satu halaman setajam lebar tampilannya saat ini. */
    async function draw(p) {
        const width = p.el.clientWidth;
        if (!width || width === p.width) return;
        p.width = width;
        p.task?.cancel();

        try {
            const page = await doc.getPage(p.number);
            if (p.width !== width) return;

            const base = page.getViewport({ scale: 1 });
            p.el.style.aspectRatio = `${base.width} / ${base.height}`;

            const { canvas, task } = startRender(page, width);
            p.task = task;
            await task.promise;
            if (p.task === task && p.near) p.el.replaceChildren(canvas);
        } catch (error) {
            if (error?.name !== 'RenderingCancelledException') {
                p.width = 0;
                console.error(`PDF halaman ${p.number} gagal ditampilkan`, error);
            }
        }
    }

    function clear(p) {
        p.task?.cancel();
        p.task = null;
        p.width = 0;
        p.el.replaceChildren();
    }

    const redraw = () => pages.forEach((p) => p.near && draw(p));

    /* Hanya halaman di sekitar layar yang digambar, sisanya dikosongkan. */
    let nearObserver;
    let pageObserver;
    function observe(root = null) {
        nearObserver?.disconnect();
        pageObserver?.disconnect();

        nearObserver = new IntersectionObserver((entries) => entries.forEach((entry) => {
            const p = byElement.get(entry.target);
            p.near = entry.isIntersecting;
            p.near ? draw(p) : clear(p);
        }), { root, rootMargin: '150% 0px' });

        // Halaman yang melewati garis tengah layar = halaman yang sedang dibaca.
        pageObserver = new IntersectionObserver((entries) => entries.forEach((entry) => {
            if (entry.isIntersecting) onPage(byElement.get(entry.target).number);
        }), { root, rootMargin: '-50% 0px' });

        pages.forEach((p) => {
            nearObserver.observe(p.el);
            pageObserver.observe(p.el);
        });
    }

    // HP diputar / lebar berubah: gambar ulang supaya tetap tajam.
    let timer;
    const resizeObserver = new ResizeObserver(() => {
        clearTimeout(timer);
        timer = setTimeout(redraw, 200);
    });
    resizeObserver.observe(container);

    return {
        observe,
        redraw,
        goTo: (number) => pages[number - 1]?.el.scrollIntoView({ block: 'start' }),
        destroy() {
            clearTimeout(timer);
            resizeObserver.disconnect();
            nearObserver?.disconnect();
            pageObserver?.disconnect();
            pages.forEach(clear);
            container.replaceChildren();
        },
    };
}
