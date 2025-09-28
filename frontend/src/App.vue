<template>
  <div id="app">
    <router-view />
  </div>
</template>

<script>
import { onMounted } from 'vue'
import { useAuthStore } from './stores/auth'

export default {
  name: 'App',
  setup() {
    const authStore = useAuthStore()
    
    onMounted(() => {
      // Initialize authentication on app load
      authStore.initializeAuth()
    })
  }
}
</script>

<style>
#app {
  min-height: 100vh;
}

.main-content {
  padding-top: 20px;
}
</style>