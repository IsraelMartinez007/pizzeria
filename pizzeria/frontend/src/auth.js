import { reactive } from 'vue'
import { api } from './api'

// Estado global de la sesión (cualquier componente puede importarlo)
export const sesion = reactive({ usuario: null, cargada: false })

export async function cargarSesion() {
  if (sesion.cargada) return
  try {
    const { usuario } = await api('me.php')
    sesion.usuario = usuario
  } catch {
    sesion.usuario = null
  }
  sesion.cargada = true
}

export async function login(correo, password) {
  const { usuario } = await api('login.php', { method: 'POST', body: { correo, password } })
  sesion.usuario = usuario
  return usuario
}

export async function logout() {
  await api('logout.php', { method: 'POST' })
  sesion.usuario = null
}

// A dónde manda cada rol después de entrar
export function inicioPorRol(rol) {
  return rol === 'admin' ? '/admin' : '/caja'
}
