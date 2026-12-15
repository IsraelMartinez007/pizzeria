import { defineConfig } from 'vite'
import vue from '@vitejs/plugin-vue'

// En desarrollo la app vive en http://localhost:5173/
// Ya compilada vive en la raíz (/) para funcionar en Render
export default defineConfig({
  base: './',
  plugins: [vue()],
  server: {
    port: 5173,
    proxy: {
      // /api/login.php  ->  http://localhost/pizzeria/api/login.php (XAMPP)
      '/api': {
        target: 'http://localhost',
        changeOrigin: true,
        rewrite: (path) => path.replace(/^\/api/, '/pizzeria/api'),
      },
    },
  },
  // Para probar la versión compilada con "npm run preview"
  preview: {
    proxy: { '/api': { target: 'http://localhost', changeOrigin: true } },
  },
})