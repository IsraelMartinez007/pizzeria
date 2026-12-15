<script setup>
import { dinero, fechaHora, METODOS, TIPOS } from '../dinero'


defineProps({ datos: { type: Object, required: true } })
</script>

<template>
  <div class="paneles">
    <section class="panel">
      <h3>Forma de pago</h3>
      <p v-if="!datos.por_metodo.length" class="nada">Sin ventas</p>
      <ul v-else>
        <li v-for="m in datos.por_metodo" :key="m.clave">
          <span>{{ METODOS[m.clave] }} <small>({{ m.n }})</small></span><strong>{{ dinero(m.total) }}</strong>
        </li>
      </ul>
    </section>
    <section class="panel">
      <h3>Servicio</h3>
      <p v-if="!datos.por_tipo.length" class="nada">Sin ventas</p>
      <ul v-else>
        <li v-for="t in datos.por_tipo" :key="t.clave">
          <span>{{ TIPOS[t.clave] }} <small>({{ t.n }})</small></span><strong>{{ dinero(t.total) }}</strong>
        </li>
      </ul>
    </section>
    <section class="panel">
      <h3>Productos vendidos</h3>
      <p v-if="!datos.productos.length" class="nada">Sin ventas</p>
      <ul v-else class="scroll">
        <li v-for="p in datos.productos" :key="p.nombre">
          <span>{{ p.nombre }}</span><strong>{{ p.cantidad }}</strong>
        </li>
      </ul>
    </section>
  </div>

  <section class="caja-tabla">
    <h3>Registro de ventas</h3>
    <p v-if="!datos.ventas.length" class="nada">No hay ventas cobradas en este periodo.</p>
    <div v-else class="envuelve">
      <table>
        <thead>
          <tr><th>Folio</th><th>Fecha y hora</th><th>Servicio</th><th>Mesa / Cliente</th><th>Pago</th><th class="num">Total</th><th></th></tr>
        </thead>
        <tbody>
          <tr v-for="v in datos.ventas" :key="v.id">
            <td>#{{ v.id }}</td>
            <td>{{ fechaHora(v.pagado_en) }}</td>
            <td>{{ TIPOS[v.tipo] }}</td>
            <td>{{ v.detalle || '-' }}</td>
            <td>{{ METODOS[v.metodo] }}</td>
            <td class="num"><strong>{{ dinero(v.total) }}</strong></td>
            <td><router-link :to="'/ticket/' + v.id" target="_blank" class="enlace">Ver ticket</router-link></td>
          </tr>
        </tbody>
      </table>
    </div>
  </section>
</template>

<style scoped>
.paneles { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 1rem; margin-bottom: 1.5rem; }
.panel { background: #fff; border: 1.5px solid var(--linea); border-radius: var(--radio); padding: 1rem 1.1rem; }
h3 { font-size: 1.05rem; margin-bottom: .6rem; }
ul { list-style: none; padding: 0; display: grid; gap: .35rem; }
li { display: flex; justify-content: space-between; gap: 1rem; }
li small { color: var(--gris); }
.scroll { max-height: 170px; overflow-y: auto; }
.nada { color: var(--gris); }
.caja-tabla { background: #fff; border: 1.5px solid var(--linea); border-radius: var(--radio); padding: 1rem 1.1rem; }
.envuelve { overflow-x: auto; }
table { width: 100%; border-collapse: collapse; min-width: 640px; }
th { text-align: left; font-size: .85rem; color: var(--gris); font-weight: 600; padding: .5rem .6rem; border-bottom: 1.5px solid var(--linea); }
td { padding: .55rem .6rem; border-bottom: 1px solid var(--linea); }
tr:last-child td { border-bottom: 0; }
.num { text-align: right; font-variant-numeric: tabular-nums; }
.enlace { color: var(--tomate); font-weight: 600; text-decoration: none; }
</style>
