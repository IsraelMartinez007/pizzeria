<script setup>
import { useRouter } from 'vue-router'
import { sesion, logout } from '../../auth'

const router = useRouter()
// Las secciones se irán activando día a día
const secciones = [
  { nombre: 'Resumen', ruta: '/admin', activa: true },
  { nombre: 'Productos', ruta: '/admin/productos', activa: true },
  { nombre: 'Reportes de ventas', activa: false },
  { nombre: 'Existencias', activa: false },
  { nombre: 'Usuarios', activa: false },
]

async function salir() {
  await logout()
  router.push('/login')
}
</script>

<template>
  <div class="admin">
    <aside class="lateral">
      <div class="marca">🍕 <strong>Pizzería</strong><small>Administración</small></div>

      <nav>
        <template v-for="s in secciones" :key="s.nombre">
          <router-link v-if="s.activa" :to="s.ruta" class="enlace" exact-active-class="actual">{{ s.nombre }}</router-link>
          <span v-else class="enlace pronto">{{ s.nombre }}</span>
        </template>
      </nav>

      <div class="pie">
        <span>{{ sesion.usuario?.nombre }}</span>
        <button class="salir" @click="salir">Cerrar sesión</button>
      </div>
    </aside>

    <main class="contenido"><router-view /></main>
  </div>
</template>

<style scoped>
.admin { display: grid; grid-template-columns: 250px 1fr; min-height: 100%; }
.lateral {
  background: var(--albahaca); color: #fff; padding: 1.5rem 1rem;
  display: flex; flex-direction: column; gap: 1.5rem;
}
.marca { display: grid; font-size: 1.4rem; padding: 0 .6rem; }
.marca strong { font-family: var(--fuente-titulo); font-size: 1.5rem; }
.marca small { opacity: .7; font-size: .85rem; }
nav { display: grid; gap: .25rem; }
.enlace { padding: .7rem .8rem; border-radius: 10px; color: #dbe8de; text-decoration: none; }
.enlace.actual { background: rgba(255,255,255,.16); color: #fff; font-weight: 600; }
.enlace.pronto { opacity: .45; cursor: not-allowed; }
.pie { margin-top: auto; display: grid; gap: .5rem; padding: 0 .6rem; font-size: .95rem; }
.salir { background: none; border: 1.5px solid rgba(255,255,255,.4); color: #fff; border-radius: 10px; min-height: 42px; cursor: pointer; }
.salir:hover { background: rgba(255,255,255,.12); }
.contenido { padding: 2rem 2.5rem; background: var(--masa); overflow: auto; }

@media (max-width: 800px) {
  .admin { grid-template-columns: 1fr; }
  .lateral { flex-direction: row; flex-wrap: wrap; align-items: center; padding: 1rem; }
  nav { display: flex; flex-wrap: wrap; width: 100%; order: 3; }
  .pie { margin: 0 0 0 auto; }
  .contenido { padding: 1.2rem; }
}
</style>
