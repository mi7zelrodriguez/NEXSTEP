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
                'resources/js/app.js',
                'resources/js/Modules/Home.js',
            ],
            refresh: true,
        }),
    ],
});