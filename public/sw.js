/*
 * Service worker sederhana: halaman yang pernah dibuka disimpan,
 * sehingga tetap bisa dibaca saat tidak ada sinyal.
 * Halaman admin, audio, dan file besar tidak disimpan.
 */
const CACHE = 'mtn-v4';
const OFFLINE_PAGE = '/offline.html';

const ASSETS = [
    OFFLINE_PAGE,
    '/build/assets/app-X-yVXMY1.css',
    '/build/assets/app-XyaIljo5.js',
    '/build/assets/kitab-Bz4gHwgF.js',
    '/build/assets/mushaf-Do0HNTVt.js',
    '/build/assets/pdf-B-IcRIA2.js',
    '/build/assets/pdf.worker.min-rsCePomN.js',
    '/build/assets/lpmq-isep-misbah-CniDlX8H.woff2',
    '/images/icon-192.png',
    '/images/icon-512.png',
    '/images/logo.webp',
    '/images/himpunan.svg',
    '/images/sakaguru.webp',
    '/images/sakaguru-framed.png',
    '/images/kyai-poster.png',
    '/offline.html',
    '/quran-data/index.json',
    '/quran-data/100.json',
    '/quran-data/99.json',
    '/quran-data/98.json',
    '/quran-data/97.json',
    '/quran-data/96.json',
    '/quran-data/95.json',
    '/quran-data/94.json',
    '/quran-data/93.json',
    '/quran-data/92.json',
    '/quran-data/91.json',
    '/quran-data/90.json',
    '/quran-data/89.json',
    '/quran-data/88.json',
    '/quran-data/87.json',
    '/quran-data/86.json',
    '/quran-data/85.json',
    '/quran-data/84.json',
    '/quran-data/83.json',
    '/quran-data/82.json',
    '/quran-data/81.json',
    '/quran-data/80.json',
    '/quran-data/79.json',
    '/quran-data/78.json',
    '/quran-data/77.json',
    '/quran-data/76.json',
    '/quran-data/75.json',
    '/quran-data/74.json',
    '/quran-data/73.json',
    '/quran-data/72.json',
    '/quran-data/71.json',
    '/quran-data/70.json',
    '/quran-data/69.json',
    '/quran-data/68.json',
    '/quran-data/67.json',
    '/quran-data/66.json',
    '/quran-data/65.json',
    '/quran-data/64.json',
    '/quran-data/63.json',
    '/quran-data/62.json',
    '/quran-data/61.json',
    '/quran-data/60.json',
    '/quran-data/59.json',
    '/quran-data/58.json',
    '/quran-data/57.json',
    '/quran-data/56.json',
    '/quran-data/55.json',
    '/quran-data/54.json',
    '/quran-data/53.json',
    '/quran-data/52.json',
    '/quran-data/51.json',
    '/quran-data/50.json',
    '/quran-data/49.json',
    '/quran-data/48.json',
    '/quran-data/47.json',
    '/quran-data/46.json',
    '/quran-data/45.json',
    '/quran-data/44.json',
    '/quran-data/43.json',
    '/quran-data/42.json',
    '/quran-data/41.json',
    '/quran-data/40.json',
    '/quran-data/39.json',
    '/quran-data/38.json',
    '/quran-data/37.json',
    '/quran-data/36.json',
    '/quran-data/35.json',
    '/quran-data/34.json',
    '/quran-data/33.json',
    '/quran-data/32.json',
    '/quran-data/31.json',
    '/quran-data/30.json',
    '/quran-data/29.json',
    '/quran-data/28.json',
    '/quran-data/27.json',
    '/quran-data/26.json',
    '/quran-data/25.json',
    '/quran-data/24.json',
    '/quran-data/23.json',
    '/quran-data/22.json',
    '/quran-data/21.json',
    '/quran-data/20.json',
    '/quran-data/19.json',
    '/quran-data/18.json',
    '/quran-data/17.json',
    '/quran-data/16.json',
    '/quran-data/15.json',
    '/quran-data/14.json',
    '/quran-data/13.json',
    '/quran-data/12.json',
    '/quran-data/11.json',
    '/quran-data/10.json',
    '/quran-data/9.json',
    '/quran-data/8.json',
    '/quran-data/7.json',
    '/quran-data/6.json',
    '/quran-data/5.json',
    '/quran-data/4.json',
    '/quran-data/3.json',
    '/quran-data/2.json',
    '/quran-data/1.json',
];

self.addEventListener('install', (event) => {
    event.waitUntil(
        caches.open(CACHE)
            .then((cache) => cache.addAll(ASSETS))
            .then(() => self.skipWaiting())
            .catch(() => self.skipWaiting())
    );
});

self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys().then((keys) => Promise.all(keys.filter((k) => k !== CACHE).map((k) => caches.delete(k))))
            .then(() => self.clients.claim())
    );
});

self.addEventListener('fetch', (event) => {
    const req = event.request;
    if (req.method !== 'GET') return;

    const url = new URL(req.url);
    const sameOrigin = url.origin === self.location.origin;
    const isFont = url.hostname === 'fonts.googleapis.com' || url.hostname === 'fonts.gstatic.com';

    if (!sameOrigin && !isFont) return;
    if (sameOrigin && (url.pathname.startsWith('/admin') || url.pathname.startsWith('/livewire') || url.pathname.startsWith('/install') || url.pathname.startsWith('/baca-pdf') || url.pathname.startsWith('/uploads') || /^\/event\/\d+\/kalender$/.test(url.pathname) || url.pathname.startsWith('/wp-content'))) return;

    // Aset statis (CSS/JS hasil build, gambar, font): ambil dari cache dulu.
    if (isFont || url.pathname.startsWith('/build/') || url.pathname.startsWith('/quran-data/') || url.pathname.startsWith('/images/')) {
        event.respondWith(
            caches.match(req).then((hit) => hit || fetch(req).then((res) => {
                if (res.ok || res.type === 'opaque') {
                    const copy = res.clone();
                    caches.open(CACHE).then((c) => c.put(req, copy));
                }
                return res;
            }))
        );
        return;
    }

    // Halaman: pakai cache dulu, internet sebagai fallback.
    if (req.mode === 'navigate') {
        event.respondWith(
            caches.match(req).then((hit) => hit || fetch(req).then((res) => {
                if (res.ok) {
                    const copy = res.clone();
                    caches.open(CACHE).then((c) => c.put(req, copy));
                }
                return res;
            }).catch(() => caches.match(OFFLINE_PAGE)))
        );
    }
});
