import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                // CSS
                'resources/css/app.css',
                'resources/css/css_job/main.css',
                'resources/css/css_job/filters.css',
                'resources/css/css_job/profile.css',

                // JS
                'resources/js/app.js', // El principal de Breeze/Laravel
                'resources/js/bootstrap.js',
                'resources/js/js-job/app.js',
                'resources/js/js-job/iniciador.js',
                'resources/js/js-job/filters.js',
                'resources/js/js-job/jobs.js',
                'resources/js/js-job/jobs-info.js',
                'resources/js/js-job/profile.js'
            ],
            refresh: true,
        }),
    ],
});
