<template>
  <div style="text-align:center; margin-top:50px;">
    <h1>Bienvenido — Home (protegido)</h1>
    <p>Esta es la página protegida por token (solo accesible si estás autenticado).</p>
    <button @click="count++">Clicks: {{ count }}</button>
    <div style="margin-top:20px;">
      <button @click="logout">Cerrar sesión</button>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue';
const count = ref(0);

function logout() {
  localStorage.removeItem('token');
  window.location.href = '/login';
}
</script>
