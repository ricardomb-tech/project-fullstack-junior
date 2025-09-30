<template>
  <div class="max-w-6xl mx-auto">
    <!-- Header -->
    <div class="mb-8">
      <div class="flex items-center">
        <router-link
          :to="getBackRoute()"
          class="mr-4 text-gray-400 hover:text-gray-600"
        >
          <i class="bi bi-arrow-left text-xl"></i>
        </router-link>
        <div class="flex-1">
          <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:text-3xl sm:truncate">
            Factura #{{ invoice?.invoice_number }}
          </h2>
          <p class="mt-1 text-sm text-gray-500">
            Información detallada de la factura
          </p>
        </div>
        <div class="flex space-x-3">
          <button
            @click="downloadPDF"
            :disabled="loading"
            class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 disabled:opacity-50"
          >
            <i class="bi bi-download mr-2"></i>
            Descargar PDF
          </button>
          <router-link
            v-if="canEditInvoice"
            :to="getEditRoute()"
            class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
          >
            <i class="bi bi-pencil mr-2"></i>
            {{ canFullyEditInvoice ? 'Editar' : 'Editar (Limitado)' }}
          </router-link>
          <button
            v-if="invoice?.status === 'pending' || invoice?.status === 'sent' || invoice?.status === 'overdue'"
            @click="markAsPaid"
            :disabled="loading"
            class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 disabled:opacity-50"
          >
            <i class="bi bi-check-circle mr-2"></i>
            Marcar como Pagada
          </button>
          <button
            v-if="user?.role === 'admin'"
            @click="deleteInvoice"
            :disabled="loading"
            class="inline-flex items-center px-4 py-2 border border-red-300 rounded-md shadow-sm text-sm font-medium text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 disabled:opacity-50"
          >
            <i class="bi bi-trash mr-2"></i>
            Eliminar Factura
          </button>
        </div>
      </div>
    </div>

    <!-- Loading State -->
    <div v-if="loading" class="text-center py-8">
      <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
      <p class="mt-2 text-sm text-gray-500">Cargando factura...</p>
    </div>

    <!-- Error State -->
    <div v-else-if="error" class="bg-red-50 border border-red-200 rounded-lg p-4">
      <div class="flex">
        <i class="bi bi-exclamation-triangle text-red-400 mr-2"></i>
        <span class="text-sm text-red-800">{{ error }}</span>
      </div>
    </div>

    <!-- Invoice Details -->
    <div v-else-if="invoice" class="space-y-6">
      <!-- Edit Restrictions Notice -->
      <div v-if="canEditInvoice && !canFullyEditInvoice" class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
        <div class="flex">
          <i class="bi bi-exclamation-triangle text-yellow-400 mr-2"></i>
          <div class="text-sm text-yellow-800">
            <p class="font-medium">Edición Limitada</p>
            <p>Esta factura tiene restricciones de edición debido a su estado actual. Solo puedes modificar algunos campos.</p>
          </div>
        </div>
      </div>

      <!-- Invoice Info Card -->
      <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
          <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
            <div>
              <dt class="text-sm font-medium text-gray-500">Estado</dt>
              <dd class="mt-1">
                <span :class="[
                  'inline-flex px-2 py-1 text-xs font-semibold rounded-full',
                  getStatusClass(invoice.status, invoice.due_date)
                ]">
                  {{ getStatusText(invoice.status, invoice.due_date) }}
                </span>
              </dd>
            </div>
            
            <div>
              <dt class="text-sm font-medium text-gray-500">Fecha de Factura</dt>
              <dd class="mt-1 text-sm text-gray-900">{{ formatDate(invoice.issue_date || invoice.invoice_date) }}</dd>
            </div>
            
            <div>
              <dt class="text-sm font-medium text-gray-500">Fecha de Vencimiento</dt>
              <dd class="mt-1 text-sm text-gray-900">{{ formatDate(invoice.due_date) }}</dd>
            </div>
            
            <div>
              <dt class="text-sm font-medium text-gray-500">Total</dt>
              <dd class="mt-1 text-lg font-bold text-gray-900">
                ${{ formatCurrency(invoice.total_amount || invoice.total) }}
              </dd>
            </div>
          </div>
        </div>
      </div>

      <!-- Client Information -->
      <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
          <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">
            Información del Cliente
          </h3>
          
          <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
            <div>
              <dt class="text-sm font-medium text-gray-500">Nombre/Razón Social</dt>
              <dd class="mt-1 text-sm text-gray-900">
                <router-link
                  :to="`/clients/${invoice.client.id}`"
                  class="text-blue-600 hover:text-blue-500"
                >
                  {{ invoice.client.name }}
                </router-link>
              </dd>
            </div>
            
            <div>
              <dt class="text-sm font-medium text-gray-500">Documento</dt>
              <dd class="mt-1 text-sm text-gray-900">
                {{ invoice.client.document_type }} {{ invoice.client.document_number }}
              </dd>
            </div>
            
            <div v-if="invoice.client.email">
              <dt class="text-sm font-medium text-gray-500">Email</dt>
              <dd class="mt-1 text-sm text-gray-900">
                <a :href="`mailto:${invoice.client.email}`" class="text-blue-600 hover:text-blue-500">
                  {{ invoice.client.email }}
                </a>
              </dd>
            </div>
            
            <div v-if="invoice.client.phone">
              <dt class="text-sm font-medium text-gray-500">Teléfono</dt>
              <dd class="mt-1 text-sm text-gray-900">
                <a :href="`tel:${invoice.client.phone}`" class="text-blue-600 hover:text-blue-500">
                  {{ invoice.client.phone }}
                </a>
              </dd>
            </div>
          </div>
          
          <div v-if="invoice.client.address" class="mt-6">
            <dt class="text-sm font-medium text-gray-500">Dirección</dt>
            <dd class="mt-1 text-sm text-gray-900">{{ invoice.client.address }}</dd>
          </div>
        </div>
      </div>

      <!-- Invoice Items -->
      <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
          <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">
            Detalle de Items
          </h3>
          
          <div class="overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
              <thead class="bg-gray-50">
                <tr>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Descripción
                  </th>
                  <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Cantidad
                  </th>
                  <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Precio Unitario
                  </th>
                  <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Total
                  </th>
                </tr>
              </thead>
              <tbody class="bg-white divide-y divide-gray-200">
                <tr v-for="item in invoice.items" :key="item.id">
                  <td class="px-6 py-4 text-sm text-gray-900">
                    {{ item.name || item.description }}
                  </td>
                  <td class="px-6 py-4 text-sm text-gray-900 text-right">
                    {{ item.quantity }}
                  </td>
                  <td class="px-6 py-4 text-sm text-gray-900 text-right">
                    ${{ formatCurrency(item.unit_price) }}
                  </td>
                  <td class="px-6 py-4 text-sm font-medium text-gray-900 text-right">
                    ${{ formatCurrency(item.total || (item.quantity * item.unit_price)) }}
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
          
          <!-- Totals -->
          <div class="mt-6 bg-gray-50 px-4 py-3 rounded-lg">
            <div class="flex justify-between items-center">
              <div class="text-sm font-medium text-gray-500">
                Subtotal ({{ invoice.items.length }} items)
              </div>
              <div class="text-sm text-gray-900">
                ${{ formatCurrency(invoice.subtotal || calculateSubtotal()) }}
              </div>
            </div>
            
            <div v-if="invoice.tax_amount > 0" class="flex justify-between items-center mt-2">
              <div class="text-sm font-medium text-gray-500">
                Impuestos (19%)
              </div>
              <div class="text-sm text-gray-900">
                ${{ formatCurrency(invoice.tax_amount) }}
              </div>
            </div>
            
            <div class="flex justify-between items-center mt-3 pt-3 border-t border-gray-200">
              <div class="text-lg font-bold text-gray-900">
                Total
              </div>
              <div class="text-lg font-bold text-gray-900">
                ${{ formatCurrency(invoice.total_amount || invoice.total) }}
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Notes -->
      <div v-if="invoice.notes" class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
          <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">
            Notas
          </h3>
          <p class="text-sm text-gray-700 whitespace-pre-wrap">{{ invoice.notes }}</p>
        </div>
      </div>

      <!-- Payment History -->
      <div v-if="invoice.payments && invoice.payments.length > 0" class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
          <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">
            Historial de Pagos
          </h3>
          
          <div class="space-y-3">
            <div v-for="payment in invoice.payments" :key="payment.id" 
                 class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
              <div class="flex items-center">
                <i class="bi bi-check-circle text-green-500 mr-3"></i>
                <div>
                  <p class="text-sm font-medium text-gray-900">
                    Pago recibido
                  </p>
                  <p class="text-xs text-gray-500">
                    {{ formatDate(payment.payment_date) }}
                  </p>
                </div>
              </div>
              <div class="text-sm font-medium text-gray-900">
                ${{ formatCurrency(payment.amount) }}
              </div>
            </div>
          </div>
        </div>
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
import { useRoute, useRouter } from 'vue-router'
import { invoiceService } from '../../services/invoiceService'
import { getStatusText, getStatusClass, isOverdue } from '../../utils/invoiceStatus'

export default {
  name: 'InvoiceDetail',
  setup() {
    const route = useRoute()
    const router = useRouter()
    const loading = ref(true)
    const error = ref('')
    const invoice = ref(null)
    const successMessage = ref('')
    const editPermissions = ref({})
    
    const invoiceId = computed(() => route.params.id)
    const canEditInvoice = computed(() => editPermissions.value.can_be_edited || false)
    const canFullyEditInvoice = computed(() => editPermissions.value.can_be_fully_edited || false)
    
    // Determine route based on current path
    const getBackRoute = () => {
      const currentPath = route.path
      if (currentPath.includes('/admin/')) {
        return '/admin/invoices'
      } else if (currentPath.includes('/employee/')) {
        return '/employee/invoices'
      } else if (currentPath.includes('/customer/')) {
        return '/customer/invoices'
      }
      return '/invoices'
    }
    
    const getEditRoute = () => {
      const currentPath = route.path
      if (currentPath.includes('/admin/')) {
        return `/admin/invoices/${invoiceId.value}/edit`
      } else if (currentPath.includes('/employee/')) {
        return `/employee/invoices/${invoiceId.value}/edit`
      }
      return `/invoices/${invoiceId.value}/edit`
    }
    
    const formatCurrency = (amount) => {
      return new Intl.NumberFormat('es-CO', {
        minimumFractionDigits: 0,
        maximumFractionDigits: 0
      }).format(amount || 0)
    }
    
    const formatDate = (date) => {
      return new Date(date).toLocaleDateString('es-CO', {
        year: 'numeric',
        month: 'long',
        day: 'numeric'
      })
    }
    
    // Status functions are now imported from utils
    
    const calculateSubtotal = () => {
      if (!invoice.value?.items) return 0
      return invoice.value.items.reduce((sum, item) => {
        return sum + (item.quantity * item.unit_price)
      }, 0)
    }
    
    const loadInvoice = async () => {
      try {
        loading.value = true
        error.value = ''
        
        // Load invoice data and edit permissions in parallel
        const [invoiceResponse, permissionsResponse] = await Promise.all([
          invoiceService.getById(invoiceId.value),
          invoiceService.getEditPermissions(invoiceId.value)
        ])
        
        invoice.value = invoiceResponse.data || invoiceResponse
        editPermissions.value = permissionsResponse.data || {}
        
      } catch (err) {
        console.error('Error loading invoice:', err)
        error.value = 'Error al cargar la factura'
      } finally {
        loading.value = false
      }
    }
    
    const markAsPaid = async () => {
      try {
        if (!confirm('¿Está seguro de marcar esta factura como pagada?')) {
          return
        }
        
        loading.value = true
        await invoiceService.markAsPaid(invoiceId.value)
        
        successMessage.value = 'Factura marcada como pagada exitosamente'
        setTimeout(() => {
          successMessage.value = ''
        }, 3000)
        
        // Reload invoice data
        await loadInvoice()
        
      } catch (err) {
        console.error('Error marking invoice as paid:', err)
        error.value = 'Error al marcar la factura como pagada'
      } finally {
        loading.value = false
      }
    }
    
    const downloadPDF = async () => {
      try {
        loading.value = true
        await invoiceService.downloadPDF(invoiceId.value)
        
        successMessage.value = 'PDF descargado exitosamente'
        setTimeout(() => {
          successMessage.value = ''
        }, 3000)
        
      } catch (err) {
        console.error('Error downloading PDF:', err)
        error.value = 'Error al descargar el PDF'
      } finally {
        loading.value = false
      }
    }
    
    const deleteInvoice = async () => {
      if (!confirm('¿Está seguro de eliminar esta factura?')) return;
      try {
        loading.value = true;
        await invoiceService.delete(invoiceId.value);
        successMessage.value = 'Factura eliminada exitosamente';
        setTimeout(() => {
          successMessage.value = '';
          router.push('/admin/invoices');
        }, 1500);
      } catch (err) {
        console.error('Error eliminando factura:', err);
        error.value = 'Error al eliminar la factura';
      } finally {
        loading.value = false;
      }
    }
    
    onMounted(() => {
      loadInvoice()
    })
    
    return {
      loading,
      error,
      invoice,
      successMessage,
      editPermissions,
      invoiceId,
      canEditInvoice,
      canFullyEditInvoice,
      getBackRoute,
      getEditRoute,
      formatCurrency,
      formatDate,
      getStatusClass,
      getStatusText,
      calculateSubtotal,
      markAsPaid,
      downloadPDF,
      deleteInvoice
    }
  }
}
</script>