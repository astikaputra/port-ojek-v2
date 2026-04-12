import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { resolve } from 'path';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
                'resources/css/driver.css',
                'resources/js/driver.js'
            ],
            refresh: true,
        }),
    ],
    resolve: {
        alias: {
            '@': resolve(__dirname, 'resources/js'),
            '~bootstrap': resolve(__dirname, 'node_modules/bootstrap'),
            '~jquery': resolve(__dirname, 'node_modules/jquery'),
            '~datatables': resolve(__dirname, 'node_modules/datatables.net'),
        }
    },
    server: {
    host: '0.0.0.0',
    port: 5173,
    strictPort: true,

    hmr: {
      host: '192.168.18.19', // <-- GANTI sesuai IP PC server kamu
      port: 5173,
    },
  },
});