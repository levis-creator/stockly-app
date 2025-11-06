import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
            // Ensure Vite dev server is accessible on network
            detectTls: false,
        }),
        tailwindcss(),
    ],
    build: {
        // Ensure assets are built with correct base path
        manifest: true,
        outDir: 'public/build',
        emptyOutDir: true,
    },
    server: {
        host: '0.0.0.0',
        port: 5173,
        strictPort: true,
        // HMR will work for both localhost and network access
        // When accessing via network IP, HMR host should be set via VITE_HMR_HOST env var
        hmr: {
            host: process.env.VITE_HMR_HOST || 'localhost',
            protocol: process.env.VITE_HMR_PROTOCOL || 'ws',
            clientPort: process.env.VITE_HMR_PORT ? parseInt(process.env.VITE_HMR_PORT) : 5173,
        },
    },
});
