<template>
  <div class="min-h-screen flex flex-col lg:flex-row bg-gray-50 dark:bg-gray-900 transition-colors duration-200">
    <!-- Logo Section - Left Side -->
    <div class="w-full lg:w-1/2 bg-gradient-to-br from-blue-600 to-indigo-800 dark:from-blue-700 dark:to-indigo-900 flex items-center justify-center p-6 lg:p-12">
      <div class="text-center">
        <div class="flex justify-center">
          <img src="@/assets/img/logo.png" alt="Logo del Sistema" class="w-24 h-24 lg:w-32 lg:h-32 rounded-xl shadow-2xl object-contain bg-white p-3 lg:p-4" />
        </div>
        <h2 class="mt-6 lg:mt-8 text-2xl lg:text-4xl font-bold text-white text-center">
          Sistema de Facturación
        </h2>
        <p class="mt-3 lg:mt-4 text-lg lg:text-xl text-blue-100 text-center">
          Gestiona tus facturas de manera eficiente
        </p>
        <div class="mt-6 lg:mt-8 text-left hidden lg:block">
          <div class="bg-blue-700 bg-opacity-50 rounded-lg p-4">
            <div class="text-blue-100">
              <div class="font-medium mb-3 text-lg">Credenciales de prueba:</div>
              <div class="space-y-2 text-sm">
                <button
                  class="w-full text-left text-blue-50 hover:bg-blue-800 rounded px-2 py-1 transition-colors"
                  @click="fillCredentials('admin@igmcolombia.com', 'Admin123!')"
                  type="button"
                >
                  <strong>👑 Admin:</strong> admin@igmcolombia.com / Admin123!
                  <span class="ml-2 text-xs bg-blue-900 rounded px-2 py-0.5">Usar</span>
                </button>
                <button
                  class="w-full text-left text-blue-50 hover:bg-blue-800 rounded px-2 py-1 transition-colors"
                  @click="fillCredentials('empleado@igmcolombia.com', 'Empleado123!')"
                  type="button"
                >
                  <strong>👨‍💼 Empleado:</strong> empleado@igmcolombia.com / Empleado123!
                  <span class="ml-2 text-xs bg-blue-900 rounded px-2 py-0.5">Usar</span>
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Form Section - Right Side -->
    <div class="w-full lg:w-1/2 bg-gradient-to-br from-gray-50 to-gray-100 flex items-center justify-center p-6 lg:p-12">
      <div class="max-w-md w-full space-y-6 lg:space-y-8">
        <!-- Alert Messages -->
        <div v-if="error" class="bg-red-50 border border-red-200 rounded-md p-4">
          <div class="flex">
            <i class="bi bi-exclamation-circle text-red-400 mr-2"></i>
            <div class="text-sm text-red-800">{{ error }}</div>
          </div>
        </div>
        
        <!-- Login Form -->
        <div class="bg-white py-8 px-8 shadow-2xl rounded-2xl border border-gray-200">
          <div class="text-center mb-8">
            <h3 class="text-2xl font-bold text-gray-900">Iniciar Sesión</h3>
            <p class="mt-2 text-sm text-gray-600">Ingresa tus credenciales para acceder</p>
          </div>
          <Form @submit="handleLogin" v-slot="{ errors: formErrors }" class="space-y-6">
          <!-- Email Field -->
          <div>
            <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
              Correo Electrónico
            </label>
            <Field
              name="email"
              type="email"
              id="email"
              v-model="form.email"
              :class="[
                'w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors duration-200',
                formErrors.email ? 'border-red-300 focus:ring-red-500' : ''
              ]"
              placeholder="Ingresa tu email"
              rules="required|email"
              autocomplete="email"
              :disabled="loading"
            />
            <ErrorMessage name="email" class="mt-1 text-sm text-red-600" />
          </div>
          
          <!-- Password Field -->
          <div>
            <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
              Contraseña
            </label>
            <div class="relative">
              <Field
                name="password"
                :type="showPassword ? 'text' : 'password'"
                id="password"
                v-model="form.password"
                :class="[
                  'w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors duration-200 pr-10',
                  formErrors.password ? 'border-red-300 focus:ring-red-500' : ''
                ]"
                placeholder="Ingresa tu contraseña"
                rules="required|min:6"
                autocomplete="current-password"
                :disabled="loading"
              />
              <button
                type="button"
                @click="showPassword = !showPassword"
                class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600"
                :disabled="loading"
              >
                <i :class="showPassword ? 'bi bi-eye-slash' : 'bi bi-eye'"></i>
              </button>
            </div>
            <ErrorMessage name="password" class="mt-1 text-sm text-red-600" />
          </div>
          
          <!-- Error Message -->
          <div v-if="authError" class="bg-red-50 border border-red-200 rounded-lg p-3">
            <div class="flex">
              <i class="bi bi-exclamation-triangle text-red-400 mr-2"></i>
              <span class="text-sm text-red-800">{{ authError }}</span>
            </div>
          </div>
          
          <!-- Backend Errors -->
          <div v-if="Object.keys(backendErrors).length > 0" class="bg-red-50 border border-red-200 rounded-lg p-3">
            <div class="flex">
              <i class="bi bi-exclamation-triangle text-red-400 mr-2"></i>
              <div class="text-sm text-red-800">
                <ul class="mb-0">
                  <li v-for="(messages, field) in backendErrors" :key="field">
                    <strong>{{ getFieldLabel(field) }}:</strong> {{ messages[0] }}
                  </li>
                </ul>
              </div>
            </div>
          </div>
              
          <!-- Submit Button -->
          <div>
            <button
              type="submit"
              :disabled="loading || !isFormValid"
              class="w-full flex justify-center py-3 px-4 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 disabled:opacity-50 disabled:cursor-not-allowed transition-colors duration-200"
            >
              <span v-if="loading" class="inline-block w-4 h-4 border-2 border-white border-t-transparent rounded-full animate-spin mr-2"></span>
              Iniciar Sesión
            </button>
          </div>
          
          <!-- Forgot Password Link -->
          <div class="text-center">
            <a href="#" class="text-sm text-gray-600 hover:text-gray-900 transition-colors duration-200">
              ¿Olvidaste tu contraseña?
            </a>
          </div>
        </Form>
        
        <!-- Register Link -->
        <div class="text-center mt-6">
          <div class="text-sm text-gray-600">
            ¿No tienes una cuenta?
            <router-link 
              to="/register" 
              class="font-medium text-blue-600 hover:text-blue-500 transition-colors duration-200 ml-1"
            >
              Regístrate aquí
            </router-link>
          </div>
        </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import { ref, computed } from 'vue'
import { Form, Field, ErrorMessage, useForm } from 'vee-validate'
import { useAuthStore } from '../../stores/auth'

export default {
  name: 'Login',
  components: {
    Form,
    Field,
    ErrorMessage
  },
  setup() {
    const authStore = useAuthStore()
    
    const form = ref({
      email: '',
      password: ''
    })
    
    const backendErrors = ref({})
    const showPassword = ref(false)
    
    const { meta } = useForm()
    
    const loading = computed(() => authStore.loading)
    const authError = computed(() => authStore.error)
    const isFormValid = computed(() => meta.value.valid)
    
    const getFieldLabel = (field) => {
      const labels = {
        email: 'Email',
        password: 'Contraseña'
      }
      return labels[field] || field
    }
    
    const fillCredentials = (email, password) => {
      form.value.email = email
      form.value.password = password
      backendErrors.value = {}
    }
    
    const handleLogin = async (values) => {
      backendErrors.value = {}
      
      try {
        await authStore.login(values)
      } catch (error) {
        console.error('Login failed:', error)
        
        // Handle backend validation errors
        if (error.errors) {
          backendErrors.value = error.errors
        }
      }
    }
    
    return {
      form,
      backendErrors,
      loading,
      authError,
      isFormValid,
      showPassword,
      getFieldLabel,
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

</style>