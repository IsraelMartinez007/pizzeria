<script setup>
// Hoy son botones de adorno; mañana abrirán la pantalla de venta.
</script>

<template>
  <section class="inicio">
    <h1>Nueva cuenta</h1>
    <p class="sub">Elige cómo se va a atender.</p>

    <div class="opciones">
      <button class="opcion">
        <span class="icono">🍽️</span>
        <strong>Comer aquí</strong>
        <small>Cuenta abierta hasta que el cliente pague</small>
      </button>
      <button class="opcion domicilio">
        <span class="icono">🛵</span>
        <strong>A domicilio</strong>
        <small>Con dirección y costo de envío</small>
      </button>
    </div>

    <h2>Cuentas abiertas</h2>
    <p class="vacio">No hay cuentas abiertas. Toca una opción de arriba para empezar.</p>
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
.opcion.domicilio:hover { border-color: var(--albahaca); }
.icono { font-size: 2.6rem; }
.opcion strong { font-family: var(--fuente-titulo); font-size: 1.6rem; }
.opcion small { color: var(--gris); }
h2 { font-size: 1.3rem; margin-bottom: .6rem; }
.vacio { color: var(--gris); background: #fff; border: 1.5px dashed var(--linea); border-radius: var(--radio); padding: 1.2rem; }
@media (max-width: 560px) { .opciones { grid-template-columns: 1fr; } }
</style>
