import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';
import   './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php';


export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
        tailwindcss(),
    ],
    build: {
        manifest: true,
        outDir: 'public/build', // Change to 'public/build' to match Laravel's default
        rollupOptions: {
            input: 'resources/js/app.js',
        },
    },
});
