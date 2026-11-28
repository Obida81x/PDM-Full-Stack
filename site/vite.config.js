import { defineConfig } from 'vite';
import react from '@vitejs/plugin-react';

/**
 * The website is served by the Laravel backend: `npm run build` writes straight into backend/public/site.
 * In development (`npm run dev`) API calls, uploads and the dashboard are forwarded to `php artisan serve` (port 8000).
 */
export default defineConfig(({ command }) => ({
  plugins: [react()],
  base: command === 'build' ? '/site/' : '/',
  build: { outDir: '../backend/public/site', emptyOutDir: true },
  server: { proxy: { '/api': 'http://localhost:8000', '/uploads': 'http://localhost:8000', '/admin': 'http://localhost:8000' } },
}));
