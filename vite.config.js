import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
        tailwindcss(),
    ],
    build: {
        // Enable minification and optimization
        minify: 'terser',
        terserOptions: {
            compress: {
                drop_console: true,  // Remove console.log in production
                drop_debugger: true, // Remove debugger statements
            },
            format: {
                comments: false,     // Remove comments
            }
        },
        rollupOptions: {
            output: {
                manualChunks: {
                    vendor: ['axios']  // Split vendor chunks
                }
            }
        },
        sourcemap: false,           // Disable sourcemaps in production
    }
});
