import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

const ngrokUrl = process.env.NGROK_URL;
const hmrHost = ngrokUrl ? ngrokUrl.replace(/^https?:\/\//, '') : 'localhost';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
    ],
    server: {
        hmr: ngrokUrl ? {
            host: hmrHost,
            port: 443,
            protocol: 'wss',
        } : undefined,
    },
});
