<script setup>
import { ref, computed, watch } from 'vue'
import { api } from '../../api'
import { sesion } from '../../auth'
import { dinero, hoyISO, isoDe, fechaDe } from '../../dinero'
import { generarPdf } from '../../pdf'
import DetalleVentas from '../../components/DetalleVentas.vue'

const periodo = ref('dia')            // dia | semana | mes
const fecha = ref(hoyISO())           // cualquier fecha dentro del periodo
const datos = ref(null)
const cargando = ref(true)
const error = ref('')
const generando = ref(false)

const periodos = [
  { valor: 'dia', texto: 'Día' },
  { valor: 'semana', texto: 'Semana' },
  { valor: 'mes', texto: 'Mes' },
]

async function cargar() {
  cargando.value = true
  try {
    datos.value = await api(`reportes.php?periodo=${periodo.value}&fecha=${fecha.value}`)
    error.value = ''
  } catch (e) {
    datos.value = null
    error.value = e.message
  } finally {
    cargando.value = false
  }
}
watch([periodo, fecha], cargar, { immediate: true })

// Flechas
function mover(dir) {
  const d = fechaDe(fecha.value)
  if (periodo.value === 'dia') d.setDate(d.getDate() + dir)
  else if (periodo.value === 'semana') d.setDate(d.getDate() + 7 * dir)
  else d.setMonth(d.getMonth() + dir)
  fecha.value = isoDe(d)
}

const largo = (iso) => fechaDe(iso).toLocaleDateString('es-MX', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' })
const corto = (iso) => fechaDe(iso).toLocaleDateString('es-MX', { day: 'numeric', month: 'short' })

const rangoTexto = computed(() => {
  if (!datos.value?.desde || !datos.value?.hasta) return ''
  const { desde, hasta } = datos.value
  if (periodo.value === 'dia') return largo(desde)
  if (periodo.value === 'mes') return fechaDe(desde).toLocaleDateString('es-MX', { month: 'long', year: 'numeric' })
  return `${corto(desde)} al ${corto(hasta)} de ${fechaDe(hasta).getFullYear()}`
})

const maximo = computed(() => Math.max(1, ...(datos.value?.serie || []).map((s) => Number(s?.total) || 0)))
function etiquetaBarra(s) {
  if (!s?.etiqueta) return ''
  if (periodo.value === 'dia') return s.etiqueta
  const d = fechaDe(s.etiqueta)
  return periodo.value === 'semana'
    ? d.toLocaleDateString('es-MX', { weekday: 'short', day: 'numeric' })
    : String(d.getDate())
}

const resumenSeguro = computed(() => ({
  total: Number(datos.value?.resumen?.total) || 0,
  n: Number(datos.value?.resumen?.n) || 0,
  envios: Number(datos.value?.resumen?.envios) || 0,
}))

const ticketPromedio = computed(() => (resumenSeguro.value.n ? resumenSeguro.value.total / resumenSeguro.value.n : 0))

async function descargar() {
  generando.value = true
  try {
    const nombres = { dia: 'diario', semana: 'semanal', mes: 'mensual' }
    await generarPdf({
      titulo: `Reporte de ventas ${nombres[periodo.value]}`,
      rango: rangoTexto.value,
      datos: datos.value,
      usuario: sesion.usuario?.nombre,
      archivo: `ventas-${nombres[periodo.value]}-${datos.value?.desde || hoyISO()}.pdf`,
    })
  } catch (e) {
    error.value = 'No se pudo crear el PDF: ' + e.message
  } finally {
    generando.value = false
  }
}
</script>

<template>
  <header class="encabezado">
    <div>
      <h1>Reportes de ventas</h1>
      <p class="sub">Solo cuentas ya cobradas.</p>
    </div>
    <button class="btn" :disabled="!datos || generando" @click="descargar">
      {{ generando ? 'Creando PDF…' : 'Descargar PDF' }}
    </button>
  </header>

  <div class="controles">
    <div class="segmento" role="group" aria-label="Periodo">
      <button v-for="p in periodos" :key="p.valor" :class="{ activo: periodo === p.valor }" @click="periodo = p.valor">{{ p.texto }}</button>
    </div>
    <div class="navega">
      <button class="flecha" aria-label="Anterior" @click="mover(-1)">‹</button>
      <input v-model="fecha" type="date" aria-label="Fecha de referencia" />
      <button class="flecha" aria-label="Siguiente" @click="mover(1)">›</button>
      <button class="btn secundario hoy" @click="fecha = hoyISO()">Hoy</button>
    </div>
  </div>

  <p v-if="error" class="error" role="alert">{{ error }}</p>
  <p v-if="rangoTexto" class="rango">{{ rangoTexto }}</p>

  <template v-if="datos && datos.resumen">
    <div class="kpis">
      <div class="kpi principal"><span>Total vendido</span><strong>{{ dinero(resumenSeguro.total) }}</strong></div>
      <div class="kpi"><span>Ventas</span><strong>{{ resumenSeguro.n }}</strong></div>
      <div class="kpi"><span>Ticket promedio</span><strong>{{ dinero(ticketPromedio) }}</strong></div>
      <div class="kpi"><span>Envíos cobrados</span><strong>{{ dinero(resumenSeguro.envios) }}</strong></div>
    </div>

    <section class="grafica">
      <h3>{{ periodo === 'dia' ? 'Ventas por hora' : 'Ventas por día' }}</h3>
      <div class="barras" :class="periodo">
        <div v-for="s in (datos.serie || [])" :key="s.etiqueta" class="col" :title="`${etiquetaBarra(s)}: ${dinero(Number(s.total) || 0)} (${Number(s.n) || 0} ventas)`">
          <span class="valor">{{ Number(s.total) ? dinero(Number(s.total)).replace('.00', '') : '' }}</span>
          <div class="barra" :style="{ height: ((Number(s.total) || 0) / maximo) * 100 + '%' }" :class="{ vacia: !Number(s.total) }"></div>
          <span class="etq">{{ etiquetaBarra(s) }}</span>
        </div>
      </div>
    </section>

    <DetalleVentas :datos="datos" />
  </template>
  <p v-else-if="cargando" class="rango">Cargando…</p>
</template>

<style scoped>
.encabezado { display: flex; justify-content: space-between; align-items: flex-start; gap: 1rem; flex-wrap: wrap; margin-bottom: 1.2rem; }
h1 { font-size: 2.2rem; font-weight: 800; }
.sub { color: var(--gris); }
.controles { display: flex; flex-wrap: wrap; gap: 1rem; align-items: center; margin-bottom: 1rem; }
.segmento { display: inline-flex; background: #fff; border: 1.5px solid var(--linea); border-radius: 12px; padding: 3px; }
.segmento button { min-height: 42px; padding: 0 1.3rem; border: 0; border-radius: 9px; background: none; cursor: pointer; font-weight: 600; }
.segmento button.activo { background: var(--albahaca); color: #fff; }
.navega { display: flex; align-items: center; gap: .4rem; }
.navega input { min-height: 46px; padding: 0 .8rem; border: 1.5px solid var(--linea); border-radius: 10px; background: #fff; }
.flecha { width: 46px; height: 46px; border-radius: 10px; border: 1.5px solid var(--linea); background: #fff; font-size: 1.4rem; cursor: pointer; }
.hoy { min-height: 46px; padding: 0 1rem; }
.rango { font-family: var(--fuente-titulo); font-size: 1.4rem; font-weight: 700; text-transform: capitalize; margin-bottom: 1rem; }

.kpis { display: grid; grid-template-columns: repeat(auto-fit, minmax(190px, 1fr)); gap: .8rem; margin-bottom: 1.2rem; }
.kpi { background: #fff; border: 1.5px solid var(--linea); border-radius: var(--radio); padding: 1rem 1.2rem; display: grid; }
.kpi span { color: var(--gris); font-size: .9rem; }
.kpi strong { font-family: var(--fuente-titulo); font-size: 1.8rem; font-weight: 800; }
.kpi.principal { background: var(--albahaca); border-color: var(--albahaca); color: #fff; }
.kpi.principal span { color: #cfe3d3; }

.grafica { background: #fff; border: 1.5px solid var(--linea); border-radius: var(--radio); padding: 1rem 1.1rem; margin-bottom: 1.2rem; }
.grafica h3 { font-size: 1.05rem; margin-bottom: .8rem; }
.barras { display: flex; align-items: flex-end; gap: 4px; height: 220px; overflow-x: auto; padding-top: 1.4rem; }
.col { flex: 1 1 0; min-width: 28px; height: 100%; display: flex; flex-direction: column; justify-content: flex-end; align-items: center; gap: 4px; }
.barras.dia .col { min-width: 40px; }
.barra { width: 100%; max-width: 46px; background: var(--tomate); border-radius: 6px 6px 0 0; min-height: 3px; }
.barra.vacia { background: var(--linea); }
.valor { font-size: .7rem; color: var(--gris); white-space: nowrap; min-height: 1em; }
.etq { font-size: .72rem; color: var(--gris); white-space: nowrap; }
@media (max-width: 700px) { .barras.mes .valor { display: none; } }
</style>