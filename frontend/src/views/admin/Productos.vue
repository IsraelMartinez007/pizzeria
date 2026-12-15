<script setup>
import { ref, reactive, computed, onMounted } from 'vue'
import { api } from '../../api'
import OpcionesDialog from './OpcionesDialog.vue'

// los daos 
const productos = ref([])
const categorias = ref([])
const filtro = ref(0)            
const cargando = ref(true)
const error = ref('')
const errorForm = ref('')
const guardando = ref(false)
const dialogo = ref(null)        
const opciones = ref(null)       

const vacio = () => ({ id: null, categoria_id: '', nombre: '', descripcion: '', precio: '', existencia: 0 })
const form = reactive(vacio())

const dinero = new Intl.NumberFormat('es-MX', { style: 'currency', currency: 'MXN' })

// Productos que se muestran según la categoría elegida
const visibles = computed(() => {
  const lista = Array.isArray(productos.value) ? productos.value : []
  return filtro.value === 0 ? lista : lista.filter((p) => p.categoria_id === filtro.value)
})

async function cargar() {
  try {
    const datos = await api('productos.php')
    productos.value = Array.isArray(datos?.productos) ? datos.productos : []
    categorias.value = Array.isArray(datos?.categorias) ? datos.categorias : []
    error.value = ''
  } catch (e) {
    productos.value = []
    categorias.value = []
    error.value = e.message
  } finally {
    cargando.value = false
  }
}

function abrir(p = null) {
  Object.assign(form, vacio())
  if (p) {
    form.id = p.id
    form.categoria_id = p.categoria_id
    form.nombre = p.nombre
    form.descripcion = p.descripcion || ''
    form.precio = p.precio
    form.existencia = p.existencia
  }
  errorForm.value = ''
  dialogo.value?.showModal()
}

async function guardar() {
  guardando.value = true
  errorForm.value = ''
  try {
    await api('productos.php', { method: form.id ? 'PUT' : 'POST', body: { ...form } })
    dialogo.value?.close()
    await cargar()
  } catch (e) {
    errorForm.value = e.message
  } finally {
    guardando.value = false
  }
}

async function eliminar(p) {
  if (!confirm(`¿Eliminar "${p.nombre}"?`)) return
  try {
    await api('productos.php?id=' + p.id, { method: 'DELETE' })
    await cargar()
  } catch (e) {
    error.value = e.message
  }
}

onMounted(cargar)
</script>

<template>
  <header class="encabezado">
    <div>
      <h1>Productos</h1>
      <p class="sub">Lo que agregues aquí es lo que el cajero podrá vender.</p>
    </div>
    <button class="btn" @click="abrir()">Nuevo producto</button>
  </header>

  <p v-if="error" class="error" role="alert">{{ error }}</p>

  <div class="filtros">
    <button class="chip" :class="{ activo: filtro === 0 }" @click="filtro = 0">
      Todos ({{ productos?.length ?? 0 }})
    </button>
    <button
      v-for="c in (categorias || [])" :key="c.id"
      class="chip" :class="{ activo: filtro === c.id }" @click="filtro = c.id"
    >
      {{ c.nombre }} ({{ (productos || []).filter((p) => p.categoria_id === c.id).length }})
    </button>
  </div>

  <p v-if="cargando" class="vacio">Cargando productos…</p>
  <p v-else-if="!(visibles?.length)" class="vacio">
    No hay productos en esta categoría. Agrega el primero con «Nuevo producto».
  </p>

  <div v-else class="tabla-caja">
    <table>
      <thead>
        <tr><th>Producto</th><th>Categoría</th><th class="num">Precio</th><th class="num">Existencia</th><th></th></tr>
      </thead>
      <tbody>
        <tr v-for="p in (visibles || [])" :key="p.id">
          <td>
            <strong>{{ p.nombre }}</strong>
            <small v-if="p.descripcion">{{ p.descripcion }}</small>
            <small v-if="p.grupos?.length" class="opc">Opciones: {{ p.grupos.map((g) => g.nombre).join(' · ') }}</small>
          </td>
          <td>{{ p.categoria }}</td>
          <td class="num">{{ dinero.format(p.precio ?? 0) }}</td>
          <td class="num">
            <span :class="['stock', { poco: (p.existencia ?? 0) <= 5 }]">{{ p.existencia ?? 0 }}</span>
          </td>
          <td class="acciones">
            <button class="btn secundario chico" @click="opciones?.abrir(p)">Opciones</button>
            <button class="btn secundario chico" @click="abrir(p)">Editar</button>
            <button class="btn secundario chico peligro" @click="eliminar(p)">Eliminar</button>
          </td>
        </tr>
      </tbody>
    </table>
  </div>

  <OpcionesDialog ref="opciones" :todos="productos || []" @guardado="cargar" />

  <dialog ref="dialogo">
    <form @submit.prevent="guardar">
      <h2>{{ form.id ? 'Editar producto' : 'Nuevo producto' }}</h2>

      <p v-if="errorForm" class="error" role="alert">{{ errorForm }}</p>

      <div class="campo">
        <label for="nombre">Nombre</label>
        <input id="nombre" v-model="form.nombre" maxlength="80" required />
      </div>

      <div class="campo">
        <label for="categoria">Categoría</label>
        <select id="categoria" v-model.number="form.categoria_id" required>
          <option value="" disabled>Elige una categoría</option>
          <option v-for="c in (categorias || [])" :key="c.id" :value="c.id">{{ c.nombre }}</option>
        </select>
      </div>

      <div class="campo">
        <label for="descripcion">Descripción (opcional)</label>
        <input id="descripcion" v-model="form.descripcion" maxlength="200" />
      </div>

      <div class="doble">
        <div class="campo">
          <label for="precio">Precio</label>
          <input id="precio" v-model.number="form.precio" type="number" min="0" step="0.01" required />
        </div>
        <div class="campo">
          <label for="existencia">Existencia</label>
          <input id="existencia" v-model.number="form.existencia" type="number" min="0" step="1" required />
        </div>
      </div>

      <div class="botones">
        <button type="button" class="btn secundario" @click="dialogo?.close()">Cancelar</button>
        <button class="btn" :disabled="guardando">{{ guardando ? 'Guardando…' : 'Guardar producto' }}</button>
      </div>
    </form>
  </dialog>
</template>

<style scoped>
.encabezado { display: flex; justify-content: space-between; align-items: flex-start; gap: 1rem; flex-wrap: wrap; margin-bottom: 1.5rem; }
h1 { font-size: 2.2rem; font-weight: 800; }
.sub { color: var(--gris); }

.filtros { display: flex; flex-wrap: wrap; gap: .5rem; margin-bottom: 1.2rem; }
.chip {
  min-height: 40px; padding: 0 1rem; border-radius: 999px; cursor: pointer;
  background: #fff; border: 1.5px solid var(--linea);
}
.chip.activo { background: var(--albahaca); border-color: var(--albahaca); color: #fff; font-weight: 600; }

.vacio { color: var(--gris); background: #fff; border: 1.5px dashed var(--linea); border-radius: var(--radio); padding: 1.2rem; }

.tabla-caja { background: #fff; border: 1.5px solid var(--linea); border-radius: var(--radio); overflow-x: auto; }
table { width: 100%; border-collapse: collapse; min-width: 760px; }
th { text-align: left; font-size: .9rem; color: var(--gris); font-weight: 600; padding: .8rem 1rem; border-bottom: 1.5px solid var(--linea); }
td { padding: .8rem 1rem; border-bottom: 1px solid var(--linea); vertical-align: middle; }
tr:last-child td { border-bottom: 0; }
td small { display: block; color: var(--gris); }
td small.opc { color: var(--albahaca); }
.num { text-align: right; font-variant-numeric: tabular-nums; }
.stock { display: inline-block; min-width: 2.2rem; padding: .1rem .6rem; border-radius: 999px; background: #e4efe6; color: var(--albahaca); font-weight: 600; text-align: center; }
.stock.poco { background: #fdeceb; color: #8c1812; }
.acciones { white-space: nowrap; text-align: right; }
.chico { min-height: 38px; padding: 0 .9rem; margin-left: .4rem; }
.peligro { color: #8c1812; }

dialog { border: 0; border-radius: 20px; padding: 1.8rem; width: min(460px, calc(100% - 2rem)); margin: auto; box-shadow: 0 20px 50px rgba(0,0,0,.3); }
dialog::backdrop { background: rgba(38, 33, 29, .55); }
dialog h2 { font-size: 1.6rem; margin-bottom: 1.2rem; }
.campo select { min-height: 50px; padding: 0 .8rem; border: 1.5px solid var(--linea); border-radius: 12px; background: #fff; }
.campo select:focus { border-color: var(--tomate); outline: none; box-shadow: 0 0 0 3px rgba(200,40,30,.18); }
.doble { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
.botones { display: flex; justify-content: flex-end; gap: .6rem; margin-top: .5rem; }
</style>