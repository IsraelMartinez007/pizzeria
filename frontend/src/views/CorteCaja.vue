<script setup>
import { ref, computed, watch } from 'vue'
import { useRoute } from 'vue-router'
import { api } from '../api'
import { sesion } from '../auth'
import { dinero, hoyISO, fechaDe } from '../dinero'
import { generarPdf } from '../pdf'
import DetalleVentas from '../components/DetalleVentas.vue'

// aqui se hace el corte de caja tanto admin y cajero
const route = useRoute()
const esCaja = route.path.startsWith('/caja')

const fecha = ref(hoyISO())
const datos = ref(null)
const fondo = ref(0)
const cargando = ref(true)
const error = ref('')
const generando = ref(false)

async function cargar() {
  cargando.value = true
  try {
    datos.value = await api('corte.php?fecha=' + fecha.value)
    error.value = ''
  } catch (e) {
    error.value = e.message
  } finally {
    cargando.value = false
  }
}


const claveFondo = () => 'fondo_' + fecha.value
watch(fecha, () => {
  try { fondo.value = Number(localStorage.getItem(claveFondo())) || 0 } catch { fondo.value = 0 }
  cargar()
}, { immediate: true })
function guardarFondo() {
  try { localStorage.setItem(claveFondo(), String(Number(fondo.value) || 0)) } catch { /* sin almacenamiento */ }
}

const efectivo = computed(() => datos.value?.por_metodo.find((m) => m.clave === 'efectivo')?.total || 0)
const esperado = computed(() => Math.round(((Number(fondo.value) || 0) + efectivo.value) * 100) / 100)
const fechaLarga = computed(() => fechaDe(fecha.value).toLocaleDateString('es-MX', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' }))

async function descargar() {
  generando.value = true
  try {
    await generarPdf({
      titulo: 'Corte de caja',
      rango: fechaLarga.value,
      datos: datos.value,
      usuario: sesion.usuario?.nombre,
      caja: { fondo: Number(fondo.value) || 0, efectivo: efectivo.value, esperado: esperado.value },
      archivo: `corte-de-caja-${fecha.value}.pdf`,
    })
  } catch (e) {
    error.value = 'No se pudo crear el PDF: ' + e.message
  } finally {
    generando.value = false
  }
}
</script>

<template>
  <section class="corte">
    <router-link v-if="esCaja" to="/caja" class="volver">← Cuentas</router-link>

    <header class="encabezado">
      <div>
        <h1>Corte de caja</h1>
        <p class="fecha">{{ fechaLarga }}</p>
      </div>
      <button class="btn" :disabled="!datos || generando" @click="descargar">
        {{ generando ? 'Creando PDF…' : 'Descargar corte en PDF' }}
      </button>
    </header>

    <div class="controles">
      <label>Fecha <input v-model="fecha" type="date" :max="hoyISO()" /></label>
      <label>Fondo inicial de caja
        <input v-model="fondo" type="number" min="0" step="1" inputmode="decimal" @change="guardarFondo" />
      </label>
    </div>

    <p v-if="error" class="error" role="alert">{{ error }}</p>

    <template v-if="datos">
      <p v-if="datos.abiertas" class="alerta">
        Hay {{ datos.abiertas }} {{ datos.abiertas === 1 ? 'cuenta abierta' : 'cuentas abiertas' }} sin cobrar.
        <router-link v-if="esCaja" to="/caja">Ver cuentas</router-link>
        Cóbralas antes de hacer el corte para que entren en el total.
      </p>

      <div class="kpis">
        <div class="kpi principal"><span>Total vendido</span><strong>{{ dinero(datos.resumen.total) }}</strong></div>
        <div class="kpi"><span>Ventas cobradas</span><strong>{{ datos.resumen.n }}</strong></div>
        <div class="kpi"><span>Canceladas</span><strong>{{ datos.canceladas }}</strong></div>
      </div>

      <div class="efectivo">
        <h3>Efectivo en caja</h3>
        <div class="linea"><span>Fondo inicial</span><span>{{ dinero(fondo) }}</span></div>
        <div class="linea"><span>+ Ventas en efectivo</span><span>{{ dinero(efectivo) }}</span></div>
        <div class="linea esperado"><span>Debe haber en caja</span><span>{{ dinero(esperado) }}</span></div>
      </div>

      <DetalleVentas :datos="datos" />
    </template>
    <p v-else-if="cargando" class="fecha">Cargando…</p>
  </section>
</template>

<style scoped>
.corte { max-width: 1000px; margin: 0 auto; }
.volver { color: var(--tomate); font-weight: 600; text-decoration: none; display: inline-block; margin-bottom: .6rem; }
.encabezado { display: flex; justify-content: space-between; align-items: flex-start; gap: 1rem; flex-wrap: wrap; margin-bottom: 1.2rem; }
h1 { font-size: 2.2rem; font-weight: 800; }
.fecha { color: var(--gris); text-transform: capitalize; }
.controles { display: flex; flex-wrap: wrap; gap: 1rem; margin-bottom: 1rem; }
.controles label { display: grid; gap: .25rem; font-weight: 600; font-size: .92rem; }
.controles input { min-height: 46px; padding: 0 .8rem; border: 1.5px solid var(--linea); border-radius: 10px; background: #fff; font-weight: 400; }
.alerta { background: #fff3d6; color: #6b4a00; border-radius: 12px; padding: .8rem 1rem; margin-bottom: 1rem; }
.alerta a { color: var(--tomate); font-weight: 600; margin: 0 .3rem; }
.kpis { display: grid; grid-template-columns: repeat(auto-fit, minmax(190px, 1fr)); gap: .8rem; margin-bottom: 1rem; }
.kpi { background: #fff; border: 1.5px solid var(--linea); border-radius: var(--radio); padding: 1rem 1.2rem; display: grid; }
.kpi span { color: var(--gris); font-size: .9rem; }
.kpi strong { font-family: var(--fuente-titulo); font-size: 1.8rem; font-weight: 800; }
.kpi.principal { background: var(--albahaca); border-color: var(--albahaca); color: #fff; }
.kpi.principal span { color: #cfe3d3; }
.efectivo { background: #fff; border: 1.5px solid var(--linea); border-radius: var(--radio); padding: 1rem 1.2rem; margin-bottom: 1rem; display: grid; gap: .3rem; max-width: 420px; }
.efectivo h3 { font-size: 1.05rem; margin-bottom: .3rem; }
.linea { display: flex; justify-content: space-between; }
.esperado { border-top: 2px solid var(--tinta); margin-top: .3rem; padding-top: .5rem; font-weight: 800; font-size: 1.3rem; font-family: var(--fuente-titulo); }
</style>
