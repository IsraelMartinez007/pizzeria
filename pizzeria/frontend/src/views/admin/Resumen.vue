<script setup>
import { sesion } from '../../auth'

const pendientes = [
  { texto: 'Inicio de sesión con dos vistas', hecho: true },
  { texto: 'Gestión de productos y opciones', hecho: false },
  { texto: 'Venta: comer aquí / a domicilio', hecho: false },
  { texto: 'Ticket de 5 cm', hecho: false },
  { texto: 'Existencias', hecho: false },
  { texto: 'Reportes y corte de caja en PDF', hecho: false },
]
</script>

<template>
  <h1>Hola, {{ sesion.usuario?.nombre }}</h1>
  <p class="sub">Esta es la vista de administrador. Aquí vivirán productos, reportes y existencias.</p>

  <ul class="lista">
    <li v-for="p in pendientes" :key="p.texto" :class="{ hecho: p.hecho }">
      <span class="marca">{{ p.hecho ? '✓' : '' }}</span>{{ p.texto }}
    </li>
  </ul>
</template>

<style scoped>
h1 { font-size: 2.4rem; font-weight: 800; }
.sub { color: var(--gris); margin: .4rem 0 2rem; max-width: 52ch; }
.lista { list-style: none; padding: 0; display: grid; gap: .6rem; max-width: 480px; }
li { display: flex; align-items: center; gap: .8rem; background: #fff; border: 1.5px solid var(--linea); padding: .85rem 1rem; border-radius: var(--radio); }
.marca { width: 24px; height: 24px; border-radius: 50%; border: 2px solid var(--linea); display: grid; place-items: center; font-size: .85rem; color: #fff; }
li.hecho { border-color: var(--albahaca); }
li.hecho .marca { background: var(--albahaca); border-color: var(--albahaca); }
</style>
