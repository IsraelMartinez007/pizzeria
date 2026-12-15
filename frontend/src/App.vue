<script setup>
import { ref, onMounted, onUnmounted } from 'vue'

// Aviso cuando se pierde la conexión
const enLinea = ref(navigator.onLine)
const subir = () => (enLinea.value = true)
const bajar = () => (enLinea.value = false)
onMounted(() => {
  window.addEventListener('online', subir)
  window.addEventListener('offline', bajar)
})
onUnmounted(() => {
  window.removeEventListener('online', subir)
  window.removeEventListener('offline', bajar)
})
</script>

<template>
  <p v-if="!enLinea" class="sin-red" role="status">
    Sin conexión. Puedes ver la app, pero no registrar ventas hasta que vuelva la conexión.
  </p>
  <router-view />
</template>

<style>
.sin-red {
  position: fixed; top: 0; left: 0; right: 0; z-index: 100; text-align: center;
  background: #6b4a00; color: #fff; padding: .55rem 1rem; font-size: .92rem;
}
</style>
