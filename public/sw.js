/*
 * Service worker sederhana: halaman yang pernah dibuka disimpan,
 * sehingga tetap bisa dibaca saat tidak ada sinyal.
 * Halaman admin, audio, dan file besar tidak disimpan.
 */
const CACHE = 'mtn-v1';

self.addEventListener('install', () => self.skipWaiting());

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

    // Halaman: ambil dari internet dulu, pakai simpanan bila offline.
    if (req.mode === 'navigate') {
        event.respondWith(
            fetch(req).then((res) => {
                if (res.ok) {
                    const copy = res.clone();
                    caches.open(CACHE).then((c) => c.put(req, copy));
                }
                return res;
            }).catch(() => caches.match(req).then((hit) => hit || caches.match('/')))
        );
    }
});
