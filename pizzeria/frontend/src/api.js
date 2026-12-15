// Pequeña ayuda para hablar con el backend PHP.
// Uso: await api('login.php', { method: 'POST', body: { correo, password } })
export async function api(ruta, opciones = {}) {
  const res = await fetch('/api/' + ruta, {
    credentials: 'same-origin',
    ...opciones,
    headers: { 'Content-Type': 'application/json' },
    body: opciones.body ? JSON.stringify(opciones.body) : undefined,
  })
  const datos = await res.json().catch(() => ({}))
  if (!res.ok) throw new Error(datos.error || 'No se pudo conectar con el servidor')
  return datos
}
