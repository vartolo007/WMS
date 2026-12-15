import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    // Keep /*! */ comments (the copyright and build reference) in the minified CSS and JS.
    esbuild: { legalComments: 'inline' },
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
    ],
});
