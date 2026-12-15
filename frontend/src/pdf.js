// Genera el PDF del reporte de ventas y del corte de caja.
import { dinero, fechaHora, METODOS, TIPOS } from './dinero'
import { NEGOCIO } from './negocio'

const ROJO = [200, 40, 30]

export async function generarPdf({ titulo, rango, datos, usuario = '', caja = null, archivo = 'reporte.pdf' }) {
  const { jsPDF } = await import('jspdf')
  const autoTable = (await import('jspdf-autotable')).default

  const doc = new jsPDF({ unit: 'mm', format: 'letter' })
  const alto = doc.internal.pageSize.getHeight()
  const ancho = doc.internal.pageSize.getWidth()
  let y = 18

  // Encabezado
  doc.setFont('helvetica', 'bold')
  doc.setFontSize(20)
  doc.setTextColor(...ROJO)
  doc.text(NEGOCIO.nombre, 14, y)
  doc.setFontSize(13)
  doc.setTextColor(30)
  doc.text(titulo, 14, y + 8)
  doc.setFont('helvetica', 'normal')
  doc.setFontSize(10)
  doc.setTextColor(90)
  doc.text(rango, 14, y + 14)
  doc.text(`Generado: ${new Date().toLocaleString('es-MX')}${usuario ? ' por ' + usuario : ''}`, 14, y + 19)
  y += 28

  const seccion = (texto) => {
    if (y > alto - 45) { doc.addPage(); y = 18 }
    doc.setFont('helvetica', 'bold')
    doc.setFontSize(12)
    doc.setTextColor(30)
    doc.text(texto, 14, y)
    y += 3
  }
  const tabla = (head, body, extra = {}) => {
    autoTable(doc, {
      startY: y, head: [head], body, theme: 'grid',
      styles: { fontSize: 9, cellPadding: 1.8 },
      headStyles: { fillColor: ROJO, textColor: 255 },
      margin: { left: 14, right: 14 },
      ...extra,
    })
    y = doc.lastAutoTable.finalY + 8
  }
  const derecha = { 1: { halign: 'right' }, 2: { halign: 'right' } }

  const r = datos.resumen
  seccion('Resumen')
  tabla(['Concepto', 'Valor'], [
    ['Ventas cobradas', String(r.n)],
    ['Total vendido', dinero(r.total)],
    ['Ticket promedio', dinero(r.n ? r.total / r.n : 0)],
    ['Envíos incluidos en el total', dinero(r.envios)],
  ], { columnStyles: { 1: { halign: 'right' } } })

  seccion('Forma de pago')
  tabla(['Método', 'Ventas', 'Total'],
    datos.por_metodo.length ? datos.por_metodo.map((m) => [METODOS[m.clave] || m.clave, m.n, dinero(m.total)]) : [['Sin ventas', '', '']],
    { columnStyles: derecha })

  if (caja) {
    seccion('Caja (efectivo)')
    tabla(['Concepto', 'Importe'], [
      ['Fondo inicial', dinero(caja.fondo)],
      ['+ Ventas en efectivo', dinero(caja.efectivo)],
      ['= Efectivo esperado en caja', dinero(caja.esperado)],
      ['Efectivo contado', ''],
      ['Diferencia', ''],
    ], { columnStyles: { 1: { halign: 'right' } }, styles: { fontSize: 10, cellPadding: 2.6, minCellHeight: 9 } })
  }

  seccion('Por tipo de servicio')
  tabla(['Servicio', 'Ventas', 'Total'],
    datos.por_tipo.length ? datos.por_tipo.map((t) => [TIPOS[t.clave] || t.clave, t.n, dinero(t.total)]) : [['Sin ventas', '', '']],
    { columnStyles: derecha })

  seccion('Productos vendidos')
  tabla(['Producto', 'Cantidad', 'Importe'],
    datos.productos.length ? datos.productos.map((p) => [p.nombre, p.cantidad, dinero(p.total)]) : [['Sin ventas', '', '']],
    { columnStyles: derecha })

  seccion('Registro de ventas')
  tabla(['Folio', 'Fecha y hora', 'Servicio', 'Mesa / Cliente', 'Pago', 'Total'],
    datos.ventas.length
      ? datos.ventas.map((v) => [v.id, fechaHora(v.pagado_en), TIPOS[v.tipo], v.detalle || '-', METODOS[v.metodo] || '', dinero(v.total)])
      : [['Sin ventas en este periodo', '', '', '', '', '']],
    { styles: { fontSize: 8, cellPadding: 1.5 }, columnStyles: { 5: { halign: 'right' } } })

  // Firmas (solo en el corte de caja)
  if (caja) {
    if (y > alto - 40) { doc.addPage(); y = 18 }
    y += 14
    doc.setDrawColor(120)
    doc.line(20, y, 90, y)
    doc.line(120, y, 190, y)
    doc.setFontSize(9)
    doc.setTextColor(90)
    doc.text('Cajero', 55, y + 5, { align: 'center' })
    doc.text('Administrador', 155, y + 5, { align: 'center' })
  }

  // Numeración de páginas
  const paginas = doc.getNumberOfPages()
  for (let i = 1; i <= paginas; i++) {
    doc.setPage(i)
    doc.setFontSize(8)
    doc.setTextColor(120)
    doc.text(`Página ${i} de ${paginas}`, ancho / 2, alto - 8, { align: 'center' })
  }

  doc.save(archivo)
}
