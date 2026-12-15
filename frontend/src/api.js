// esto me ayuda a hablar con el backend.
const RAIZ = import.meta.env.DEV ? '/api/' : import.meta.env.BASE_URL + 'api/'

export async function api(ruta, opciones = {}) {
  const res = await fetch(RAIZ + ruta, {
    credentials: 'same-origin',
    ...opciones,
    headers: { 'Content-Type': 'application/json' },
    body: opciones.body ? JSON.stringify(opciones.body) : undefined,
  })
  const datos = await res.json().catch(() => ({}))
  if (!res.ok) throw new Error(datos.error || 'No se pudo conectar con el servidor')
  return datos
}
