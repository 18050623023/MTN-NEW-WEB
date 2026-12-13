import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
        tailwindcss(),
    ],
    server: {
        host: '0.0.0.0',
        port: 5173,
        middlewareMode: false,
        hmr: {
            host: '192.168.18.207',
            port: 5173,
        },
    },
    build: {
        rollupOptions: {
            output: {
                // Banyak server belum mengenali .mjs sebagai JavaScript, sehingga
                // worker pembaca PDF (PDF.js) ditolak browser. Jadikan .js.
                assetFileNames: ({ names }) =>
                    names[0]?.endsWith('.mjs') ? 'assets/[name]-[hash].js' : 'assets/[name]-[hash][extname]',
            },
        },
    },
});
