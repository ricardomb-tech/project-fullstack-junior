<template>
  <div class="max-w-5xl mx-auto">
    <!-- Header -->
    <div class="mb-8">
      <div class="flex items-center">
        <router-link
          to="/employee/invoices"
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
    <Form @submit="handleSubmit" v-slot="{ errors: formErrors }" class="space-y-8">
      <!-- Limited Edit Warning -->
      <div v-if="isLimitedEdit" class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
        <div class="flex">
          <i class="bi bi-exclamation-triangle text-yellow-400 mr-2"></i>
          <div class="text-sm text-yellow-800">
            <p class="font-medium">Edición Limitada</p>
            <p>Esta factura tiene restricciones de edición debido a su estado actual ({{ form.status }}). Solo puedes modificar algunos campos.</p>
          </div>
        </div>
      </div>

      <!-- Validation Summary -->
      <ValidationSummary 
        v-if="Object.keys(backendErrors).length > 0" 
        :errors="backendErrors"
        title="Por favor, corrige los siguientes errores:"
        :field-labels="{
          client_id: 'Cliente',
          invoice_date: 'Fecha de factura',
          due_date: 'Fecha de vencimiento',
          items: 'Ítems de la factura'
        }"
      />
      
      <!-- Server Error -->
      <div v-if="submitError" class="bg-red-50 border border-red-200 rounded-lg p-4">
        <div class="flex">
          <i class="bi bi-exclamation-triangle text-red-400 mr-2"></i>
          <span class="text-sm text-red-800">{{ submitError }}</span>
        </div>
      </div>
      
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
                <Field
                  name="client_id"
                  as="select"
                  id="client_id"
                  v-model="form.client_id"
                  :class="[
                    'block w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500',
                    formErrors.client_id ? 'border-red-300' : 'border-gray-300',
                    !canEditField('client_id') ? 'bg-gray-100' : ''
                  ]"
                  rules="required"
                  :disabled="loading || loadingClients || !canEditField('client_id')"
                >
                  <option value="">Selecciona un cliente</option>
                  <option 
                    v-for="client in clients" 
                    :key="client.id" 
                    :value="client.id"
                  >
                    {{ client.name }} - {{ client.document_type }}: {{ client.document_number }}
                  </option>
                </Field>
                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none" v-if="loadingClients">
                  <div class="animate-spin rounded-full h-4 w-4 border-b-2 border-blue-600"></div>
                </div>
              </div>
              <ErrorMessage name="client_id" class="mt-1 text-sm text-red-600" />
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
                  backendErrors.invoice_number ? 'border-red-300' : 'border-gray-300'
                ]"
                placeholder="Auto-generado"
                :disabled="loading"
                readonly
              >
              <p v-if="backendErrors.invoice_number" class="mt-1 text-sm text-red-600">{{ backendErrors.invoice_number }}</p>
            </div>

            <!-- Invoice Date -->
            <div>
              <label for="invoice_date" class="block text-sm font-medium text-gray-700 mb-2">
                Fecha de Factura *
              </label>
              <Field
                name="invoice_date"
                type="date"
                id="invoice_date"
                v-model="form.invoice_date"
                :class="[
                  'block w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500',
                  formErrors.invoice_date ? 'border-red-300' : 'border-gray-300',
                  !canEditField('issue_date') ? 'bg-gray-100' : ''
                ]"
                rules="required"
                :disabled="loading || !canEditField('issue_date')"
              />
              <ErrorMessage name="invoice_date" class="mt-1 text-sm text-red-600" />
            </div>

            <!-- Due Date -->
            <div>
              <label for="due_date" class="block text-sm font-medium text-gray-700 mb-2">
                Fecha de Vencimiento *
              </label>
              <Field
                name="due_date"
                type="date"
                id="due_date"
                v-model="form.due_date"
                :class="[
                  'block w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500',
                  formErrors.due_date ? 'border-red-300' : 'border-gray-300',
                  !canEditField('due_date') ? 'bg-gray-100' : ''
                ]"
                rules="required"
                :disabled="loading || !canEditField('due_date')"
              />
              <ErrorMessage name="due_date" class="mt-1 text-sm text-red-600" />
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
                  backendErrors.status ? 'border-red-300' : 'border-gray-300'
                ]"
                :disabled="loading"
              >
                <option value="draft">Borrador</option>
                <option value="pending">Pendiente</option>
                <option value="sent">Enviada</option>
                <option value="paid">Pagada</option>
                <option value="overdue">Vencida</option>
                <option value="cancelled">Cancelada</option>
              </select>
              <p v-if="backendErrors.status" class="mt-1 text-sm text-red-600">{{ backendErrors.status }}</p>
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
              <span v-if="!canEditField('items')" class="ml-2 text-sm text-gray-500">(Solo lectura)</span>
            </h3>
            <button
              v-if="canEditField('items')"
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
                  v-if="canEditField('items')"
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
                      backendErrors[`items.${index}.description`] ? 'border-red-300' : 'border-gray-300'
                    ]"
                    placeholder="Descripción del producto/servicio"
                    :disabled="loading || !canEditField('items')"
                  >
                  <p v-if="backendErrors[`items.${index}.description`]" class="mt-1 text-sm text-red-600">
                    {{ backendErrors[`items.${index}.description`] }}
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
                      backendErrors[`items.${index}.quantity`] ? 'border-red-300' : 'border-gray-300'
                    ]"
                    min="1"
                    step="1"
                    :disabled="loading || !canEditField('items')"
                  >
                  <p v-if="backendErrors[`items.${index}.quantity`]" class="mt-1 text-sm text-red-600">
                    {{ backendErrors[`items.${index}.quantity`] }}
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
                      backendErrors[`items.${index}.price`] ? 'border-red-300' : 'border-gray-300'
                    ]"
                    min="0"
                    step="0.01"
                    :disabled="loading || !canEditField('items')"
                  >
                  <p v-if="backendErrors[`items.${index}.price`]" class="mt-1 text-sm text-red-600">
                    {{ backendErrors[`items.${index}.price`] }}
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
                backendErrors.notes ? 'border-red-300' : 'border-gray-300'
              ]"
              placeholder="Términos y condiciones, instrucciones de pago, etc."
              :disabled="loading"
            ></textarea>
            <p v-if="backendErrors.notes" class="mt-1 text-sm text-red-600">{{ backendErrors.notes }}</p>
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
          to="/employee/invoices"
          class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
        >
          Cancelar
        </router-link>
        <button
          type="submit"
          :disabled="loading || !isFormValid"
          class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 disabled:opacity-50 disabled:cursor-not-allowed"
        >
          <span v-if="loading" class="inline-block w-4 h-4 border-2 border-white border-t-transparent rounded-full animate-spin mr-2"></span>
          {{ isEditing ? 'Actualizar Factura' : 'Crear Factura' }}
        </button>
      </div>
    </Form>
  </div>
</template>

<script>
import { ref, computed, onMounted, watch } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { Form, Field, ErrorMessage, useForm } from 'vee-validate'
import { invoiceService } from '../../services/invoiceService'
import { clientService } from '../../services/clientService'
import ValidationSummary from '../../components/form/ValidationSummary.vue'

export default {
  components: {
    Form,
    Field,
    ErrorMessage,
    ValidationSummary
  },
  name: 'InvoiceForm',
  setup() {
    const route = useRoute()
    const router = useRouter()
    const loading = ref(false)
    const loadingClients = ref(false)
    const submitError = ref('')
    const clients = ref([])
    const editPermissions = ref({})
    
    const form = ref({
      client_id: '',
      invoice_number: '',
      invoice_date: new Date().toISOString().split('T')[0],
      due_date: '',
      status: 'draft',
      notes: '',
      items: []
    })
    
    const backendErrors = ref({})
    
    const { meta } = useForm()
    
    const isEditing = computed(() => !!route.params.id)
    const invoiceId = computed(() => route.params.id)
    const isFormValid = computed(() => meta.value.valid && form.value.items.length > 0)
    const canEditField = (fieldName) => {
      if (!isEditing.value) return true
      const editableFields = editPermissions.value.editable_fields || []
      return editableFields.includes(fieldName)
    }
    const isLimitedEdit = computed(() => {
      return isEditing.value && editPermissions.value.can_be_limited_edited && !editPermissions.value.can_be_fully_edited
    })
    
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
        
        // Load invoice data and edit permissions in parallel
        const [invoiceResponse, permissionsResponse] = await Promise.all([
          invoiceService.getById(invoiceId.value),
          invoiceService.getEditPermissions(invoiceId.value)
        ])
        
        const invoice = invoiceResponse.data || invoiceResponse
        editPermissions.value = permissionsResponse.data || {}
        
        // Check if invoice can be edited
        if (!editPermissions.value.can_be_edited) {
          submitError.value = 'Esta factura no puede ser editada debido a su estado actual'
          return
        }
        
        // Fill form with invoice data
        form.value = {
          client_id: invoice.client_id,
          invoice_number: invoice.invoice_number,
          invoice_date: invoice.issue_date ? invoice.issue_date.split('T')[0] : '', // Format date for HTML input
          due_date: invoice.due_date ? invoice.due_date.split('T')[0] : '', // Format date for HTML input
          status: invoice.status,
          notes: invoice.notes || '',
          items: (invoice.items || []).map(item => ({
            description: item.name || item.description,
            quantity: item.quantity,
            price: item.unit_price || item.price || 0
          }))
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
    
    const validateItems = () => {
      const itemErrors = {}
      
      if (form.value.items.length === 0) {
        itemErrors.items = 'Debe agregar al menos un ítem'
        return itemErrors
      }
      
      // Validate each item
      form.value.items.forEach((item, index) => {
        if (!item.description || item.description.trim().length < 2) {
          itemErrors[`items.${index}.description`] = 'La descripción es requerida (mínimo 2 caracteres)'
        }
        
        if (!item.quantity || item.quantity <= 0) {
          itemErrors[`items.${index}.quantity`] = 'La cantidad debe ser mayor a 0'
        }
        
        if (!item.price || item.price <= 0) {
          itemErrors[`items.${index}.price`] = 'El precio debe ser mayor a 0'
        }
      })
      
      return itemErrors
    }
    
    const handleSubmit = async (values) => {
      backendErrors.value = {}
      
      // Validate items separately as they're not part of vee-validate form
      const itemErrors = validateItems()
      if (Object.keys(itemErrors).length > 0) {
        backendErrors.value = itemErrors
        return
      }
      
      try {
        loading.value = true
        submitError.value = ''
        
        const invoiceData = {
          client_id: values.client_id,
          issue_date: values.invoice_date, // Cambiar invoice_date a issue_date
          due_date: values.due_date,
          status: form.value.status || 'draft',
          notes: form.value.notes,
          items: form.value.items.map(item => ({
            description: item.description,
            quantity: item.quantity,
            price: item.price, // Keep price for frontend compatibility
            unit_price: item.price, // Also send unit_price for backend
            total: item.quantity * item.price
          })),
          subtotal: subtotal.value,
          tax_amount: taxAmount.value,
          total_amount: total.value // Cambiar total a total_amount
        }
        
        if (isEditing.value) {
          await invoiceService.update(invoiceId.value, invoiceData)
        } else {
          await invoiceService.create(invoiceData)
        }
        
        // Redirect to invoices list
        router.push('/employee/invoices')
      } catch (error) {
        console.error('Submit error:', error)
        
        if (error.errors) {
          // Handle validation errors from server
          backendErrors.value = error.errors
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
      backendErrors,
      loading,
      loadingClients,
      submitError,
      clients,
      editPermissions,
      isEditing,
      isFormValid,
      isLimitedEdit,
      canEditField,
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