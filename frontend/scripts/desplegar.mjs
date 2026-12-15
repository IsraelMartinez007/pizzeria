
import { cpSync, existsSync, rmSync } from 'node:fs'
import { resolve } from 'node:path'

const dist = resolve('dist')
const destino = resolve('..') // la carpeta que contiene "api" y "frontend"

if (!existsSync(dist)) {
  console.error('No existe la carpeta dist. Ejecuta primero: npm run build')
  process.exit(1)
}
if (!existsSync(resolve(destino, 'api'))) {
  console.error('No encuentro la carpeta "api" junto a "frontend" en ' + destino)
  console.error('Copia manualmente el contenido de dist a C:\\xampp\\htdocs\\pizzeria\\')
  process.exit(1)
}

rmSync(resolve(destino, 'assets'), { recursive: true, force: true }) // quita archivos viejos
cpSync(dist, destino, { recursive: true, force: true })
console.log('Listo. App copiada a: ' + destino)
console.log('Abre: http://localhost/pizzeria/  (solo necesitas Apache y MySQL encendidos)')
