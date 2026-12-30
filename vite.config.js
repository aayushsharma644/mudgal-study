import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/css/auth-studio.css',
                'resources/css/onboarding-flow.css',
                'resources/css/course-context.css',
                'resources/css/public-shell.css',
                'resources/css/public-landing.css',
                'resources/css/professor-app.css',
                'resources/css/professor-studio.css',
                'resources/css/notebook-studio.css',
                'resources/css/role-portals.css',
                'resources/js/app.js',
            ],
            refresh: true,
        }),
        tailwindcss(),
    ],
});
