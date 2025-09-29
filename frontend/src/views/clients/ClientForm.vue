<template>
  <div class="max-w-3xl mx-auto">
    <!-- Header -->
    <div class="mb-8">
      <div class="flex items-center">
        <router-link
          :to="backPath"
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
      <Form @submit="handleSubmit" v-slot="{ errors: formErrors }" class="px-4 py-5 sm:p-6">
        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
          <!-- Validation Summary -->
          <div class="sm:col-span-2" v-if="Object.keys(backendErrors).length > 0">
            <ValidationSummary 
              :errors="backendErrors"
              title="Por favor, corrige los siguientes errores:"
              :field-labels="{
                name: 'Nombre',
                document_type: 'Tipo de documento',
                document_number: 'Número de documento',
                email: 'Email',
                phone: 'Teléfono',
                address: 'Dirección'
              }"
            />
          </div>
          
          <!-- Server Error -->
          <div class="sm:col-span-2" v-if="submitError">
            <div class="bg-red-50 border border-red-200 rounded-lg p-4">
              <div class="flex">
                <i class="bi bi-exclamation-triangle text-red-400 mr-2"></i>
                <span class="text-sm text-red-800">{{ submitError }}</span>
              </div>
            </div>
          </div>

          <!-- Name -->
          <div class="sm:col-span-2">
            <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
              Nombre o Razón Social *
            </label>
            <Field
              name="name"
              type="text"
              id="name"
              v-model="form.name"
              :class="[
                'block w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500',
                formErrors.name ? 'border-red-300' : 'border-gray-300'
              ]"
              placeholder="Ingresa el nombre completo o razón social"
              rules="required|alpha_spaces"
              :disabled="loading"
            />
            <ErrorMessage name="name" class="mt-1 text-sm text-red-600" />
          </div>

          <!-- Document Type -->
          <div>
            <label for="document_type" class="block text-sm font-medium text-gray-700 mb-2">
              Tipo de Documento *
            </label>
            <Field
              name="document_type"
              as="select"
              id="document_type"
              v-model="form.document_type"
              :class="[
                'block w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500',
                formErrors.document_type ? 'border-red-300' : 'border-gray-300'
              ]"
              rules="required"
              :disabled="loading"
            >
              <option value="">Selecciona el tipo</option>
              <option value="CC">Cédula de Ciudadanía</option>
              <option value="CE">Cédula de Extranjería</option>
              <option value="NIT">NIT</option>
              <option value="PA">Pasaporte</option>
              <option value="TI">Tarjeta de Identidad</option>
            </Field>
            <ErrorMessage name="document_type" class="mt-1 text-sm text-red-600" />
          </div>

          <!-- Document Number -->
          <div>
            <label for="document_number" class="block text-sm font-medium text-gray-700 mb-2">
              Número de Documento *
            </label>
            <Field
              name="document_number"
              type="text"
              id="document_number"
              v-model="form.document_number"
              :class="[
                'block w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500',
                formErrors.document_number ? 'border-red-300' : 'border-gray-300'
              ]"
              placeholder="123456789"
              :rules="form.document_type === 'NIT' ? 'required|nit' : 'required|numeric'"
              :disabled="loading"
            />
            <ErrorMessage name="document_number" class="mt-1 text-sm text-red-600" />
          </div>

          <!-- Email -->
          <div>
            <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
              Email
            </label>
            <Field
              name="email"
              type="email"
              id="email"
              v-model="form.email"
              :class="[
                'block w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500',
                formErrors.email ? 'border-red-300' : 'border-gray-300'
              ]"
              placeholder="cliente@ejemplo.com"
              rules="email"
              :disabled="loading"
            />
            <ErrorMessage name="email" class="mt-1 text-sm text-red-600" />
          </div>

          <!-- Phone -->
          <div>
            <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">
              Teléfono
            </label>
            <Field
              name="phone"  
              type="text"
              id="phone"
              v-model="form.phone"
              :class="[
                'block w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500',
                formErrors.phone ? 'border-red-300' : 'border-gray-300'
              ]"
              placeholder="+57 300 123 4567"
              rules="phone"
              :disabled="loading"
            />
            <ErrorMessage name="phone" class="mt-1 text-sm text-red-600" />
          </div>

          <!-- Address -->
          <div class="sm:col-span-2">
            <label for="address" class="block text-sm font-medium text-gray-700 mb-2">
              Dirección
            </label>
            <Field
              name="address"
              as="textarea"
              id="address"
              v-model="form.address"
              rows="3"
              :class="[
                'block w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500',
                formErrors.address ? 'border-red-300' : 'border-gray-300'
              ]"
              placeholder="Dirección completa del cliente"
              :disabled="loading"
            />
            <ErrorMessage name="address" class="mt-1 text-sm text-red-600" />
          </div>

          <!-- City and Country -->
          <div>
            <label for="city" class="block text-sm font-medium text-gray-700 mb-2">
              Ciudad
            </label>
            <Field
              name="city"
              type="text"
              id="city"
              v-model="form.city"
              :class="[
                'block w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500',
                formErrors.city ? 'border-red-300' : 'border-gray-300'
              ]"
              placeholder="Bogotá"
              rules="alpha_spaces"
              :disabled="loading"
            />
            <ErrorMessage name="city" class="mt-1 text-sm text-red-600" />
          </div>

          <div>
            <label for="country" class="block text-sm font-medium text-gray-700 mb-2">
              País
            </label>
            <Field
              name="country"
              type="text"
              id="country"
              v-model="form.country"
              :class="[
                'block w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500',
                formErrors.country ? 'border-red-300' : 'border-gray-300'
              ]"
              placeholder="Colombia"
              rules="alpha_spaces"
              :disabled="loading"
            />
            <ErrorMessage name="country" class="mt-1 text-sm text-red-600" />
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
            :to="backPath"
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
      </Form>
    </div>
  </div>
</template>

<script>
import { ref, computed, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { Form, Field, ErrorMessage, useForm } from 'vee-validate'
import { clientService } from '../../services/clientService'
import ValidationSummary from '../../components/form/ValidationSummary.vue'

export default {
  name: 'ClientForm',
  components: {
    Form,
    Field,
    ErrorMessage,
    ValidationSummary
  },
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
    
    const backendErrors = ref({})
    
    const { meta } = useForm()
    
    const isEditing = computed(() => !!route.params.id)
    const clientId = computed(() => route.params.id)
    const isFormValid = computed(() => meta.value.valid)
    
    // Compute back path based on current route context
    const backPath = computed(() => {
      const path = route.path
      if (path.startsWith('/admin/')) return '/admin/clients'
      if (path.startsWith('/employee/')) return '/employee/clients'
      return '/clients'
    })
    
    // Form validation is now handled by vee-validate
    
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
    
    const handleSubmit = async (values) => {
      backendErrors.value = {}
      
      try {
        loading.value = true
        submitError.value = ''
        
        if (isEditing.value) {
          await clientService.update(clientId.value, values)
        } else {
          await clientService.create(values)
        }
        
        // Redirect to clients list
        router.push(backPath.value)
      } catch (error) {
        console.error('Submit error:', error)
        
        if (error.errors) {
          // Handle validation errors from server
          backendErrors.value = error.errors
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
      backendErrors,
      loading,
      submitError,
      isEditing,
      isFormValid,
      backPath,
      handleSubmit
    }
  }
}
</script>