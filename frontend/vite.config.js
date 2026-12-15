import { defineConfig } from 'vite'
import vue from '@vitejs/plugin-vue'

// En desarrollo la app vive en http://localhost:5173/
// Ya compilada (npm run desplegar) vive en http://localhost/pizzeria/
export default defineConfig(({ command }) => ({
  base: command === 'build' ? '/pizzeria/' : '/',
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
    proxy: { '/pizzeria/api': { target: 'http://localhost', changeOrigin: true } },
  },
}))
