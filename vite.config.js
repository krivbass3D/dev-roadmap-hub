import tailwindcss from '@tailwindcss/vite';
import react from '@vitejs/plugin-react';
import laravel from 'laravel-vite-plugin';
import { defineConfig } from 'vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.tsx'],
            refresh: true,
        }),
        react(),
        tailwindcss(),
    ],
    server: {
        // Listen on all container interfaces; the browser connects through the published port.
        host: '0.0.0.0',
        port: Number(process.env.VITE_PORT ?? 5173),
        strictPort: true,
        hmr: { host: 'localhost' },
        watch: {
            // File events do not cross the Windows bind mount, so changes are found by polling.
            usePolling: true,
            interval: 500,
            ignored: ['**/vendor/**', '**/storage/**', '**/public/build/**'],
        },
    },
});
