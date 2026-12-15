// Service worker de la Pizzería.
// Idea: la app (pantallas) se guarda para abrir aunque no haya red, pero los datos
// (carpeta /api/) NUNCA se guardan: las ventas siempre van directo al servidor.
const CACHE = 'pizzeria-v1'

self.addEventListener('install', (evento) => {
  // Guarda la pantalla principal para poder abrir la app sin conexión
  evento.waitUntil(
    caches.open(CACHE).then((c) => c.add(self.registration.scope)).catch(() => {}).then(() => self.skipWaiting())
  )
})

self.addEventListener('activate', (evento) => {
  evento.waitUntil(
    caches.keys()
      .then((claves) => Promise.all(claves.filter((k) => k !== CACHE).map((k) => caches.delete(k))))
      .then(() => self.clients.claim())
  )
})

self.addEventListener('fetch', (evento) => {
  const peticion = evento.request
  const url = new URL(peticion.url)

  if (peticion.method !== 'GET') return            // guardar, cobrar, etc.: siempre al servidor
  if (url.origin !== self.location.origin) return  // fuentes y otros sitios: los maneja el navegador
  if (url.pathname.includes('/api/')) return       // datos: nunca en caché

  // Primero la red (para ver siempre la versión nueva); si no hay red, lo guardado
  evento.respondWith(
    fetch(peticion)
      .then((respuesta) => {
        if (respuesta.ok) {
          const copia = respuesta.clone()
          caches.open(CACHE).then((c) => c.put(peticion, copia))
        }
        return respuesta
      })
      .catch(() =>
        caches.match(peticion).then(
          (guardada) => guardada || (peticion.mode === 'navigate' ? caches.match(self.registration.scope) : Response.error())
        )
      )
  )
})
