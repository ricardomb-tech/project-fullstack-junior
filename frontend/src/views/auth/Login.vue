<template>
  <div class="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-100 flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8">
      <!-- Logo and Title Section -->
      <div class="text-center">
        <div class="flex justify-center">
          <div class="w-20 h-20 bg-gradient-to-r from-blue-600 to-indigo-600 rounded-xl flex items-center justify-center shadow-lg">
            <i class="bi bi-receipt-cutoff text-white text-3xl"></i>
          </div>
        </div>
        <h2 class="mt-6 text-3xl font-bold text-gray-900">
          Sistema de Facturación
        </h2>
        <p class="mt-2 text-sm text-gray-600">
          Inicia sesión para acceder a tu cuenta
        </p>
      </div>
      
      <!-- Alert Messages -->
      <div v-if="error" class="bg-red-50 border border-red-200 rounded-md p-4">
        <div class="flex">
          <i class="bi bi-exclamation-circle text-red-400 mr-2"></i>
          <div class="text-sm text-red-800">{{ error }}</div>
        </div>
      </div>
      
      <!-- Credentials Helper -->
      <div class="bg-blue-50 border border-blue-200 rounded-md p-4">
        <div class="text-sm text-blue-800">
          <div class="font-medium mb-2">Credenciales de prueba:</div>
          <div class="space-y-1">
            <div><strong>Admin:</strong> admin@igmcolombia.com / Admin123!</div>
            <div><strong>Usuario:</strong> maria.gonzalez@igmcolombia.com / User123!</div>
          </div>
        </div>
      </div>
      
      <!-- Login Form -->
      <div class="bg-white py-8 px-6 shadow-xl rounded-xl border border-gray-100">
        <form @submit.prevent="handleLogin" class="space-y-6">
          <!-- Email Field -->
          <div>
            <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
              Correo Electrónico
            </label>
            <input
              type="email"
              id="email"
              v-model="form.email"
              :class="[
                'input-field',
                errors.email ? 'error' : ''
              ]"
              placeholder="Ingresa tu email"
              required
              autocomplete="email"
              :disabled="loading"
            >
            <div v-if="errors.email" class="mt-1 text-sm text-red-600">
              {{ errors.email }}
            </div>
          </div>
          
          <!-- Password Field -->
          <div>
            <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
              Contraseña
            </label>
            <div class="relative">
              <input
                :type="showPassword ? 'text' : 'password'"
                id="password"
                v-model="form.password"
                :class="[
                  'w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors duration-200 pr-10',
                  errors.password ? 'border-red-300 focus:ring-red-500' : ''
                ]"
                placeholder="Ingresa tu contraseña"
                required
                autocomplete="current-password"
                :disabled="loading"
              >
              <button
                type="button"
                @click="showPassword = !showPassword"
                class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600"
                :disabled="loading"
              >
                <i :class="showPassword ? 'bi bi-eye-slash' : 'bi bi-eye'"></i>
              </button>
            </div>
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
          <div class="cursor-pointer hover:bg-gray-50 p-2 rounded" @click="fillCredentials('admin@gmail.com', 'Admin123!')">
            <div class="text-gray-500 mb-1">Admin:</div>
            <div class="text-gray-800 font-mono">admin@gmail.com</div>
            <div class="text-gray-800 font-mono">Admin123!</div>
          </div>
          <div class="cursor-pointer hover:bg-gray-50 p-2 rounded" @click="fillCredentials('user1@gmail.com', 'User123!')">
            <div class="text-gray-500 mb-1">User:</div>
            <div class="text-gray-800 font-mono">user1@gmail.com</div>
            <div class="text-gray-800 font-mono">User123!</div>
          </div>
        </div>
        <div class="text-xs text-gray-500 mt-2 text-center">
          Click en las credenciales para autocompletar
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import { ref, computed } from 'vue'
import { useAuthStore } from '../../stores/auth'

export default {
  name: 'Login',
  setup() {
    const authStore = useAuthStore()
    
    const form = ref({
      email: '',
      password: ''
    })
    
    const errors = ref({})
    
    const showPassword = ref(false)
    
    const loading = computed(() => authStore.loading)
    const authError = computed(() => authStore.error)
    
    const fillCredentials = (email, password) => {
      form.value.email = email
      form.value.password = password
      errors.value = {}
    }
    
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
      showPassword,
      handleLogin,
      fillCredentials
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