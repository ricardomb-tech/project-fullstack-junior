<template>
  <div id="app">
    <Navbar v-if="isAuthenticated" />
    <main :class="{ 'container-fluid': isAuthenticated, 'container': !isAuthenticated }">
      <router-view />
    </main>
  </div>
</template>

<script>
import { computed } from 'vue'
import { useAuthStore } from './stores/auth'
import Navbar from './components/Navbar.vue'

export default {
  name: 'App',
  components: {
    Navbar
  },
  setup() {
    const authStore = useAuthStore()
    
    // Check if user is authenticated on app load
    authStore.checkAuth()
    
    const isAuthenticated = computed(() => authStore.isAuthenticated)
    
    return {
      isAuthenticated
    }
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