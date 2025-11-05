import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import esbuild from 'esbuild';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
    ],
    optimizeDeps: {
        esbuildOptions: {
            plugins: [
                {
                    name: 'esbuild-resolver',
                    setup(build) {
                        // Correct default export for CommonJS modules
                        build.onResolve({ filter: /.*/ }, args => {
                            if (args.path === 'esbuild') {
                                return { path: require.resolve('esbuild') };
                            }
                        });
                    }
                }
            ]
        }
    }
});