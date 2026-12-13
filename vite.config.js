import { defineConfig } from 'vite';
import vue from '@vitejs/plugin-vue';

export default defineConfig(({ mode }) => ({
    base: './',
    publicDir: false,
    plugins: [vue({ template: { transformAssetUrls: false } })],
    build: {
        outDir: 'public/build',
        manifest: 'manifest.json',
        minify: mode !== 'development',
        rollupOptions: { input: 'resources/js/app.js' },
    },
}));
