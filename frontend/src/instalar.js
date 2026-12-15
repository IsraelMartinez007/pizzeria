
import { ref } from 'vue'

export const puedeInstalar = ref(false)
let aviso = null

window.addEventListener('beforeinstallprompt', (e) => {
  e.preventDefault()          // evita el mini-aviso automático; usamos nuestro botón
  aviso = e
  puedeInstalar.value = true
})
window.addEventListener('appinstalled', () => {
  aviso = null
  puedeInstalar.value = false
})

export async function instalar() {
  if (!aviso) return
  aviso.prompt()
  await aviso.userChoice
  aviso = null
  puedeInstalar.value = false
}
