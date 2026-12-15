<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRoute } from 'vue-router'
import { api } from '../api'
import { dinero } from '../dinero'
import { NEGOCIO } from '../negocio'

const route = useRoute()
const venta = ref(null)
const error = ref('')

const cobrada = computed(() => venta.value?.estado === 'pagada')
const fecha = computed(() => {
  if (!venta.value) return ''
  const t = venta.value.pagado_en || venta.value.creado_en
  return new Date(t.replace(' ', 'T')).toLocaleString('es-MX', { dateStyle: 'short', timeStyle: 'short' })
})
const piezas = computed(() => (venta.value?.items || []).reduce((s, i) => s + i.cantidad, 0))
const metodos = { efectivo: 'Efectivo', tarjeta: 'Tarjeta', transferencia: 'Transferencia' }

const imprimir = () => window.print()
const cerrar = () => window.close()

onMounted(async () => {
  try {
    venta.value = (await api('ventas.php?id=' + route.params.id)).venta
    // ?auto=1 abre el cuadro de impresión solo (menos pasos para el cajero)
    if (route.query.auto) setTimeout(() => window.print(), 500)
  } catch (e) {
    error.value = e.message
  }
})
</script>

<template>
  <div class="pantalla">
    <div class="no-print barra">
      <button class="boton" @click="imprimir">🖨️ Imprimir</button>
      <button class="boton claro" @click="cerrar">Cerrar</button>
    </div>

    <p v-if="error" class="no-print aviso">{{ error }}</p>

    <article v-if="venta" class="ticket">
      <h1>{{ NEGOCIO.nombre }}</h1>
      <p class="c">{{ NEGOCIO.direccion }}</p>
      <p class="c">{{ NEGOCIO.telefono }}</p>
      <hr />

      <p class="c negrita">{{ cobrada ? 'TICKET DE VENTA' : 'CUENTA (NO PAGADA)' }}</p>
      <p>Folio: {{ venta.id }}</p>
      <p>Fecha: {{ fecha }}</p>
      <p v-if="venta.atendio">Atendió: {{ venta.atendio }}</p>
      <p>Servicio: {{ venta.tipo === 'domicilio' ? 'A DOMICILIO' : 'COMER AQUÍ' }}</p>
      <p v-if="venta.tipo === 'local' && venta.etiqueta">Mesa/Nombre: {{ venta.etiqueta }}</p>

      <template v-if="venta.tipo === 'domicilio'">
        <hr />
        <p class="negrita">ENTREGAR A:</p>
        <p v-if="venta.cliente_nombre">{{ venta.cliente_nombre }}</p>
        <p v-if="venta.cliente_telefono">Tel: {{ venta.cliente_telefono }}</p>
        <p>{{ venta.direccion || 'Sin dirección' }}</p>
      </template>
      <hr />

      <div v-for="i in venta.items" :key="i.id" class="renglon">
        <div class="fila">
          <span>{{ i.cantidad }} x {{ i.nombre }}</span>
          <span>{{ dinero(i.subtotal) }}</span>
        </div>
        <p v-if="i.opciones.length" class="det">{{ i.opciones.map((o) => o.nombre).join(', ') }}</p>
        <p v-if="i.cantidad > 1" class="det">{{ dinero(i.precio_unitario) }} c/u</p>
      </div>
      <hr />

      <div class="fila"><span>Subtotal ({{ piezas }})</span><span>{{ dinero(venta.subtotal) }}</span></div>
      <div v-if="venta.tipo === 'domicilio'" class="fila"><span>Envío</span><span>{{ dinero(venta.costo_envio) }}</span></div>
      <div class="fila total"><span>TOTAL</span><span>{{ dinero(venta.total) }}</span></div>

      <template v-if="cobrada">
        <hr />
        <div class="fila"><span>Pago</span><span>{{ metodos[venta.metodo_pago] }}</span></div>
        <template v-if="venta.metodo_pago === 'efectivo'">
          <div class="fila"><span>Recibido</span><span>{{ dinero(venta.pago_con) }}</span></div>
          <div class="fila"><span>Cambio</span><span>{{ dinero(venta.cambio) }}</span></div>
        </template>
      </template>
      <hr />
      <p class="c">¡Gracias por su compra!</p>
    </article>
  </div>
</template>

<style scoped>
.pantalla { --ancho: 50mm; min-height: 100vh; background: #e9e4da; padding: 1rem 0 2rem; }
.barra { display: flex; justify-content: center; gap: .6rem; margin-bottom: 1rem; }
.boton { min-height: 44px; padding: 0 1.2rem; border: 0; border-radius: 10px; background: var(--tomate); color: #fff; font-weight: 600; cursor: pointer; }
.boton.claro { background: #fff; color: var(--tinta); }
.aviso { text-align: center; color: #8c1812; }

.ticket {
  width: var(--ancho); margin: 0 auto; padding: 3mm 2.5mm 6mm; box-sizing: border-box;
  background: #fff; color: #000; box-shadow: 0 4px 16px rgba(0,0,0,.2);
  font-family: 'Courier New', Courier, monospace; font-size: 10px; line-height: 1.3;
}
.ticket h1 { font-family: 'Courier New', monospace; font-size: 15px; text-align: center; letter-spacing: 0; margin-bottom: 1mm; }
.ticket p { margin: 0; word-break: break-word; }
.c { text-align: center; }
.negrita { font-weight: bold; }
hr { border: 0; border-top: 1px dashed #000; margin: 2mm 0; }
.fila { display: flex; justify-content: space-between; gap: 2mm; }
.fila span:first-child { min-width: 0; word-break: break-word; }
.fila span:last-child { white-space: nowrap; }
.renglon { margin-bottom: 1.2mm; }
.det { padding-left: 3mm; font-size: 9px; }
.total { font-weight: bold; font-size: 13px; margin-top: 1mm; }
</style>

<!-- Estilos globales: solo para la impresión -->
<style>
@page { size: 50mm auto; margin: 0; }
@media print {
  html, body { background: #fff !important; }
  .no-print { display: none !important; }
  .pantalla { padding: 0 !important; background: #fff !important; min-height: 0 !important; }
  .ticket { box-shadow: none !important; margin: 0 !important; }
}
</style>
