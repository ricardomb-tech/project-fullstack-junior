<template>
  <div class="max-w-5xl mx-auto">
    <!-- Header -->
    <div class="mb-8">
      <div class="flex items-center">
        <router-link
          to="/invoices"
          class="mr-4 text-gray-400 hover:text-gray-600"
        >
          <i class="bi bi-arrow-left text-xl"></i>
        </router-link>
        <div>
          <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:text-3xl sm:truncate">
            {{ isEditing ? 'Editar Factura' : 'Nueva Factura' }}
          </h2>
          <p class="mt-1 text-sm text-gray-500">
            {{ isEditing ? 'Actualiza la información de la factura' : 'Crea una nueva factura para tu cliente' }}
          </p>
        </div>
      </div>
    </div>

    <!-- Form -->
    <form @submit.prevent="handleSubmit" class="space-y-8">
      <!-- Invoice Header -->
      <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
          <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">
            Información General
          </h3>
          
          <div class="grid grid-cols-1 gap-6 sm:grid-cols-3">
            <!-- Client Selection -->
            <div class="sm:col-span-2">
              <label for="client_id" class="block text-sm font-medium text-gray-700 mb-2">
                Cliente *
              </label>
              <div class="relative">
                <select
                  id="client_id"
                  v-model="form.client_id"
                  :class="[
                    'block w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500',
                    errors.client_id ? 'border-red-300' : 'border-gray-300'
                  ]"
                  :disabled="loading || loadingClients"
                >
                  <option value="">Selecciona un cliente</option>
                  <option 
                    v-for="client in clients" 
                    :key="client.id" 
                    :value="client.id"
                  >
                    {{ client.name }} - {{ client.document_type }}: {{ client.document_number }}
                  </option>
                </select>
                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none" v-if="loadingClients">
                  <div class="animate-spin rounded-full h-4 w-4 border-b-2 border-blue-600"></div>
                </div>
              </div>
              <p v-if="errors.client_id" class="mt-1 text-sm text-red-600">{{ errors.client_id }}</p>
            </div>

            <!-- Invoice Number -->
            <div>
              <label for="invoice_number" class="block text-sm font-medium text-gray-700 mb-2">
                Número de Factura
              </label>
              <input
                type="text"
                id="invoice_number"
                v-model="form.invoice_number"
                :class="[
                  'block w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500',
                  errors.invoice_number ? 'border-red-300' : 'border-gray-300'
                ]"
                placeholder="Auto-generado"
                :disabled="loading"
                readonly
              >
              <p v-if="errors.invoice_number" class="mt-1 text-sm text-red-600">{{ errors.invoice_number }}</p>
            </div>

            <!-- Invoice Date -->
            <div>
              <label for="invoice_date" class="block text-sm font-medium text-gray-700 mb-2">
                Fecha de Factura *
              </label>
              <input
                type="date"
                id="invoice_date"
                v-model="form.invoice_date"
                :class="[
                  'block w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500',
                  errors.invoice_date ? 'border-red-300' : 'border-gray-300'
                ]"
                :disabled="loading"
              >
              <p v-if="errors.invoice_date" class="mt-1 text-sm text-red-600">{{ errors.invoice_date }}</p>
            </div>

            <!-- Due Date -->
            <div>
              <label for="due_date" class="block text-sm font-medium text-gray-700 mb-2">
                Fecha de Vencimiento *
              </label>
              <input
                type="date"
                id="due_date"
                v-model="form.due_date"
                :class="[
                  'block w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500',
                  errors.due_date ? 'border-red-300' : 'border-gray-300'
                ]"
                :disabled="loading"
              >
              <p v-if="errors.due_date" class="mt-1 text-sm text-red-600">{{ errors.due_date }}</p>
            </div>

            <!-- Status (only for editing) -->
            <div v-if="isEditing">
              <label for="status" class="block text-sm font-medium text-gray-700 mb-2">
                Estado
              </label>
              <select
                id="status"
                v-model="form.status"
                :class="[
                  'block w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500',
                  errors.status ? 'border-red-300' : 'border-gray-300'
                ]"
                :disabled="loading"
              >
                <option value="pending">Pendiente</option>
                <option value="paid">Pagada</option>
                <option value="cancelled">Cancelada</option>
              </select>
              <p v-if="errors.status" class="mt-1 text-sm text-red-600">{{ errors.status }}</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Invoice Items -->
      <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
          <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg leading-6 font-medium text-gray-900">
              Ítems de la Factura
            </h3>
            <button
              type="button"
              @click="addItem"
              class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-blue-700 bg-blue-100 hover:bg-blue-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
            >
              <i class="bi bi-plus mr-1"></i>
              Agregar Ítem
            </button>
          </div>

          <div v-if="form.items.length === 0" class="text-center py-8 text-gray-500">
            <i class="bi bi-inbox text-4xl mb-2"></i>
            <p>No hay ítems en esta factura</p>
            <p class="text-sm">Haz clic en "Agregar Ítem" para comenzar</p>
          </div>

          <div v-else class="space-y-4">
            <div 
              v-for="(item, index) in form.items" 
              :key="index"
              class="border border-gray-200 rounded-lg p-4"
            >
              <div class="flex justify-between items-start mb-4">
                <h4 class="text-sm font-medium text-gray-900">Ítem {{ index + 1 }}</h4>
                <button
                  type="button"
                  @click="removeItem(index)"
                  class="text-red-600 hover:text-red-800"
                  :disabled="form.items.length <= 1"
                >
                  <i class="bi bi-trash"></i>
                </button>
              </div>

              <div class="grid grid-cols-1 gap-4 sm:grid-cols-4">
                <!-- Description -->
                <div class="sm:col-span-2">
                  <label :for="`item_description_${index}`" class="block text-sm font-medium text-gray-700 mb-1">
                    Descripción *
                  </label>
                  <input
                    type="text"
                    :id="`item_description_${index}`"
                    v-model="item.description"
                    :class="[
                      'block w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 text-sm',
                      errors[`items.${index}.description`] ? 'border-red-300' : 'border-gray-300'
                    ]"
                    placeholder="Descripción del producto/servicio"
                    :disabled="loading"
                  >
                  <p v-if="errors[`items.${index}.description`]" class="mt-1 text-sm text-red-600">
                    {{ errors[`items.${index}.description`] }}
                  </p>
                </div>

                <!-- Quantity -->
                <div>
                  <label :for="`item_quantity_${index}`" class="block text-sm font-medium text-gray-700 mb-1">
                    Cantidad *
                  </label>
                  <input
                    type="number"
                    :id="`item_quantity_${index}`"
                    v-model.number="item.quantity"
                    @input="calculateItemTotal(index)"
                    :class="[
                      'block w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 text-sm',
                      errors[`items.${index}.quantity`] ? 'border-red-300' : 'border-gray-300'
                    ]"
                    min="1"
                    step="1"
                    :disabled="loading"
                  >
                  <p v-if="errors[`items.${index}.quantity`]" class="mt-1 text-sm text-red-600">
                    {{ errors[`items.${index}.quantity`] }}
                  </p>
                </div>

                <!-- Unit Price -->
                <div>
                  <label :for="`item_price_${index}`" class="block text-sm font-medium text-gray-700 mb-1">
                    Precio Unitario *
                  </label>
                  <input
                    type="number"
                    :id="`item_price_${index}`"
                    v-model.number="item.price"
                    @input="calculateItemTotal(index)"
                    :class="[
                      'block w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 text-sm',
                      errors[`items.${index}.price`] ? 'border-red-300' : 'border-gray-300'
                    ]"
                    min="0"
                    step="0.01"
                    :disabled="loading"
                  >
                  <p v-if="errors[`items.${index}.price`]" class="mt-1 text-sm text-red-600">
                    {{ errors[`items.${index}.price`] }}
                  </p>
                </div>
              </div>

              <!-- Item Total -->
              <div class="mt-4 text-right">
                <span class="text-sm text-gray-500">Total: </span>
                <span class="font-medium text-gray-900">
                  ${{ formatCurrency(item.quantity * item.price) }}
                </span>
              </div>
            </div>
          </div>

          <!-- Invoice Totals -->
          <div v-if="form.items.length > 0" class="mt-6 border-t border-gray-200 pt-6">
            <div class="flex justify-end">
              <div class="w-64">
                <div class="flex justify-between text-sm text-gray-600">
                  <span>Subtotal:</span>
                  <span>${{ formatCurrency(subtotal) }}</span>
                </div>
                <div class="flex justify-between text-sm text-gray-600 mt-2">
                  <span>IVA (19%):</span>
                  <span>${{ formatCurrency(taxAmount) }}</span>
                </div>
                <div class="flex justify-between text-lg font-medium text-gray-900 mt-2 pt-2 border-t border-gray-200">
                  <span>Total:</span>
                  <span>${{ formatCurrency(total) }}</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Notes -->
      <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
          <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">
            Notas Adicionales
          </h3>
          
          <div>
            <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">
              Notas
            </label>
            <textarea
              id="notes"
              v-model="form.notes"
              rows="4"
              :class="[
                'block w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500',
                errors.notes ? 'border-red-300' : 'border-gray-300'
              ]"
              placeholder="Términos y condiciones, instrucciones de pago, etc."
              :disabled="loading"
            ></textarea>
            <p v-if="errors.notes" class="mt-1 text-sm text-red-600">{{ errors.notes }}</p>
          </div>
        </div>
      </div>

      <!-- Error Message -->
      <div v-if="submitError" class="bg-red-50 border border-red-200 rounded-lg p-3">
        <div class="flex">
          <i class="bi bi-exclamation-triangle text-red-400 mr-2"></i>
          <span class="text-sm text-red-800">{{ submitError }}</span>
        </div>
      </div>

      <!-- Form Actions -->
      <div class="flex justify-end space-x-3 pb-6">
        <router-link
          to="/invoices"
          class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
        >
          Cancelar
        </router-link>
        <button
          type="submit"
          :disabled="loading || form.items.length === 0"
          class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 disabled:opacity-50 disabled:cursor-not-allowed"
        >
          <span v-if="loading" class="inline-block w-4 h-4 border-2 border-white border-t-transparent rounded-full animate-spin mr-2"></span>
          {{ isEditing ? 'Actualizar Factura' : 'Crear Factura' }}
        </button>
      </div>
    </form>
  </div>
</template>

<script>
import { ref, computed, onMounted, watch } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { invoiceService } from '../../services/invoiceService'
import { clientService } from '../../services/clientService'

export default {
  name: 'InvoiceForm',
  setup() {
    const route = useRoute()
    const router = useRouter()
    const loading = ref(false)
    const loadingClients = ref(false)
    const submitError = ref('')
    const clients = ref([])
    
    const form = ref({
      client_id: '',
      invoice_number: '',
      invoice_date: new Date().toISOString().split('T')[0],
      due_date: '',
      status: 'pending',
      notes: '',
      items: []
    })
    
    const errors = ref({})
    
    const isEditing = computed(() => !!route.params.id)
    const invoiceId = computed(() => route.params.id)
    
    const subtotal = computed(() => {
      return form.value.items.reduce((sum, item) => {
        return sum + (item.quantity * item.price)
      }, 0)
    })
    
    const taxAmount = computed(() => {
      return subtotal.value * 0.19 // 19% IVA
    })
    
    const total = computed(() => {
      return subtotal.value + taxAmount.value
    })
    
    // Set default due date to 30 days from invoice date
    watch(() => form.value.invoice_date, (newDate) => {
      if (newDate && !form.value.due_date) {
        const dueDate = new Date(newDate)
        dueDate.setDate(dueDate.getDate() + 30)
        form.value.due_date = dueDate.toISOString().split('T')[0]
      }
    })
    
    const formatCurrency = (amount) => {
      return new Intl.NumberFormat('es-CO', {
        minimumFractionDigits: 0,
        maximumFractionDigits: 0
      }).format(amount || 0)
    }
    
    const loadClients = async () => {
      try {
        loadingClients.value = true
        const response = await clientService.getActiveClients()
        clients.value = response.data || response
      } catch (error) {
        console.error('Error loading clients:', error)
        // Mock data for testing
        clients.value = [
          {
            id: 1,
            name: 'Empresa ABC S.A.S',
            document_type: 'NIT',
            document_number: '900123456-1'
          },
          {
            id: 2,
            name: 'Juan Pérez',
            document_type: 'CC',
            document_number: '12345678'
          }
        ]
      } finally {
        loadingClients.value = false
      }
    }
    
    const loadInvoice = async () => {
      if (!isEditing.value) return
      
      try {
        loading.value = true
        const invoice = await invoiceService.getById(invoiceId.value)
        
        // Fill form with invoice data
        form.value = {
          client_id: invoice.client_id,
          invoice_number: invoice.invoice_number,
          invoice_date: invoice.invoice_date,
          due_date: invoice.due_date,
          status: invoice.status,
          notes: invoice.notes || '',
          items: invoice.items || []
        }
      } catch (error) {
        console.error('Error loading invoice:', error)
        submitError.value = 'Error al cargar los datos de la factura'
      } finally {
        loading.value = false
      }
    }
    
    const addItem = () => {
      form.value.items.push({
        description: '',
        quantity: 1,
        price: 0
      })
    }
    
    const removeItem = (index) => {
      if (form.value.items.length > 1) {
        form.value.items.splice(index, 1)
      }
    }
    
    const calculateItemTotal = (index) => {
      // Force reactivity update
      const item = form.value.items[index]
      if (item.quantity && item.price) {
        // This will trigger the computed properties to update
        form.value.items[index] = { ...item }
      }
    }
    
    const validateForm = () => {
      errors.value = {}
      
      if (!form.value.client_id) {
        errors.value.client_id = 'El cliente es requerido'
      }
      
      if (!form.value.invoice_date) {
        errors.value.invoice_date = 'La fecha de factura es requerida'
      }
      
      if (!form.value.due_date) {
        errors.value.due_date = 'La fecha de vencimiento es requerida'
      }
      
      if (form.value.items.length === 0) {
        errors.value.items = 'Debe agregar al menos un ítem'
      }
      
      // Validate items
      form.value.items.forEach((item, index) => {
        if (!item.description || item.description.trim().length < 2) {
          errors.value[`items.${index}.description`] = 'La descripción es requerida'
        }
        
        if (!item.quantity || item.quantity <= 0) {
          errors.value[`items.${index}.quantity`] = 'La cantidad debe ser mayor a 0'
        }
        
        if (!item.price || item.price <= 0) {
          errors.value[`items.${index}.price`] = 'El precio debe ser mayor a 0'
        }
      })
      
      return Object.keys(errors.value).length === 0
    }
    
    const handleSubmit = async () => {
      if (!validateForm()) return
      
      try {
        loading.value = true
        submitError.value = ''
        
        const invoiceData = {
          ...form.value,
          subtotal: subtotal.value,
          tax_amount: taxAmount.value,
          total: total.value
        }
        
        if (isEditing.value) {
          await invoiceService.update(invoiceId.value, invoiceData)
        } else {
          await invoiceService.create(invoiceData)
        }
        
        // Redirect to invoices list
        router.push('/invoices')
      } catch (error) {
        console.error('Submit error:', error)
        
        if (error.errors) {
          // Handle validation errors from server
          errors.value = error.errors
        } else {
          submitError.value = error.message || `Error al ${isEditing.value ? 'actualizar' : 'crear'} la factura`
        }
      } finally {
        loading.value = false
      }
    }
    
    onMounted(() => {
      loadClients()
      loadInvoice()
      
      // Add initial item if creating new invoice
      if (!isEditing.value && form.value.items.length === 0) {
        addItem()
      }
    })
    
    return {
      form,
      errors,
      loading,
      loadingClients,
      submitError,
      clients,
      isEditing,
      subtotal,
      taxAmount,
      total,
      formatCurrency,
      addItem,
      removeItem,
      calculateItemTotal,
      handleSubmit
    }
  }
}
</script>