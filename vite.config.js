import { defineConfig } from 'vite';
import react from '@vitejs/plugin-react';
import fs from 'fs';
import path from 'path';

function htmlFallbacksPlugin() {
  return {
    name: 'html-fallbacks-plugin',
    closeBundle() {
      const distDir = path.resolve(import.meta.dirname, 'dist');
      const indexPath = path.join(distDir, 'index.html');
      if (!fs.existsSync(indexPath)) return;

      const pages = [
        'services.html',
        'industries.html',
        'products.html',
        'careers.html',
        'recruitment.html',
        'about.html',
        'contact.html',
        'policies.html',
      ];

      pages.forEach((p) => {
        fs.copyFileSync(indexPath, path.join(distDir, p));
      });
      // 404.html fallback for GitHub Pages / static hosts
      fs.copyFileSync(indexPath, path.join(distDir, '404.html'));
    },
  };
}

export default defineConfig({
  plugins: [react(), htmlFallbacksPlugin()],
  build: {
    outDir: 'dist',
    emptyOutDir: true,
  },
  server: {
    port: 3000,
  },
});
