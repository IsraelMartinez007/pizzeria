<script setup>
import { ref } from 'vue'
import { api } from '../../api'

const props = defineProps({ todos: { type: Array, default: () => [] } })
const emit = defineEmits(['guardado'])

const dlg = ref(null)
const producto = ref(null)
const grupos = ref([])
const copiarDe = ref('')
const error = ref('')
const guardando = ref(false)


const limpiar = (gs) =>
  gs.map((g) => ({
    nombre: g.nombre,
    tipo: g.tipo,
    obligatorio: g.obligatorio,
    opciones: g.opciones.map((o) => ({ nombre: o.nombre, precio_extra: o.precio_extra })),
  }))

function abrir(p) {
  producto.value = p
  grupos.value = limpiar(p.grupos || [])
  copiarDe.value = ''
  error.value = ''
  dlg.value.showModal()
}

const agregarGrupo = () => grupos.value.push({ nombre: '', tipo: 'unica', obligatorio: false, opciones: [{ nombre: '', precio_extra: 0 }] })
const quitarGrupo = (i) => grupos.value.splice(i, 1)
const agregarOpcion = (g) => g.opciones.push({ nombre: '', precio_extra: 0 })
const quitarOpcion = (g, i) => g.opciones.splice(i, 1)

function copiar() {
  const origen = props.todos.find((p) => p.id === copiarDe.value)
  if (origen) grupos.value = limpiar(origen.grupos)
}

async function guardar() {
  guardando.value = true
  error.value = ''
  try {
    const gs = grupos.value.map((g) => ({
      ...g,
      opciones: g.opciones.map((o) => ({ ...o, precio_extra: Number(o.precio_extra) || 0 })),
    }))
    await api('opciones.php', { method: 'PUT', body: { producto_id: producto.value.id, grupos: gs } })
    dlg.value.close()
    emit('guardado')
  } catch (e) {
    error.value = e.message
  } finally {
    guardando.value = false
  }
}

defineExpose({ abrir })
</script>

<template>
  <dialog ref="dlg">
    <form v-if="producto" @submit.prevent="guardar">
      <h2>Opciones de {{ producto.nombre }}</h2>
      <p class="ayuda">
        Ejemplo: grupo «Tamaño» (elige una, obligatorio) con Chica +$0 y Grande +$80.
        El precio extra se suma al precio base del producto.
      </p>

      <p v-if="error" class="error" role="alert">{{ error }}</p>

      <div class="copiar">
        <select v-model.number="copiarDe" aria-label="Copiar opciones de otro producto">
          <option value="">Copiar opciones de otro producto…</option>
          <option v-for="p in todos.filter((x) => x.id !== producto.id && x.grupos.length)" :key="p.id" :value="p.id">{{ p.nombre }}</option>
        </select>
        <button type="button" class="btn secundario chico" :disabled="!copiarDe" @click="copiar">Copiar</button>
      </div>

      <p v-if="!grupos.length" class="vacio">Este producto no tiene opciones: se vende con un solo toque.</p>

      <fieldset v-for="(g, gi) in grupos" :key="gi" class="grupo">
        <div class="cab-grupo">
          <input v-model="g.nombre" placeholder="Nombre del grupo (Tamaño, Extras…)" maxlength="40" required aria-label="Nombre del grupo" />
          <select v-model="g.tipo" aria-label="Tipo de grupo">
            <option value="unica">Elige una</option>
            <option value="multiple">Elige varias</option>
          </select>
          <button type="button" class="x" aria-label="Quitar grupo" @click="quitarGrupo(gi)">🗑</button>
        </div>
        <label class="oblig"><input v-model="g.obligatorio" type="checkbox" /> Obligatorio</label>

        <div v-for="(o, oi) in g.opciones" :key="oi" class="fila-op">
          <input v-model="o.nombre" placeholder="Opción" maxlength="60" required aria-label="Nombre de la opción" />
          <span class="mas">+$</span>
          <input v-model="o.precio_extra" type="number" min="0" step="0.5" aria-label="Precio extra" />
          <button type="button" class="x" aria-label="Quitar opción" @click="quitarOpcion(g, oi)">✕</button>
        </div>
        <button type="button" class="btn secundario chico" @click="agregarOpcion(g)">+ Opción</button>
      </fieldset>

      <button type="button" class="btn secundario" @click="agregarGrupo">+ Agregar grupo</button>

      <div class="botones">
        <button type="button" class="btn secundario" @click="dlg.close()">Cancelar</button>
        <button class="btn" :disabled="guardando">{{ guardando ? 'Guardando…' : 'Guardar opciones' }}</button>
      </div>
    </form>
  </dialog>
</template>

<style scoped>
dialog { border: 0; border-radius: 20px; padding: 1.6rem; width: min(560px, calc(100% - 1.5rem)); max-height: calc(100vh - 2rem); margin: auto; box-shadow: 0 20px 50px rgba(0,0,0,.3); }
dialog::backdrop { background: rgba(38, 33, 29, .55); }
h2 { font-size: 1.5rem; margin-bottom: .4rem; }
.ayuda { color: var(--gris); font-size: .92rem; margin-bottom: 1rem; }
.copiar { display: flex; gap: .5rem; margin-bottom: 1rem; }
select, .grupo input:not([type='checkbox']) { min-height: 44px; padding: 0 .8rem; border: 1.5px solid var(--linea); border-radius: 10px; background: #fff; }
.copiar select { flex: 1; }
.vacio { color: var(--gris); background: var(--masa); border-radius: 12px; padding: 1rem; margin-bottom: 1rem; }
.grupo { border: 1.5px solid var(--linea); border-radius: 14px; padding: .9rem; margin: 0 0 .9rem; display: grid; gap: .5rem; }
.cab-grupo { display: grid; grid-template-columns: 1fr auto auto; gap: .5rem; }
.oblig { display: flex; align-items: center; gap: .5rem; font-size: .95rem; }
.fila-op { display: grid; grid-template-columns: 1fr auto 90px auto; gap: .4rem; align-items: center; }
.mas { color: var(--gris); }
.x { width: 40px; height: 40px; border: 0; background: none; cursor: pointer; border-radius: 10px; }
.x:hover { background: #fdeceb; }
.chico { min-height: 40px; padding: 0 1rem; justify-self: start; }
.botones { display: flex; justify-content: flex-end; gap: .6rem; margin-top: 1.2rem; }
</style>
