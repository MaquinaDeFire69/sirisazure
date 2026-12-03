import { defineConfig, normalizePath, build } from 'vite';
import laravel from 'laravel-vite-plugin';
import path, { resolve } from 'path'
import { fileURLToPath } from 'url';
import { viteStaticCopy } from 'vite-plugin-static-copy';

const __filename = fileURLToPath(import.meta.url);
const __dirname = path.dirname(__filename);

export default defineConfig({
    base: './',
    plugins: [
        laravel({
            input: [
                   'resources/css/app.scss',
                   'resources/js/app.js',
                   'resources/css/estilos.css',
                   'resources/css/my.css',
                   'resources/dist/assets/extensions/jquery/jquery.min.js',
                   'resources/dist/assets/compiled/css/app.css',
                   'resources/dist/assets/compiled/js/app.js',
                   'resources/dist/assets/compiled/css/app-dark.css',
                   'resources/dist/assets/static/js/components/dark.js',
                   'resources/dist/assets/compiled/css/auth.css',
                   'resources/dist/assets/compiled/css/iconly.css',
                   'resources/dist/assets/static/js/initTheme.js',
                   'resources/dist/assets/extensions/perfect-scrollbar/perfect-scrollbar.min.js',
                   'resources/dist/assets/extensions/choices.js/public/assets/styles/choices.css',
                   'resources/dist/assets/extensions/choices.js/public/assets/scripts/choices.js',
                   'resources/dist/assets/static/js/pages/form-element-select.js'
            ],
            refresh: true,
        }),
    ],
    resolve: {
        alias: {
                '@': normalizePath(resolve(__dirname, 'resources/dist')),
                '~bootstrap':  resolve(__dirname, 'node_modules/bootstrap'),
                '~bootstrap-icons': resolve(__dirname, 'node_modules/bootstrap-icons'),
                '~perfect-scrollbar': resolve(__dirname, 'node_modules/perfect-scrollbar'),
                '~@fontsource': resolve(__dirname, 'node_modules/@fontsource')
        },
    },
    css: {
        preprocessorOptions: {
            scss: {
                // Añade esta opción para silenciar la advertencia específica de @import
                silenceDeprecations: ['import'],
            },
        },
    },
});