<script setup>
import { ref, reactive, computed, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { api } from '../../api'
import { dinero } from '../../dinero'

const route = useRoute()
const router = useRouter()
const id = Number(route.params.id)

// el estadp del producto
const venta = ref(null)             
const productos = ref([])
const categorias = ref([])
const catActiva = ref(0)            
const mensaje = ref('')             
const final = ref(null)             
const datos = reactive({ etiqueta: '', cliente_nombre: '', cliente_telefono: '', direccion: '', costo_envio: 0 })

const redondear = (n) => Math.round(n * 100) / 100
let temporizador
function aviso(texto) {
  mensaje.value = texto
  clearTimeout(temporizador)
  temporizador = setTimeout(() => (mensaje.value = ''), 3800)
}


const esDomicilio = computed(() => venta.value?.tipo === 'domicilio')
const subtotal = computed(() => redondear((venta.value?.items || []).reduce((s, i) => s + i.subtotal, 0)))
const envio = computed(() => (esDomicilio.value ? Math.max(0, Number(datos.costo_envio) || 0) : 0))
const total = computed(() => redondear(subtotal.value + envio.value))
const piezas = computed(() => (venta.value?.items || []).reduce((s, i) => s + i.cantidad, 0))

const visibles = computed(() =>
  catActiva.value === 0 ? productos.value : productos.value.filter((p) => p.categoria_id === catActiva.value)
)


async function cargar() {
  try {
    const [v, p] = await Promise.all([api('ventas.php?id=' + id), api('productos.php')])
    if (v.venta.estado !== 'abierta') return router.replace('/caja')
    venta.value = v.venta
    productos.value = p.productos
    categorias.value = p.categorias
    Object.assign(datos, {
      etiqueta: v.venta.etiqueta || '',
      cliente_nombre: v.venta.cliente_nombre || '',
      cliente_telefono: v.venta.cliente_telefono || '',
      direccion: v.venta.direccion || '',
      costo_envio: v.venta.costo_envio || 0,
    })
  } catch (e) {
    aviso(e.message)
    setTimeout(() => router.replace('/caja'), 1500)
  }
}

async function guardarDatos() {
  try {
    const d = await api('ventas.php', {
      method: 'PUT',
      body: { id, ...datos, costo_envio: Number(datos.costo_envio) || 0 },
    })
    venta.value = d.venta
    return true
  } catch (e) {
    aviso(e.message)
    return false
  }
}

const dlgOpc = ref(null)
const prod = ref(null)
const cantidad = ref(1)
const elegidas = reactive({})       

function tocar(p) {
  if (p.existencia <= 0) return aviso(p.nombre + ' está agotado')
  if (p.grupos.length) return abrirOpciones(p)   
  agregar(p, [], 1)                               
}

function abrirOpciones(p) {
  prod.value = p
  cantidad.value = 1
  for (const k in elegidas) delete elegidas[k]
  for (const g of p.grupos) {
    
    elegidas[g.id] = g.tipo === 'unica' && g.obligatorio && g.opciones.length ? [g.opciones[0].id] : []
  }
  dlgOpc.value.showModal()
}

function elegir(g, o) {
  const actuales = elegidas[g.id]
  if (g.tipo === 'unica') {
    elegidas[g.id] = !g.obligatorio && actuales.includes(o.id) ? [] : [o.id]
  } else {
    elegidas[g.id] = actuales.includes(o.id) ? actuales.filter((x) => x !== o.id) : [...actuales, o.id]
  }
}

const precioUnitario = computed(() => {
  if (!prod.value) return 0
  let extra = 0
  for (const g of prod.value.grupos) {
    for (const o of g.opciones) if (elegidas[g.id]?.includes(o.id)) extra += o.precio_extra
  }
  return redondear(prod.value.precio + extra)
})
const faltante = computed(() => prod.value?.grupos.find((g) => g.obligatorio && !elegidas[g.id]?.length))

async function agregar(p, opciones, cant) {
  try {
    const d = await api('venta_items.php', {
      method: 'POST',
      body: { venta_id: id, producto_id: p.id, opciones, cantidad: cant },
    })
    venta.value = d.venta
    return true
  } catch (e) {
    aviso(e.message)
    return false
  }
}

async function confirmarOpciones() {
  if (faltante.value) return aviso('Elige una opción de ' + faltante.value.nombre)
  const ok = await agregar(prod.value, Object.values(elegidas).flat(), cantidad.value)
  if (ok) dlgOpc.value.close()
}


async function cambiar(item, delta) {
  const nueva = item.cantidad + delta
  if (nueva < 1) return quitar(item)
  try {
    venta.value = (await api('venta_items.php', { method: 'PUT', body: { id: item.id, cantidad: nueva } })).venta
  } catch (e) {
    aviso(e.message)
  }
}

async function quitar(item) {
  try {
    venta.value = (await api('venta_items.php?id=' + item.id, { method: 'DELETE' })).venta
  } catch (e) {
    aviso(e.message)
  }
}


const dlgCobro = ref(null)
const metodo = ref('efectivo')
const recibido = ref('')
const cobrando = ref(false)
const errorCobro = ref('')

const cambio = computed(() => Math.max(0, redondear((Number(recibido.value) || 0) - total.value)))
const atajos = computed(() => [50, 100, 200, 500, 1000].filter((n) => n >= total.value).slice(0, 3))
const puedeConfirmar = computed(() => metodo.value !== 'efectivo' || (Number(recibido.value) || 0) >= total.value)

async function abrirCobro() {
  if (!venta.value.items.length) return aviso('Agrega al menos un producto')
  if (esDomicilio.value && !datos.direccion.trim()) return aviso('Escribe la dirección de entrega')
  if (!(await guardarDatos())) return
  metodo.value = 'efectivo'
  recibido.value = ''
  errorCobro.value = ''
  dlgCobro.value.showModal()
}

async function confirmarCobro() {
  cobrando.value = true
  errorCobro.value = ''
  try {
    final.value = await api('cobrar.php', {
      method: 'POST',
      body: { id, metodo: metodo.value, pago_con: metodo.value === 'efectivo' ? Number(recibido.value) : total.value },
    })
    dlgCobro.value.close()
  } catch (e) {
    errorCobro.value = e.message
  } finally {
    cobrando.value = false
  }
}

function imprimir(auto = false) {
  window.open(router.resolve('/ticket/' + id + (auto ? '?auto=1' : '')).href, '_blank')
}

async function cancelarCuenta() {
  if (!confirm('¿Cancelar esta cuenta? Se perderán sus productos.')) return
  try {
    await api('ventas.php?id=' + id, { method: 'DELETE' })
    router.push('/caja')
  } catch (e) {
    aviso(e.message)
  }
}

onMounted(cargar)
</script>

<template>
  <div v-if="venta" class="venta">
  
    <section class="menu">
      <header class="cab">
        <router-link to="/caja" class="volver">← Cuentas</router-link>
        <h1>{{ esDomicilio ? '🛵 Domicilio' : '🍽️ Comer aquí' }} <small>#{{ venta.id }}</small></h1>
      </header>

      <div class="filtros">
        <button class="chip" :class="{ activo: catActiva === 0 }" @click="catActiva = 0">Todo</button>
        <button v-for="c in categorias" :key="c.id" class="chip" :class="{ activo: catActiva === c.id }" @click="catActiva = c.id">
          {{ c.nombre }}
        </button>
      </div>

      <p v-if="!visibles.length" class="vacio">No hay productos en esta categoría.</p>
      <div class="rejilla">
        <button v-for="p in visibles" :key="p.id" class="prod" :class="{ agotado: p.existencia <= 0 }" @click="tocar(p)">
          <strong>{{ p.nombre }}</strong>
          <small v-if="p.descripcion">{{ p.descripcion }}</small>
          <span class="precio">{{ p.grupos.some((g) => g.obligatorio) ? 'Desde ' : '' }}{{ dinero(p.precio) }}</span>
          <span v-if="p.existencia <= 0" class="stock agot">Agotado</span>
          <span v-else-if="p.existencia <= 5" class="stock">Quedan {{ p.existencia }}</span>
        </button>
      </div>
    </section>

  
    <aside class="cuenta">
      <div class="datos">
        <template v-if="!esDomicilio">
          <input v-model="datos.etiqueta" maxlength="60" placeholder="Mesa o nombre (opcional)" aria-label="Mesa o nombre" @change="guardarDatos" />
        </template>
        <template v-else>
          <input v-model="datos.cliente_nombre" maxlength="80" placeholder="Nombre del cliente" aria-label="Nombre del cliente" @change="guardarDatos" />
          <input v-model="datos.cliente_telefono" maxlength="30" inputmode="tel" placeholder="Teléfono" aria-label="Teléfono" @change="guardarDatos" />
          <input v-model="datos.direccion" maxlength="250" placeholder="Dirección de entrega" aria-label="Dirección de entrega" @change="guardarDatos" />
          <label class="envio">
            Costo de envío
            <input v-model="datos.costo_envio" type="number" min="0" step="1" inputmode="decimal" @change="guardarDatos" />
          </label>
        </template>
      </div>

      <ul class="items">
        <li v-if="!venta.items.length" class="sin-items">Toca un producto del menú para agregarlo.</li>
        <li v-for="i in venta.items" :key="i.id" class="item">
          <div class="info">
            <strong>{{ i.nombre }}</strong>
            <small v-if="i.opciones.length">{{ i.opciones.map((o) => o.nombre).join(' · ') }}</small>
            <small>{{ dinero(i.precio_unitario) }} c/u</small>
          </div>
          <div class="cant">
            <button aria-label="Quitar uno" @click="cambiar(i, -1)">−</button>
            <span>{{ i.cantidad }}</span>
            <button aria-label="Agregar uno" @click="cambiar(i, 1)">+</button>
          </div>
          <div class="sub">{{ dinero(i.subtotal) }}</div>
          <button class="x" aria-label="Quitar producto" @click="quitar(i)">✕</button>
        </li>
      </ul>

      <div class="totales">
        <div class="linea"><span>Subtotal ({{ piezas }})</span><span>{{ dinero(subtotal) }}</span></div>
        <div v-if="esDomicilio" class="linea"><span>Envío</span><span>{{ dinero(envio) }}</span></div>
        <div class="linea total"><span>Total</span><span>{{ dinero(total) }}</span></div>
      </div>

      <button class="btn cobrar" @click="abrirCobro">Cobrar {{ dinero(total) }}</button>
      <div class="secundarios">
        <button class="btn secundario" @click="imprimir()">Imprimir cuenta</button>
        <button class="btn secundario peligro" @click="cancelarCuenta">Cancelar cuenta</button>
      </div>
    </aside>
  </div>

  <p v-if="mensaje" class="toast" role="alert">{{ mensaje }}</p>

  
  <dialog ref="dlgOpc" class="dialogo">
    <div v-if="prod" class="contenido">
      <h2>{{ prod.nombre }}</h2>
      <div v-for="g in prod.grupos" :key="g.id" class="grupo">
        <h3>{{ g.nombre }} <small>{{ g.tipo === 'unica' ? (g.obligatorio ? 'elige una' : 'opcional') : 'elige las que quieras' }}</small></h3>
        <div class="ops">
          <button
            v-for="o in g.opciones" :key="o.id" type="button" class="op"
            :class="{ sel: elegidas[g.id]?.includes(o.id) }" :aria-pressed="!!elegidas[g.id]?.includes(o.id)"
            @click="elegir(g, o)"
          >
            {{ o.nombre }}<small v-if="o.precio_extra">+{{ dinero(o.precio_extra) }}</small>
          </button>
        </div>
      </div>

      <div class="pie-dialogo">
        <div class="cant grande">
          <button type="button" aria-label="Menos" @click="cantidad = Math.max(1, cantidad - 1)">−</button>
          <span>{{ cantidad }}</span>
          <button type="button" aria-label="Más" @click="cantidad = Math.min(99, cantidad + 1)">+</button>
        </div>
        <button class="btn" @click="confirmarOpciones">Agregar · {{ dinero(precioUnitario * cantidad) }}</button>
      </div>
      <button class="cerrar" aria-label="Cerrar" @click="dlgOpc.close()">✕</button>
    </div>
  </dialog>

  <!-- ===== Cobro ===== -->
  <dialog ref="dlgCobro" class="dialogo">
    <div class="contenido">
      <h2>Cobrar</h2>
      <p class="gran-total">{{ dinero(total) }}</p>
      <p v-if="errorCobro" class="error" role="alert">{{ errorCobro }}</p>

      <div class="metodos">
        <button v-for="m in ['efectivo', 'tarjeta', 'transferencia']" :key="m" class="metodo" :class="{ sel: metodo === m }" @click="metodo = m">
          {{ m === 'efectivo' ? '💵 Efectivo' : m === 'tarjeta' ? '💳 Tarjeta' : '📲 Transferencia' }}
        </button>
      </div>

      <div v-if="metodo === 'efectivo'" class="efectivo">
        <label for="recibido">Recibido</label>
        <input id="recibido" v-model="recibido" type="number" min="0" step="1" inputmode="decimal" autofocus />
        <div class="atajos">
          <button class="chip" @click="recibido = total">Exacto</button>
          <button v-for="n in atajos" :key="n" class="chip" @click="recibido = n">{{ dinero(n) }}</button>
        </div>
        <p class="cambio">Cambio: <strong>{{ dinero(cambio) }}</strong></p>
      </div>

      <div class="pie-dialogo">
        <button class="btn secundario" @click="dlgCobro.close()">Volver</button>
        <button class="btn" :disabled="!puedeConfirmar || cobrando" @click="confirmarCobro">
          {{ cobrando ? 'Cobrando…' : 'Confirmar cobro' }}
        </button>
      </div>
    </div>
  </dialog>


  <div v-if="final" class="final" role="dialog" aria-modal="true" aria-label="Venta cobrada">
    <div class="tarjeta">
      <p class="palomita">✓</p>
      <h2>¡Venta cobrada!</h2>
      <p class="monto">{{ dinero(final.venta.total) }}</p>
      <p v-if="final.venta.metodo_pago === 'efectivo'" class="cambio-final">
        Cambio a entregar: <strong>{{ dinero(final.venta.cambio) }}</strong>
      </p>

      <h3>Existencias de lo vendido</h3>
      <ul class="existencias">
        <li v-for="e in final.existencias" :key="e.id">
          <span>{{ e.nombre }}</span>
          <strong :class="{ poco: e.existencia <= 5 }">{{ e.existencia }}</strong>
        </li>
      </ul>

      <button class="btn" @click="imprimir(true)">Imprimir ticket</button>
      <button class="btn secundario" @click="router.push('/caja')">Nueva venta</button>
    </div>
  </div>
</template>

<style scoped>
.venta { display: grid; grid-template-columns: 1fr 390px; gap: 1.5rem; max-width: 1280px; margin: 0 auto; align-items: start; }

/* Menú */
.cab { display: flex; align-items: baseline; gap: 1rem; flex-wrap: wrap; margin-bottom: 1rem; }
.cab h1 { font-size: 1.8rem; font-weight: 800; }
.cab h1 small { color: var(--gris); font-size: 1rem; font-weight: 500; }
.volver { color: var(--tomate); font-weight: 600; text-decoration: none; }
.filtros { display: flex; gap: .5rem; flex-wrap: wrap; margin-bottom: 1rem; }
.chip { min-height: 44px; padding: 0 1.1rem; border-radius: 999px; cursor: pointer; background: #fff; border: 1.5px solid var(--linea); }
.chip.activo { background: var(--tomate); border-color: var(--tomate); color: #fff; font-weight: 600; }
.vacio { color: var(--gris); background: #fff; border: 1.5px dashed var(--linea); border-radius: var(--radio); padding: 1.2rem; }
.rejilla { display: grid; grid-template-columns: repeat(auto-fill, minmax(170px, 1fr)); gap: .8rem; }
.prod {
  position: relative; display: grid; align-content: start; gap: .25rem; text-align: left; cursor: pointer;
  min-height: 120px; padding: 1rem; background: #fff; border: 2px solid var(--linea); border-radius: 16px;
  transition: border-color .15s, transform .1s;
}
.prod:hover { border-color: var(--tomate); }
.prod:active { transform: scale(.97); }
.prod strong { font-family: var(--fuente-titulo); font-size: 1.1rem; line-height: 1.15; }
.prod small { color: var(--gris); font-size: .85rem; }
.precio { margin-top: auto; padding-top: .4rem; font-weight: 700; color: var(--albahaca); }
.stock { position: absolute; top: .6rem; right: .6rem; font-size: .75rem; padding: .1rem .5rem; border-radius: 999px; background: #fff3d6; color: #7a5200; }
.stock.agot { background: #fdeceb; color: #8c1812; }
.prod.agotado { opacity: .55; cursor: not-allowed; }

/* Cuenta */
.cuenta {
  position: sticky; top: 1rem; display: flex; flex-direction: column; gap: .9rem;
  background: #fff; border: 1.5px solid var(--linea); border-radius: 20px; padding: 1.1rem;
  max-height: calc(100vh - 6.5rem);
}
.datos { display: grid; gap: .5rem; }
.datos input, .envio input {
  min-height: 44px; padding: 0 .9rem; border: 1.5px solid var(--linea); border-radius: 10px; background: var(--masa); width: 100%;
}
.datos input:focus, .envio input:focus { outline: none; border-color: var(--tomate); background: #fff; }
.envio { display: grid; grid-template-columns: 1fr 120px; align-items: center; gap: .6rem; font-weight: 600; font-size: .95rem; }
.items { list-style: none; padding: 0; overflow-y: auto; min-height: 90px; flex: 1; display: grid; align-content: start; gap: .2rem; }
.sin-items { color: var(--gris); padding: 1.2rem .4rem; text-align: center; }
.item { display: grid; grid-template-columns: 1fr auto auto auto; align-items: center; gap: .5rem; padding: .6rem 0; border-bottom: 1px solid var(--linea); }
.info { display: grid; min-width: 0; }
.info small { color: var(--gris); font-size: .82rem; }
.cant { display: flex; align-items: center; gap: .15rem; }
.cant button { width: 36px; height: 36px; border-radius: 10px; border: 1.5px solid var(--linea); background: #fff; font-size: 1.2rem; cursor: pointer; line-height: 1; }
.cant button:active { background: var(--masa); }
.cant span { min-width: 1.6rem; text-align: center; font-weight: 700; }
.cant.grande button { width: 48px; height: 48px; }
.sub { font-weight: 700; min-width: 4.5rem; text-align: right; font-variant-numeric: tabular-nums; }
.x { border: 0; background: none; color: var(--gris); cursor: pointer; width: 32px; height: 36px; font-size: 1rem; }
.x:hover { color: var(--tomate); }
.totales { border-top: 2px solid var(--tinta); padding-top: .6rem; display: grid; gap: .2rem; }
.linea { display: flex; justify-content: space-between; color: var(--gris); }
.linea.total { color: var(--tinta); font-family: var(--fuente-titulo); font-weight: 800; font-size: 1.9rem; }
.cobrar { min-height: 60px; font-size: 1.2rem; background: var(--albahaca); }
.cobrar:hover { background: #17391f; }
.secundarios { display: grid; grid-template-columns: 1fr 1fr; gap: .5rem; }
.secundarios .btn { min-height: 42px; padding: 0 .6rem; font-size: .9rem; }
.peligro { color: #8c1812; }

/* Avisos */
.toast {
  position: fixed; left: 50%; bottom: 1.5rem; transform: translateX(-50%); z-index: 50; max-width: calc(100% - 2rem);
  background: var(--tinta); color: #fff; padding: .8rem 1.3rem; border-radius: 12px; box-shadow: 0 8px 24px rgba(0,0,0,.3);
}

/* Diálogos */
.dialogo { border: 0; border-radius: 22px; padding: 0; width: min(480px, calc(100% - 1.5rem)); margin: auto; box-shadow: 0 20px 50px rgba(0,0,0,.35); }
.dialogo::backdrop { background: rgba(38, 33, 29, .55); }
.contenido { position: relative; padding: 1.6rem; }
.contenido h2 { font-size: 1.7rem; margin-bottom: 1rem; padding-right: 2rem; }
.cerrar { position: absolute; top: .9rem; right: .9rem; width: 40px; height: 40px; border: 0; background: var(--masa); border-radius: 50%; cursor: pointer; }
.grupo { margin-bottom: 1.1rem; }
.grupo h3 { font-size: 1rem; margin-bottom: .5rem; }
.grupo h3 small { color: var(--gris); font-weight: 500; font-family: var(--fuente); }
.ops { display: flex; flex-wrap: wrap; gap: .5rem; }
.op { display: grid; min-height: 50px; padding: .4rem 1rem; border-radius: 12px; border: 2px solid var(--linea); background: #fff; cursor: pointer; text-align: center; }
.op small { color: var(--gris); }
.op.sel { border-color: var(--tomate); background: #fdeceb; font-weight: 600; }
.pie-dialogo { display: flex; justify-content: space-between; align-items: center; gap: .8rem; margin-top: 1.2rem; }
.pie-dialogo .btn { flex: 1; }
.gran-total { font-family: var(--fuente-titulo); font-weight: 800; font-size: 3rem; color: var(--albahaca); margin: -.4rem 0 1rem; }
.metodos { display: grid; grid-template-columns: repeat(3, 1fr); gap: .5rem; margin-bottom: 1rem; }
.metodo { min-height: 56px; border-radius: 12px; border: 2px solid var(--linea); background: #fff; cursor: pointer; font-weight: 600; }
.metodo.sel { border-color: var(--albahaca); background: #e4efe6; }
.efectivo { display: grid; gap: .5rem; }
.efectivo label { font-weight: 600; }
.efectivo input { min-height: 56px; font-size: 1.6rem; padding: 0 1rem; border: 2px solid var(--linea); border-radius: 12px; }
.efectivo input:focus { outline: none; border-color: var(--albahaca); }
.atajos { display: flex; gap: .5rem; flex-wrap: wrap; }
.cambio { font-size: 1.2rem; }
.cambio strong { font-size: 1.6rem; color: var(--tomate); }

/* Pantalla final */
.final { position: fixed; inset: 0; z-index: 60; display: grid; place-items: center; background: rgba(38, 33, 29, .7); padding: 1rem; overflow-y: auto; }
.tarjeta { background: #fff; border-radius: 24px; padding: 2rem; width: min(440px, 100%); text-align: center; display: grid; gap: .6rem; }
.palomita { width: 64px; height: 64px; margin: 0 auto; border-radius: 50%; background: var(--albahaca); color: #fff; font-size: 2rem; display: grid; place-items: center; }
.tarjeta h2 { font-size: 2rem; }
.monto { font-family: var(--fuente-titulo); font-weight: 800; font-size: 2.4rem; }
.cambio-final { background: #fff3d6; padding: .7rem; border-radius: 12px; font-size: 1.2rem; }
.cambio-final strong { font-size: 1.7rem; }
.tarjeta h3 { font-size: 1rem; margin-top: .6rem; text-align: left; color: var(--gris); }
.existencias { list-style: none; padding: 0; text-align: left; border: 1.5px solid var(--linea); border-radius: 12px; max-height: 170px; overflow-y: auto; }
.existencias li { display: flex; justify-content: space-between; padding: .5rem .9rem; border-bottom: 1px solid var(--linea); }
.existencias li:last-child { border-bottom: 0; }
.existencias strong { color: var(--albahaca); }
.existencias strong.poco { color: #8c1812; }

@media (max-width: 960px) {
  .venta { grid-template-columns: 1fr; }
  .cuenta { position: static; max-height: none; }
}
</style>
