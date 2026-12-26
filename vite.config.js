import {
    defineConfig
} from 'vite';
import laravel from 'laravel-vite-plugin';
import { bunny } from 'laravel-vite-plugin/fonts';
import tailwindcss from "@tailwindcss/vite";

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
            // Fontes baixadas no build e servidas pelo próprio domínio: a página pública
            // não depende do Google Fonts responder no navegador de quem abriu o link.
            fonts: [
                bunny('Bricolage Grotesque', {
                    weights: [600, 800],
                }),
                bunny('Instrument Sans', {
                    weights: [400, 500, 600],
                }),
                bunny('DM Mono', {
                    weights: [400, 500],
                }),
                bunny('Material Symbols Outlined', {
                    weights: [400],
                }),
            ],
        }),
        tailwindcss(),
    ],
    server: {
        cors: true,
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
