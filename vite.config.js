import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js' ,'resources/css/vstyle.css', 'resources/js/vscripts.js',
                'resources/css/vlogin.css', 'resources/css/vallside.css', 'resources/css/vprofiles.css', 'resources/js/vprofiles.js',
                'resources/css/vmain.css', 'resources/css/vcategories.css', 'resources/css/vnews.css', 'resources/css/vmember.css'
            ],
            refresh: true,
        }),
        tailwindcss(),
    ],
});
