import { defineConfig } from 'vite';
import purgecss from '@fullhuman/postcss-purgecss';

export default defineConfig({
  publicDir: false,
  build: {
    outDir: 'public/build',
    emptyOutDir: true,
    manifest: true,
    assetsDir: '',
    rollupOptions: {
      input: 'js/main.js',
    },
  },
  css: {
    postcss: {
      plugins: [
        purgecss({
          content: [
            './templates/**/*.tpl',
            './src/Controllers/**/*.php',
            './public/index.php'
          ],
          safelist: {
            standard: [/^nav-/, /^navbar-/, /^container/, /^row/, /^col-/, /^btn-/, /^badge/, /^pagination/, /^page-/],
            deep: [/modal/, /fade/, /show/],
          },
          defaultExtractor: (content) => content.match(/[A-Za-z0-9-_:/]+/g) || [],
        }),
      ],
    },
  },
});
