import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';
import vue from '@vitejs/plugin-vue';
import {BootstrapVueNextResolver} from 'bootstrap-vue-next';
import Components from 'unplugin-vue-components/vite';

import prepareAddonsVirtualPlugin from './resources/vite/plugins/PrepareAddonsVirtualPlugin.js'

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.scss',
                'resources/js/app.js'
            ],
            refresh: true,
        }),
        tailwindcss(),
        vue(),
        Components({
            resolvers: [BootstrapVueNextResolver()]
        }),
        prepareAddonsVirtualPlugin(),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
    define: {
        'process.env': JSON.stringify(process.env)
    },
});
