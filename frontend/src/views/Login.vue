<template>
  <div class="min-h-screen bg-gray-50 flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8">
      <!-- Logo and Title Section -->
      <div class="text-center">
        <div class="flex justify-center">
          <div class="w-16 h-16 bg-blue-600 rounded-lg flex items-center justify-center">
            <i class="bi bi-receipt-cutoff text-white text-2xl"></i>
          </div>
        </div>
        <h2 class="mt-6 text-3xl font-bold text-gray-900">
          Billing System
        </h2>
      </div>
      
      <!-- Login Form -->
      <div class="bg-white py-8 px-6 shadow-lg rounded-lg">
        <form @submit.prevent="handleLogin" class="space-y-6">
          <!-- Email Field -->
          <div>
            <input
              type="email"
              id="email"
              v-model="form.email"
              :class="[
                'input-field',
                errors.email ? 'error' : ''
              ]"
              placeholder="Email"
              required
              autocomplete="email"
            >
            <div v-if="errors.email" class="mt-1 text-sm text-red-600">
              {{ errors.email }}
            </div>
          </div>
          
          <!-- Password Field -->
          <div>
            <input
              type="password"
              id="password"
              v-model="form.password"
              :class="[
                'input-field',
                errors.password ? 'error' : ''
              ]"
              placeholder="Password"
              required
              autocomplete="current-password"
            >
            <div v-if="errors.password" class="mt-1 text-sm text-red-600">
              {{ errors.password }}
            </div>
          </div>
          
          <!-- Error Message -->
          <div v-if="authError" class="bg-red-50 border border-red-200 rounded-lg p-3">
            <div class="flex">
              <i class="bi bi-exclamation-triangle text-red-400 mr-2"></i>
              <span class="text-sm text-red-800">{{ authError }}</span>
            </div>
          </div>
              
          <!-- Submit Button -->
          <div>
            <button
              type="submit"
              :disabled="loading"
              class="w-full flex justify-center py-3 px-4 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 disabled:opacity-50 disabled:cursor-not-allowed transition-colors duration-200"
            >
              <span v-if="loading" class="inline-block w-4 h-4 border-2 border-white border-t-transparent rounded-full animate-spin mr-2"></span>
              Log in
            </button>
          </div>
          
          <!-- Forgot Password Link -->
          <div class="text-center">
            <a href="#" class="text-sm text-gray-600 hover:text-gray-900 transition-colors duration-200">
              Forgot password?
            </a>
          </div>
        </form>
      </div>
      
      <!-- Demo Credentials -->
      <div class="bg-white p-4 rounded-lg shadow-sm border">
        <h6 class="text-sm font-medium text-gray-900 mb-3">Demo Credentials</h6>
        <div class="grid grid-cols-2 gap-4 text-xs">
          <div>
            <div class="text-gray-500 mb-1">Admin:</div>
            <div class="text-gray-800">admin@example.com</div>
            <div class="text-gray-800">password</div>
          </div>
          <div>
            <div class="text-gray-500 mb-1">User:</div>
            <div class="text-gray-800">user@example.com</div>
            <div class="text-gray-800">password</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import { ref, computed } from 'vue'
import { useAuthStore } from '../stores/auth'

export default {
  name: 'Login',
  setup() {
    const authStore = useAuthStore()
    
    const form = ref({
      email: '',
      password: ''
    })
    
    const errors = ref({})
    
    const loading = computed(() => authStore.loading)
    const authError = computed(() => authStore.error)
    
    const validateForm = () => {
      errors.value = {}
      
      if (!form.value.email) {
        errors.value.email = 'Email is required'
      } else if (!/\S+@\S+\.\S+/.test(form.value.email)) {
        errors.value.email = 'Email is invalid'
      }
      
      if (!form.value.password) {
        errors.value.password = 'Password is required'
      } else if (form.value.password.length < 6) {
        errors.value.password = 'Password must be at least 6 characters'
      }
      
      return Object.keys(errors.value).length === 0
    }
    
    const handleLogin = async () => {
      if (!validateForm()) return
      
      try {
        await authStore.login(form.value)
      } catch (error) {
        // Error is handled by the store
        console.error('Login failed:', error)
      }
    }
    
    return {
      form,
      errors,
      loading,
      authError,
      handleLogin
    }
  }
}
</script>

<style scoped>
/* Custom spinner animation for the loading button */
@keyframes spin {
  to {
    transform: rotate(360deg);
  }
}

.animate-spin {
  animation: spin 1s linear infinite;
}

/* Additional custom styles if needed */
</style>