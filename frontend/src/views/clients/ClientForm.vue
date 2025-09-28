<template>
  <div class="max-w-3xl mx-auto">
    <!-- Header -->
    <div class="mb-8">
      <div class="flex items-center">
        <router-link
          to="/clients"
          class="mr-4 text-gray-400 hover:text-gray-600"
        >
          <i class="bi bi-arrow-left text-xl"></i>
        </router-link>
        <div>
          <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:text-3xl sm:truncate">
            {{ isEditing ? 'Editar Cliente' : 'Nuevo Cliente' }}
          </h2>
          <p class="mt-1 text-sm text-gray-500">
            {{ isEditing ? 'Actualiza la información del cliente' : 'Registra un nuevo cliente en el sistema' }}
          </p>
        </div>
      </div>
    </div>

    <!-- Form -->
    <div class="bg-white shadow rounded-lg">
      <form @submit.prevent="handleSubmit" class="px-4 py-5 sm:p-6">
        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
          <!-- Name -->
          <div class="sm:col-span-2">
            <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
              Nombre o Razón Social *
            </label>
            <input
              type="text"
              id="name"
              v-model="form.name"
              :class="[
                'block w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500',
                errors.name ? 'border-red-300' : 'border-gray-300'
              ]"
              placeholder="Ingresa el nombre completo o razón social"
              :disabled="loading"
            >
            <p v-if="errors.name" class="mt-1 text-sm text-red-600">{{ errors.name }}</p>
          </div>

          <!-- Document Type -->
          <div>
            <label for="document_type" class="block text-sm font-medium text-gray-700 mb-2">
              Tipo de Documento *
            </label>
            <select
              id="document_type"
              v-model="form.document_type"
              :class="[
                'block w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500',
                errors.document_type ? 'border-red-300' : 'border-gray-300'
              ]"
              :disabled="loading"
            >
              <option value="">Selecciona el tipo</option>
              <option value="CC">Cédula de Ciudadanía</option>
              <option value="CE">Cédula de Extranjería</option>
              <option value="NIT">NIT</option>
              <option value="Pasaporte">Pasaporte</option>
              <option value="TI">Tarjeta de Identidad</option>
            </select>
            <p v-if="errors.document_type" class="mt-1 text-sm text-red-600">{{ errors.document_type }}</p>
          </div>

          <!-- Document Number -->
          <div>
            <label for="document_number" class="block text-sm font-medium text-gray-700 mb-2">
              Número de Documento *
            </label>
            <input
              type="text"
              id="document_number"
              v-model="form.document_number"
              :class="[
                'block w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500',
                errors.document_number ? 'border-red-300' : 'border-gray-300'
              ]"
              placeholder="123456789"
              :disabled="loading"
            >
            <p v-if="errors.document_number" class="mt-1 text-sm text-red-600">{{ errors.document_number }}</p>
          </div>

          <!-- Email -->
          <div>
            <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
              Email
            </label>
            <input
              type="email"
              id="email"
              v-model="form.email"
              :class="[
                'block w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500',
                errors.email ? 'border-red-300' : 'border-gray-300'
              ]"
              placeholder="cliente@ejemplo.com"
              :disabled="loading"
            >
            <p v-if="errors.email" class="mt-1 text-sm text-red-600">{{ errors.email }}</p>
          </div>

          <!-- Phone -->
          <div>
            <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">
              Teléfono
            </label>
            <input
              type="text"
              id="phone"
              v-model="form.phone"
              :class="[
                'block w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500',
                errors.phone ? 'border-red-300' : 'border-gray-300'
              ]"
              placeholder="+57 300 123 4567"
              :disabled="loading"
            >
            <p v-if="errors.phone" class="mt-1 text-sm text-red-600">{{ errors.phone }}</p>
          </div>

          <!-- Address -->
          <div class="sm:col-span-2">
            <label for="address" class="block text-sm font-medium text-gray-700 mb-2">
              Dirección
            </label>
            <textarea
              id="address"
              v-model="form.address"
              rows="3"
              :class="[
                'block w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500',
                errors.address ? 'border-red-300' : 'border-gray-300'
              ]"
              placeholder="Dirección completa del cliente"
              :disabled="loading"
            ></textarea>
            <p v-if="errors.address" class="mt-1 text-sm text-red-600">{{ errors.address }}</p>
          </div>

          <!-- City and Country -->
          <div>
            <label for="city" class="block text-sm font-medium text-gray-700 mb-2">
              Ciudad
            </label>
            <input
              type="text"
              id="city"
              v-model="form.city"
              :class="[
                'block w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500',
                errors.city ? 'border-red-300' : 'border-gray-300'
              ]"
              placeholder="Bogotá"
              :disabled="loading"
            >
            <p v-if="errors.city" class="mt-1 text-sm text-red-600">{{ errors.city }}</p>
          </div>

          <div>
            <label for="country" class="block text-sm font-medium text-gray-700 mb-2">
              País
            </label>
            <input
              type="text"
              id="country"
              v-model="form.country"
              :class="[
                'block w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500',
                errors.country ? 'border-red-300' : 'border-gray-300'
              ]"
              placeholder="Colombia"
              :disabled="loading"
            >
            <p v-if="errors.country" class="mt-1 text-sm text-red-600">{{ errors.country }}</p>
          </div>

          <!-- Status (only for editing) -->
          <div v-if="isEditing" class="sm:col-span-2">
            <div class="flex items-center">
              <input
                type="checkbox"
                id="is_active"
                v-model="form.is_active"
                class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
                :disabled="loading"
              >
              <label for="is_active" class="ml-2 block text-sm text-gray-900">
                Cliente activo
              </label>
            </div>
            <p class="mt-1 text-sm text-gray-500">
              Los clientes inactivos no aparecerán en las listas de selección para nuevas facturas
            </p>
          </div>
        </div>

        <!-- Error Message -->
        <div v-if="submitError" class="mt-6 bg-red-50 border border-red-200 rounded-lg p-3">
          <div class="flex">
            <i class="bi bi-exclamation-triangle text-red-400 mr-2"></i>
            <span class="text-sm text-red-800">{{ submitError }}</span>
          </div>
        </div>

        <!-- Form Actions -->
        <div class="mt-8 flex justify-end space-x-3">
          <router-link
            to="/clients"
            class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
          >
            Cancelar
          </router-link>
          <button
            type="submit"
            :disabled="loading"
            class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 disabled:opacity-50 disabled:cursor-not-allowed"
          >
            <span v-if="loading" class="inline-block w-4 h-4 border-2 border-white border-t-transparent rounded-full animate-spin mr-2"></span>
            {{ isEditing ? 'Actualizar Cliente' : 'Crear Cliente' }}
          </button>
        </div>
      </form>
    </div>
  </div>
</template>

<script>
import { ref, computed, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { clientService } from '../../services/clientService'

export default {
  name: 'ClientForm',
  setup() {
    const route = useRoute()
    const router = useRouter()
    const loading = ref(false)
    const submitError = ref('')
    
    const form = ref({
      name: '',
      document_type: '',
      document_number: '',
      email: '',
      phone: '',
      address: '',
      city: '',
      country: 'Colombia',
      is_active: true
    })
    
    const errors = ref({})
    
    const isEditing = computed(() => !!route.params.id)
    const clientId = computed(() => route.params.id)
    
    const validateForm = () => {
      errors.value = {}
      
      if (!form.value.name || form.value.name.trim().length < 2) {
        errors.value.name = 'El nombre es requerido y debe tener al menos 2 caracteres'
      }
      
      if (!form.value.document_type) {
        errors.value.document_type = 'El tipo de documento es requerido'
      }
      
      if (!form.value.document_number || form.value.document_number.trim().length < 3) {
        errors.value.document_number = 'El número de documento es requerido'
      }
      
      if (form.value.email && !isValidEmail(form.value.email)) {
        errors.value.email = 'El formato del email no es válido'
      }
      
      return Object.keys(errors.value).length === 0
    }
    
    const isValidEmail = (email) => {
      const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/
      return emailRegex.test(email)
    }
    
    const loadClient = async () => {
      if (!isEditing.value) return
      
      try {
        loading.value = true
        const client = await clientService.getById(clientId.value)
        
        // Fill form with client data
        Object.keys(form.value).forEach(key => {
          if (client[key] !== undefined) {
            form.value[key] = client[key]
          }
        })
      } catch (error) {
        console.error('Error loading client:', error)
        submitError.value = 'Error al cargar los datos del cliente'
      } finally {
        loading.value = false
      }
    }
    
    const handleSubmit = async () => {
      if (!validateForm()) return
      
      try {
        loading.value = true
        submitError.value = ''
        
        if (isEditing.value) {
          await clientService.update(clientId.value, form.value)
        } else {
          await clientService.create(form.value)
        }
        
        // Redirect to clients list
        router.push('/clients')
      } catch (error) {
        console.error('Submit error:', error)
        
        if (error.errors) {
          // Handle validation errors from server
          errors.value = error.errors
        } else {
          submitError.value = error.message || `Error al ${isEditing.value ? 'actualizar' : 'crear'} el cliente`
        }
      } finally {
        loading.value = false
      }
    }
    
    onMounted(() => {
      loadClient()
    })
    
    return {
      form,
      errors,
      loading,
      submitError,
      isEditing,
      handleSubmit
    }
  }
}
</script>