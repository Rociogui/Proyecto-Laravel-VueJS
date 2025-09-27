<template>
  <div class="login">
    <h2>Iniciar sesión</h2>
    <form @submit.prevent="submit">
      <div>
        <label>Email</label>
        <input v-model="email" type="email" required />
      </div>
      <div>
        <label>Contraseña</label>
        <input v-model="password" type="password" required />
      </div>
      <button type="submit">Entrar</button>
      <p v-if="error" style="color:red">{{ error }}</p>
    </form>
  </div>
</template>

<script setup>
import { ref } from 'vue';
import { login } from '../services/auth';
import { useRouter } from 'vue-router';

const email = ref('');
const password = ref('');
const error = ref(null);
const router = useRouter();

async function submit() {
  error.value = null;
  try {
    await login({ email: email.value, password: password.value });
    // redirige a la ruta principal de la app
    router.push('/');
  } catch (e) {
    error.value = e.response?.data?.message || 'Error en credenciales';
  }
}
</script>
