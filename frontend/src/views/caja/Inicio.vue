<script setup>
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { api } from '../../api'
import { dinero } from '../../dinero'

const router = useRouter()
const abiertas = ref([])
const cargando = ref(true)
const error = ref('')
const abriendo = ref(false)

async function cargar() {
  try {
    abiertas.value = (await api('ventas.php')).ventas
  } catch (e) {
    error.value = e.message
  } finally {
    cargando.value = false
  }
}


async function nueva(tipo) {
  if (abriendo.value) return
  abriendo.value = true
  try {
    const { venta } = await api('ventas.php', { method: 'POST', body: { tipo } })
    router.push('/caja/venta/' + venta.id)
  } catch (e) {
    error.value = e.message
    abriendo.value = false
  }
}

function nombreCuenta(c) {
  if (c.tipo === 'domicilio') return c.cliente_nombre || 'Domicilio sin nombre'
  return c.etiqueta || 'Sin mesa'
}

function hora(texto) {
  return new Date(texto.replace(' ', 'T')).toLocaleTimeString('es-MX', { hour: '2-digit', minute: '2-digit' })
}

onMounted(cargar)
</script>

<template>
  <section class="inicio">
    <h1>Nueva cuenta</h1>
    <p class="sub">Elige cómo se va a atender.</p>

    <p v-if="error" class="error" role="alert">{{ error }}</p>

    <div class="opciones">
      <button class="opcion" :disabled="abriendo" @click="nueva('local')">
        <span class="icono">🍽️</span>
        <strong>Comer aquí</strong>
        <small>Cuenta abierta hasta que el cliente pague</small>
      </button>
      <button class="opcion domicilio" :disabled="abriendo" @click="nueva('domicilio')">
        <span class="icono">🛵</span>
        <strong>A domicilio</strong>
        <small>Con dirección y costo de envío</small>
      </button>
    </div>

    <router-link to="/caja/corte" class="corte-enlace">🧾 Corte de caja del día</router-link>

    <h2>Cuentas abiertas</h2>
    <p v-if="cargando" class="vacio">Cargando…</p>
    <p v-else-if="!abiertas.length" class="vacio">No hay cuentas abiertas. Toca una opción de arriba para empezar.</p>

    <ul v-else class="cuentas">
      <li v-for="c in abiertas" :key="c.id">
        <router-link :to="'/caja/venta/' + c.id" class="cuenta" :class="c.tipo">
          <span class="icono-chico">{{ c.tipo === 'domicilio' ? '🛵' : '🍽️' }}</span>
          <span class="datos">
            <strong>{{ nombreCuenta(c) }}</strong>
            <small>#{{ c.id }} · {{ hora(c.creado_en) }} · {{ c.piezas }} {{ c.piezas === 1 ? 'pieza' : 'piezas' }}</small>
          </span>
          <span class="monto">{{ dinero(c.total) }}</span>
        </router-link>
      </li>
    </ul>
  </section>
</template>

<style scoped>
.inicio { max-width: 820px; margin: 0 auto; }
h1 { font-size: 2.2rem; font-weight: 800; }
.sub { color: var(--gris); margin: .3rem 0 1.5rem; }
.opciones { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 2.5rem; }
.opcion {
  display: grid; gap: .3rem; justify-items: start; text-align: left; cursor: pointer;
  background: #fff; border: 2px solid var(--linea); border-radius: 20px; padding: 1.6rem;
  min-height: 170px; transition: border-color .15s, transform .1s;
}
.opcion:hover { border-color: var(--tomate); }
.opcion:active { transform: scale(.98); }
.opcion:disabled { opacity: .6; cursor: wait; }
.opcion.domicilio:hover { border-color: var(--albahaca); }
.icono { font-size: 2.6rem; }
.opcion strong { font-family: var(--fuente-titulo); font-size: 1.6rem; }
.opcion small { color: var(--gris); }
h2 { font-size: 1.3rem; margin-bottom: .6rem; }
.vacio { color: var(--gris); background: #fff; border: 1.5px dashed var(--linea); border-radius: var(--radio); padding: 1.2rem; }

.cuentas { list-style: none; padding: 0; display: grid; gap: .6rem; }
.cuenta {
  display: flex; align-items: center; gap: 1rem; text-decoration: none; color: inherit;
  background: #fff; border: 1.5px solid var(--linea); border-left: 6px solid var(--tomate);
  border-radius: var(--radio); padding: .9rem 1.1rem; min-height: 64px;
}
.cuenta.domicilio { border-left-color: var(--albahaca); }
.cuenta:hover { background: #fffdfa; border-color: var(--tomate); }
.icono-chico { font-size: 1.7rem; }
.datos { display: grid; flex: 1; }
.datos small { color: var(--gris); }
.corte-enlace {
  display: inline-flex; align-items: center; min-height: 48px; padding: 0 1.2rem; margin: -1.2rem 0 1.8rem;
  border: 1.5px solid var(--linea); border-radius: 12px; background: #fff; color: var(--tinta); text-decoration: none; font-weight: 600;
}
.corte-enlace:hover { border-color: var(--albahaca); }
.monto { font-family: var(--fuente-titulo); font-weight: 800; font-size: 1.3rem; }
@media (max-width: 560px) { .opciones { grid-template-columns: 1fr; } }
</style>
