import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/css/home/hero.css',
                'resources/css/home/featured.css',
                'resources/css/home/sections.css',
                'resources/css/components/product-card.css',
                'resources/css/utilities/animations.css',
                // NUEVOS: Catálogo
                'resources/css/catalogo/index.css',
                'resources/css/catalogo/filters.css',
                'resources/css/catalogo/grid.css',
                'resources/js/app.js',
                'resources/js/Modules/Home.js',
                'resources/js/Modules/Catalogo.js', // NUEVO
            ],
            refresh: true,
        }),
    ],
});