import { defineConfig } from 'vite';
import react from '@vitejs/plugin-react';

/**
 * The dashboard is served by the Laravel backend under /admin:
 * `npm run build` writes straight into backend/public/admin.
 * In development (`npm run dev`) API calls are forwarded to `php artisan serve` on port 8000.
 */
export default defineConfig({
  plugins: [react()],
  base: '/admin/',
  build: { outDir: '../backend/public/admin', emptyOutDir: true },
  server: { proxy: { '/api': 'http://localhost:8000', '/uploads': 'http://localhost:8000' } },
});
