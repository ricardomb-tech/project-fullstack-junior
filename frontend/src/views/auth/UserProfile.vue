<template>
  <div class="max-w-4xl mx-auto">
    <!-- Header -->
    <div class="mb-8">
      <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:text-3xl sm:truncate">
        Mi Perfil
      </h2>
      <p class="mt-1 text-sm text-gray-500">
        Gestiona tu información personal y configuración de cuenta
      </p>
    </div>

    <!-- Profile Form -->
    <div class="bg-white shadow rounded-lg">
      <div class="px-4 py-5 sm:p-6">
        <form @submit.prevent="updateProfile">
          <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
            <!-- Name -->
            <div class="col-span-2 sm:col-span-1">
              <label for="name" class="block text-sm font-medium text-gray-700">
                Nombre completo *
              </label>
              <input
                type="text"
                id="name"
                v-model="form.name"
                :class="[
                  'mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500',
                  errors.name ? 'border-red-300 focus:border-red-500 focus:ring-red-500' : ''
                ]"
                required
              />
              <p v-if="errors.name" class="mt-1 text-sm text-red-600">{{ errors.name }}</p>
            </div>

            <!-- Email -->
            <div class="col-span-2 sm:col-span-1">
              <label for="email" class="block text-sm font-medium text-gray-700">
                Correo electrónico *
              </label>
              <input
                type="email"
                id="email"
                v-model="form.email"
                :class="[
                  'mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500',
                  errors.email ? 'border-red-300 focus:border-red-500 focus:ring-red-500' : ''
                ]"
                required
              />
              <p v-if="errors.email" class="mt-1 text-sm text-red-600">{{ errors.email }}</p>
            </div>

            <!-- Phone -->
            <div class="col-span-2 sm:col-span-1">
              <label for="phone" class="block text-sm font-medium text-gray-700">
                Teléfono
              </label>
              <input
                type="tel"
                id="phone"
                v-model="form.phone"
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
              />
            </div>

            <!-- Role -->
            <div class="col-span-2 sm:col-span-1">
              <label for="role" class="block text-sm font-medium text-gray-700">
                Rol
              </label>
              <input
                type="text"
                id="role"
                :value="user?.role || 'Usuario'"
                class="mt-1 block w-full rounded-md border-gray-300 bg-gray-50 shadow-sm"
                readonly
              />
            </div>

            <!-- Created At -->
            <div class="col-span-2 sm:col-span-1">
              <label for="created_at" class="block text-sm font-medium text-gray-700">
                Miembro desde
              </label>
              <input
                type="text"
                id="created_at"
                :value="user?.created_at ? formatDate(user.created_at) : ''"
                class="mt-1 block w-full rounded-md border-gray-300 bg-gray-50 shadow-sm"
                readonly
              />
            </div>

            <!-- Last Login -->
            <div class="col-span-2 sm:col-span-1">
              <label for="last_login" class="block text-sm font-medium text-gray-700">
                Último acceso
              </label>
              <input
                type="text"
                id="last_login"
                :value="user?.last_login_at ? formatDate(user.last_login_at) : 'N/A'"
                class="mt-1 block w-full rounded-md border-gray-300 bg-gray-50 shadow-sm"
                readonly
              />
            </div>
          </div>

          <!-- Buttons -->
          <div class="mt-6 flex items-center justify-end space-x-3">
            <button
              type="button"
              @click="resetForm"
              class="bg-white py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
            >
              Cancelar
            </button>
            <button
              type="submit"
              :disabled="loading"
              class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 disabled:opacity-50"
            >
              <span v-if="loading" class="inline-block animate-spin rounded-full h-4 w-4 border-b-2 border-white mr-2"></span>
              Actualizar Perfil
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- Change Password Section -->
    <div class="mt-8 bg-white shadow rounded-lg">
      <div class="px-4 py-5 sm:p-6">
        <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">
          Cambiar Contraseña
        </h3>
        
        <form @submit.prevent="changePassword">
          <div class="grid grid-cols-1 gap-6">
            <!-- Current Password -->
            <div>
              <label for="current_password" class="block text-sm font-medium text-gray-700">
                Contraseña actual *
              </label>
              <input
                type="password"
                id="current_password"
                v-model="passwordForm.current_password"
                :class="[
                  'mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500',
                  passwordErrors.current_password ? 'border-red-300 focus:border-red-500 focus:ring-red-500' : ''
                ]"
                required
              />
              <p v-if="passwordErrors.current_password" class="mt-1 text-sm text-red-600">{{ passwordErrors.current_password }}</p>
            </div>

            <!-- New Password -->
            <div>
              <label for="new_password" class="block text-sm font-medium text-gray-700">
                Nueva contraseña *
              </label>
              <input
                type="password"
                id="new_password"
                v-model="passwordForm.new_password"
                :class="[
                  'mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500',
                  passwordErrors.new_password ? 'border-red-300 focus:border-red-500 focus:ring-red-500' : ''
                ]"
                required
              />
              <p v-if="passwordErrors.new_password" class="mt-1 text-sm text-red-600">{{ passwordErrors.new_password }}</p>
            </div>

            <!-- Confirm Password -->
            <div>
              <label for="confirm_password" class="block text-sm font-medium text-gray-700">
                Confirmar nueva contraseña *
              </label>
              <input
                type="password"
                id="confirm_password"
                v-model="passwordForm.confirm_password"
                :class="[
                  'mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500',
                  passwordErrors.confirm_password ? 'border-red-300 focus:border-red-500 focus:ring-red-500' : ''
                ]"
                required
              />
              <p v-if="passwordErrors.confirm_password" class="mt-1 text-sm text-red-600">{{ passwordErrors.confirm_password }}</p>
            </div>
          </div>

          <!-- Password Change Buttons -->
          <div class="mt-6 flex items-center justify-end">
            <button
              type="submit"
              :disabled="passwordLoading"
              class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 disabled:opacity-50"
            >
              <span v-if="passwordLoading" class="inline-block animate-spin rounded-full h-4 w-4 border-b-2 border-white mr-2"></span>
              Cambiar Contraseña
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- Success Message -->
    <div v-if="successMessage" class="fixed inset-0 flex items-end justify-center px-4 py-6 pointer-events-none sm:p-6 sm:items-start sm:justify-end z-50">
      <div class="max-w-sm w-full bg-white shadow-lg rounded-lg pointer-events-auto ring-1 ring-black ring-opacity-5 overflow-hidden">
        <div class="p-4">
          <div class="flex items-start">
            <div class="flex-shrink-0">
              <i class="bi bi-check-circle text-green-400"></i>
            </div>
            <div class="ml-3 w-0 flex-1 pt-0.5">
              <p class="text-sm font-medium text-gray-900">{{ successMessage }}</p>
            </div>
            <div class="ml-4 flex-shrink-0 flex">
              <button @click="successMessage = ''" class="bg-white rounded-md inline-flex text-gray-400 hover:text-gray-500">
                <i class="bi bi-x"></i>
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import { ref, computed, onMounted } from 'vue'
import { useAuthStore } from '../../stores/auth'
import { authService } from '../../services/authService'

export default {
  name: 'UserProfile',
  setup() {
    const authStore = useAuthStore()
    const loading = ref(false)
    const passwordLoading = ref(false)
    const errors = ref({})
    const passwordErrors = ref({})
    const successMessage = ref('')
    
    const user = computed(() => authStore.user)
    
    const form = ref({
      name: '',
      email: '',
      phone: ''
    })
    
    const passwordForm = ref({
      current_password: '',
      new_password: '',
      confirm_password: ''
    })
    
    const formatDate = (dateString) => {
      return new Date(dateString).toLocaleDateString('es-CO', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
      })
    }
    
    const resetForm = () => {
      if (user.value) {
        form.value = {
          name: user.value.name || '',
          email: user.value.email || '',
          phone: user.value.phone || ''
        }
      }
      errors.value = {}
    }
    
    const updateProfile = async () => {
      try {
        loading.value = true
        errors.value = {}
        
        await authService.updateProfile(form.value)
        
        // Update the store
        await authStore.fetchUser()
        
        successMessage.value = 'Perfil actualizado correctamente'
        setTimeout(() => {
          successMessage.value = ''
        }, 3000)
        
      } catch (error) {
        console.error('Error updating profile:', error)
        if (error.errors) {
          errors.value = error.errors
        } else {
          errors.value = { general: error.message || 'Error al actualizar el perfil' }
        }
      } finally {
        loading.value = false
      }
    }
    
    const changePassword = async () => {
      try {
        passwordLoading.value = true
        passwordErrors.value = {}
        
        // Validate passwords match
        if (passwordForm.value.new_password !== passwordForm.value.confirm_password) {
          passwordErrors.value.confirm_password = 'Las contraseñas no coinciden'
          return
        }
        
        // Validate password length
        if (passwordForm.value.new_password.length < 8) {
          passwordErrors.value.new_password = 'La contraseña debe tener al menos 8 caracteres'
          return
        }
        
        await authService.changePassword({
          current_password: passwordForm.value.current_password,
          password: passwordForm.value.new_password,
          password_confirmation: passwordForm.value.confirm_password
        })
        
        // Clear password form
        passwordForm.value = {
          current_password: '',
          new_password: '',
          confirm_password: ''
        }
        
        successMessage.value = 'Contraseña cambiada correctamente'
        setTimeout(() => {
          successMessage.value = ''
        }, 3000)
        
      } catch (error) {
        console.error('Error changing password:', error)
        if (error.errors) {
          passwordErrors.value = error.errors
        } else {
          passwordErrors.value = { general: error.message || 'Error al cambiar la contraseña' }
        }
      } finally {
        passwordLoading.value = false
      }
    }
    
    onMounted(() => {
      resetForm()
    })
    
    return {
      user,
      form,
      passwordForm,
      loading,
      passwordLoading,
      errors,
      passwordErrors,
      successMessage,
      formatDate,
      resetForm,
      updateProfile,
      changePassword
    }
  }
}
</script>