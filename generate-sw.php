<?php

$swTemplate = <<<'EOF'
/*
 * Service worker sederhana: halaman yang pernah dibuka disimpan,
 * sehingga tetap bisa dibaca saat tidak ada sinyal.
 * Halaman admin, audio, dan file besar tidak disimpan.
 */
const CACHE = 'mtn-v3';
const OFFLINE_PAGE = '/offline.html';

const ASSETS = [
    OFFLINE_PAGE,
    '/build/assets/app-B5cCPDPv.css',
    '/build/assets/app-Bqv0JiIz.js',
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
EOF;

// Get all JSON files from quran-data folder
$quranFiles = [];
$dir = __DIR__ . '/public/quran-data';
if ($handle = opendir($dir)) {
    while (false !== ($entry = readdir($handle))) {
        if ($entry !== '.' && $entry !== '..' && pathinfo($entry, PATHINFO_EXTENSION) === 'json') {
            $quranFiles[] = $entry;
        }
    }
    closedir($handle);
}

sort($quranFiles);

foreach ($quranFiles as $file) {
    $swTemplate .= "    '/quran-data/{$file}',\n";
}

$swTemplate .= <<<'EOF'
];
EOF;

$swTemplate .= <<<'EOF'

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
EOF;

file_put_contents(__DIR__ . '/public/sw.js', $swTemplate);
echo "sw.js generated successfully with " . count($quranFiles) . " Quran data files\n";
