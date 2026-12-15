// esto es para el formato de dinero a pesos 
const formato = new Intl.NumberFormat('es-MX', { style: 'currency', currency: 'MXN' })
export const dinero = (n) => formato.format(Number(n) || 0)

export const METODOS = { efectivo: 'Efectivo', tarjeta: 'Tarjeta', transferencia: 'Transferencia' }
export const TIPOS = { local: 'Comer aquí', domicilio: 'A domicilio' }

// "2026-11-29 14:35:00" (de MySQL) -> "29/11/2026 14:35"
export function fechaHora(texto) {
  return new Date(texto.replace(' ', 'T')).toLocaleString('es-MX', { dateStyle: 'short', timeStyle: 'short', hour12: false })
}

// Fecha de hoy en formato YYYY-MM-DD (hora local)
export function hoyISO() {
  return isoDe(new Date())
}
export function isoDe(d) {
  const dos = (n) => String(n).padStart(2, '0')
  return `${d.getFullYear()}-${dos(d.getMonth() + 1)}-${dos(d.getDate())}`
}
// "2026-11-29" -> Date (a mediodía, para evitar problemas de horario)
export const fechaDe = (iso) => new Date(iso + 'T12:00:00')
