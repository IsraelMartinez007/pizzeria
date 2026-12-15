<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { login, inicioPorRol } from '../auth'
import { puedeInstalar, instalar } from '../instalar'

const router = useRouter()
const correo = ref('')
const password = ref('')
const error = ref('')
const cargando = ref(false)


const icono = import.meta.env.BASE_URL + 'icons/icon-192.png'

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
    <form class="tarjeta" @submit.prevent="entrar">
      <img :src="icono" alt="" class="logo" width="72" height="72" />
      <h1>D'Rufus</h1>
      <p class="sub">Inicia sesión para abrir el turno</p>

      <p v-if="error" class="error" role="alert">{{ error }}</p>

      <div class="campo">
        <label for="correo">Correo</label>
        <input id="correo" v-model="correo" type="email" autocomplete="username" required />
      </div>
      <div class="campo">
        <label for="password">Contraseña</label>
        <input id="password" v-model="password" type="password" autocomplete="current-password" required />
      </div>

      <button class="btn entrar" :disabled="cargando">
        {{ cargando ? 'Entrando…' : 'Entrar' }}
      </button>

      <button v-if="puedeInstalar" type="button" class="instalar" @click="instalar">
        Instalar la app
      </button>
    </form>
  </main>
</template>

<style scoped>
.login {
  min-height: 100%;
  display: grid;
  place-items: center;
  padding: 1.5rem;
  background: var(--masa);
}

.tarjeta {
  width: min(400px, 100%);
  background: #fff;
  border: 1.5px solid var(--linea);
  border-top: 6px solid var(--tomate);
  border-radius: 20px;
  padding: 2rem 1.8rem 1.8rem;
  box-shadow: 0 10px 30px rgba(38, 33, 29, 0.08);
  text-align: center;
}

.logo {
  width: 72px;
  height: 72px;
  border-radius: 18px;
  margin-bottom: 0.8rem;
}

h1 {
  font-size: 2.4rem;
  font-weight: 800;
  color: var(--tomate);
}

.sub {
  color: var(--gris);
  margin: 0.3rem 0 1.5rem;
}

.campo {
  text-align: left;
}

.entrar {
  width: 100%;
  margin-top: 0.3rem;
}

.instalar {
  margin-top: 1rem;
  background: none;
  border: 0;
  color: var(--gris);
  text-decoration: underline;
  cursor: pointer;
  min-height: 40px;
}
</style>