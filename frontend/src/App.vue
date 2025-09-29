<template>
  <div id="app">
    <router-view />
    <ToastContainer />
  </div>
</template>

<script>
import { onMounted } from 'vue'
import { useAuthStore } from './stores/auth'
import ToastContainer from './components/ui/ToastContainer.vue'

export default {
  name: 'App',
  components: {
    ToastContainer
  },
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