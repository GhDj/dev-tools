import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js', 'resources/js/qr-code.js'],
            refresh: true,
        }),
        tailwindcss(),
    ],
    build: {
        // Ensure assets are built to public/build
        outDir: 'public/build',
        manifest: 'manifest.json',
    },
});
