import { createApp } from 'vue'
import App from './App.vue'
import router from './router'
import './instalar'
import './style.css'

createApp(App).use(router).mount('#app')

// Registrar el service worker: es lo que permite instalar la app y abrirla sin red
if ('serviceWorker' in navigator) {
  window.addEventListener('load', () => {
    navigator.serviceWorker.register(import.meta.env.BASE_URL + 'sw.js').catch(() => {})
  })
}
