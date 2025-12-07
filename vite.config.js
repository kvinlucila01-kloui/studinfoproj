import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css',
                'resources/css/auth/login.css',
                'resources/css/auth/register.css',
                'resources/css/nav/profile.css',
                 'resources/css/nav/subjects.css',
                 'resources/js/app.js'],
            refresh: true,
        }),
        tailwindcss(),
    ],
});
