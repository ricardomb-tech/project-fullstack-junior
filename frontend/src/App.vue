<template>
  <div id="app" class="min-h-screen bg-gray-50">
    <nav class="bg-white shadow-sm border-b">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
          <div class="flex items-center">
            <router-link to="/" class="text-xl font-bold text-gray-900">
              Billing App
            </router-link>
          </div>
          <div class="flex items-center space-x-4" v-if="isAuthenticated">
            <router-link to="/invoices" class="text-gray-700 hover:text-gray-900">Invoices</router-link>
            <router-link to="/clients" class="text-gray-700 hover:text-gray-900">Clients</router-link>
            <router-link to="/users" class="text-gray-700 hover:text-gray-900">Users</router-link>
            <button @click="logout" class="text-red-600 hover:text-red-800">Logout</button>
          </div>
          <div class="flex items-center space-x-4" v-else>
            <router-link to="/login" class="text-gray-700 hover:text-gray-900">Login</router-link>
            <router-link to="/register" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">Register</router-link>
          </div>
        </div>
      </div>
    </nav>
    
    <main class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
      <router-view />
    </main>
  </div>
</template>

<script>
import { useAuthStore } from './stores/auth'
import { computed } from 'vue'

export default {
  name: 'App',
  setup() {
    const authStore = useAuthStore()
    
    const isAuthenticated = computed(() => authStore.isAuthenticated)
    
    const logout = () => {
      authStore.logout()
    }
    
    return {
      isAuthenticated,
      logout
    }
  }
}
</script>