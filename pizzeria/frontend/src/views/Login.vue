<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { login, inicioPorRol } from '../auth'

const router = useRouter()
const correo = ref('')
const password = ref('')
const error = ref('')
const cargando = ref(false)

async function entrar() {
  error.value = ''
  cargando.value = true
  try {
    const usuario = await login(correo.value, password.value)
    router.push(inicioPorRol(usuario.rol))
  } catch (e) {
    error.value = e.message
  } finally {
    cargando.value = false
  }
}
</script>

<template>
  <main class="login">
    <section class="mantel" aria-hidden="true">
      <div class="sello">
        <span class="pizza">🍕</span>
        <h1>Pizzería</h1>
        <p>Pizzas · Alitas · Refrescos</p>
      </div>
    </section>

    <section class="panel">
      <form @submit.prevent="entrar" class="formulario">
        <h2>Bienvenido</h2>
        <p class="sub">Entra para abrir el turno.</p>

        <p v-if="error" class="error" role="alert">{{ error }}</p>

        <div class="campo">
          <label for="correo">Correo</label>
          <input id="correo" v-model="correo" type="email" autocomplete="username" required />
        </div>
        <div class="campo">
          <label for="password">Contraseña</label>
          <input id="password" v-model="password" type="password" autocomplete="current-password" required />
        </div>

        <button class="btn" style="width:100%" :disabled="cargando">
          {{ cargando ? 'Entrando…' : 'Entrar' }}
        </button>
      </form>
    </section>
  </main>
</template>

<style scoped>
.login { display: grid; grid-template-columns: 1.1fr 1fr; min-height: 100%; }

/* Mantel de cuadros de pizzería: la única decoración fuerte de la pantalla */
.mantel {
  display: grid; place-items: center;
  background-color: var(--tomate);
  background-image:
    linear-gradient(90deg, rgba(255,255,255,.32) 50%, transparent 50%),
    linear-gradient(rgba(255,255,255,.32) 50%, transparent 50%);
  background-size: 64px 64px;
}
.sello {
  background: var(--masa); padding: 2.5rem 3rem; border-radius: 28px;
  text-align: center; box-shadow: 0 18px 40px rgba(60,10,5,.35);
}
.pizza { font-size: 4rem; display: block; }
.sello h1 { font-size: 3.4rem; font-weight: 800; color: var(--tomate); }
.sello p { color: var(--gris); margin-top: .4rem; }

.panel { display: grid; place-items: center; padding: 2rem; }
.formulario { width: min(380px, 100%); }
.formulario h2 { font-size: 2.2rem; font-weight: 800; }
.sub { color: var(--gris); margin: .3rem 0 1.6rem; }

@media (max-width: 760px) {
  .login { grid-template-columns: 1fr; grid-template-rows: 200px 1fr; }
  .sello { padding: 1rem 1.6rem; border-radius: 20px; }
  .pizza { font-size: 2.2rem; }
  .sello h1 { font-size: 2rem; }
  .sello p { display: none; }
}
</style>
