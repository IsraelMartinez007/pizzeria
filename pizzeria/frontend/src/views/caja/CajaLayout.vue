<script setup>
import { useRouter } from 'vue-router'
import { sesion, logout } from '../../auth'

const router = useRouter()
async function salir() {
  await logout()
  router.push('/login')
}
</script>

<template>
  <div class="caja">
    <header class="barra">
      <div class="marca">🍕 Pizzería</div>
      <div class="quien">
        <span>{{ sesion.usuario?.nombre }}</span>
        <button class="btn secundario salir" @click="salir">Salir</button>
      </div>
    </header>
    <main><router-view /></main>
  </div>
</template>

<style scoped>
.caja { min-height: 100%; display: flex; flex-direction: column; }
.barra {
  display: flex; justify-content: space-between; align-items: center;
  background: var(--tomate); color: #fff; padding: .8rem 1.4rem;
}
.marca { font-family: var(--fuente-titulo); font-weight: 800; font-size: 1.5rem; }
.quien { display: flex; align-items: center; gap: 1rem; }
.salir { color: #fff; border-color: rgba(255,255,255,.6); min-height: 40px; padding: 0 1rem; }
.salir:hover { background: rgba(255,255,255,.15); }
main { flex: 1; padding: 1.5rem; }
</style>
