<template>
  <div class="max-w-4xl mx-auto">
    <!-- Header -->
    <div class="mb-8">
      <div class="flex items-center">
        <router-link
          :to="basePath"
          class="mr-4 text-gray-400 hover:text-gray-600"
        >
          <i class="bi bi-arrow-left text-xl"></i>
        </router-link>
        <div class="flex-1">
          <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:text-3xl sm:truncate">
            {{ client?.name }}
          </h2>
          <p class="mt-1 text-sm text-gray-500">
            Información detallada del cliente
          </p>
        </div>
        <div class="flex space-x-3">
          <router-link
            :to="editPath"
            class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
          >
            <i class="bi bi-pencil mr-2"></i>
            Editar
          </router-link>
          <router-link
            :to="`/invoices/create?client=${clientId}`"
            class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
          >
            <i class="bi bi-plus mr-2"></i>
            Nueva Factura
          </router-link>
        </div>
      </div>
    </div>

    <!-- Loading State -->
    <div v-if="loading" class="text-center py-8">
      <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
      <p class="mt-2 text-sm text-gray-500">Cargando información del cliente...</p>
    </div>

    <!-- Error State -->
    <div v-else-if="error" class="bg-red-50 border border-red-200 rounded-lg p-4">
      <div class="flex">
        <i class="bi bi-exclamation-triangle text-red-400 mr-2"></i>
        <span class="text-sm text-red-800">{{ error }}</span>
      </div>
    </div>

    <!-- Client Details -->
    <div v-else-if="client" class="space-y-6">
      <!-- Basic Information -->
      <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
          <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">
            Información Básica
          </h3>
          
          <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
            <div>
              <dt class="text-sm font-medium text-gray-500">Nombre/Razón Social</dt>
              <dd class="mt-1 text-sm text-gray-900">{{ client.name }}</dd>
            </div>
            
            <div>
              <dt class="text-sm font-medium text-gray-500">Estado</dt>
              <dd class="mt-1">
                <span :class="[
                  'inline-flex px-2 py-1 text-xs font-semibold rounded-full',
                  client.is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'
                ]">
                  {{ client.is_active ? 'Activo' : 'Inactivo' }}
                </span>
              </dd>
            </div>
            
            <div>
              <dt class="text-sm font-medium text-gray-500">Tipo de Documento</dt>
              <dd class="mt-1 text-sm text-gray-900">{{ client.document_type }}</dd>
            </div>
            
            <div>
              <dt class="text-sm font-medium text-gray-500">Número de Documento</dt>
              <dd class="mt-1 text-sm text-gray-900">{{ client.document_number }}</dd>
            </div>
            
            <div>
              <dt class="text-sm font-medium text-gray-500">Email</dt>
              <dd class="mt-1 text-sm text-gray-900">
                <a v-if="client.email" :href="`mailto:${client.email}`" class="text-blue-600 hover:text-blue-500">
                  {{ client.email }}
                </a>
                <span v-else class="text-gray-400">No especificado</span>
              </dd>
            </div>
            
            <div>
              <dt class="text-sm font-medium text-gray-500">Teléfono</dt>
              <dd class="mt-1 text-sm text-gray-900">
                <a v-if="client.phone" :href="`tel:${client.phone}`" class="text-blue-600 hover:text-blue-500">
                  {{ client.phone }}
                </a>
                <span v-else class="text-gray-400">No especificado</span>
              </dd>
            </div>
          </div>
          
          <div v-if="client.address" class="mt-6">
            <dt class="text-sm font-medium text-gray-500">Dirección</dt>
            <dd class="mt-1 text-sm text-gray-900">{{ client.address }}</dd>
          </div>
        </div>
      </div>

      <!-- Statistics -->
      <div class="grid grid-cols-1 gap-5 sm:grid-cols-3">
        <div class="bg-white overflow-hidden shadow rounded-lg">
          <div class="p-5">
            <div class="flex items-center">
              <div class="flex-shrink-0">
                <i class="bi bi-receipt text-2xl text-blue-600"></i>
              </div>
              <div class="ml-5 w-0 flex-1">
                <dl>
                  <dt class="text-sm font-medium text-gray-500 truncate">
                    Total Facturas
                  </dt>
                  <dd class="text-lg font-medium text-gray-900">
                    {{ clientStats.totalInvoices }}
                  </dd>
                </dl>
              </div>
            </div>
          </div>
        </div>

        <div class="bg-white overflow-hidden shadow rounded-lg">
          <div class="p-5">
            <div class="flex items-center">
              <div class="flex-shrink-0">
                <i class="bi bi-currency-dollar text-2xl text-green-600"></i>
              </div>
              <div class="ml-5 w-0 flex-1">
                <dl>
                  <dt class="text-sm font-medium text-gray-500 truncate">
                    Total Facturado
                  </dt>
                  <dd class="text-lg font-medium text-gray-900">
                    ${{ formatCurrency(clientStats.totalAmount) }}
                  </dd>
                </dl>
              </div>
            </div>
          </div>
        </div>

        <div class="bg-white overflow-hidden shadow rounded-lg">
          <div class="p-5">
            <div class="flex items-center">
              <div class="flex-shrink-0">
                <i class="bi bi-clock-history text-2xl text-orange-600"></i>
              </div>
              <div class="ml-5 w-0 flex-1">
                <dl>
                  <dt class="text-sm font-medium text-gray-500 truncate">
                    Facturas Pendientes
                  </dt>
                  <dd class="text-lg font-medium text-gray-900">
                    {{ clientStats.pendingInvoices }}
                  </dd>
                </dl>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Recent Invoices -->
      <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
          <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg leading-6 font-medium text-gray-900">
              Facturas Recientes
            </h3>
            <router-link
              to="/invoices"
              class="text-sm text-blue-600 hover:text-blue-500"
            >
              Ver todas
            </router-link>
          </div>
          
          <div v-if="invoices.length === 0" class="text-center py-8 text-gray-500">
            <i class="bi bi-receipt text-4xl mb-4"></i>
            <h4 class="text-lg font-medium text-gray-900 mb-2">No hay facturas</h4>
            <p class="text-sm text-gray-500 mb-4">Este cliente aún no tiene facturas registradas</p>
            <router-link
              :to="`/invoices/create?client=${clientId}`"
              class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700"
            >
              <i class="bi bi-plus mr-2"></i>
              Crear primera factura
            </router-link>
          </div>
          
          <div v-else class="overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
              <thead class="bg-gray-50">
                <tr>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Factura
                  </th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Fecha
                  </th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Total
                  </th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Estado
                  </th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Acciones
                  </th>
                </tr>
              </thead>
              <tbody class="bg-white divide-y divide-gray-200">
                <tr v-for="invoice in invoices" :key="invoice.id" class="hover:bg-gray-50">
                  <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                    #{{ invoice.invoice_number }}
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                    {{ formatDate(invoice.invoice_date) }}
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                    ${{ formatCurrency(invoice.total) }}
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap">
                    <span :class="[
                      'inline-flex px-2 py-1 text-xs font-semibold rounded-full',
                      getInvoiceStatusClass(invoice.status, invoice.due_date)
                    ]">
                      {{ getInvoiceStatusText(invoice.status, invoice.due_date) }}
                    </span>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                    <router-link
                      :to="`/invoices/${invoice.id}`"
                      class="text-blue-600 hover:text-blue-900 mr-3"
                    >
                      Ver
                    </router-link>
                    <router-link
                      :to="`/invoices/${invoice.id}/edit`"
                      class="text-yellow-600 hover:text-yellow-900"
                      v-if="invoice.status !== 'paid'"
                    >
                      Editar
                    </router-link>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import { ref, computed, onMounted } from 'vue'
import { useRoute } from 'vue-router'
import { clientService } from '../../services/clientService'
import { invoiceService } from '../../services/invoiceService'

export default {
  name: 'ClientDetail',
  setup() {
    const route = useRoute()
    const loading = ref(true)
    const error = ref('')
    const client = ref(null)
    const invoices = ref([])
    const clientStats = ref({
      totalInvoices: 0,
      totalAmount: 0,
      pendingInvoices: 0
    })
    
    const clientId = computed(() => route.params.id)
    
    // Compute base paths based on current route context
    const basePath = computed(() => {
      const path = route.path
      if (path.startsWith('/admin/')) return '/admin/clients'
      if (path.startsWith('/employee/')) return '/employee/clients'
      return '/clients'
    })
    
    const editPath = computed(() => `${basePath.value}/${clientId.value}/edit`)
    
    const formatCurrency = (amount) => {
      return new Intl.NumberFormat('es-CO', {
        minimumFractionDigits: 0,
        maximumFractionDigits: 0
      }).format(amount || 0)
    }
    
    const formatDate = (date) => {
      return new Date(date).toLocaleDateString('es-CO', {
        year: 'numeric',
        month: 'short',
        day: 'numeric'
      })
    }
    
    const isOverdue = (dueDate) => {
      return new Date(dueDate) < new Date()
    }
    
    const getInvoiceStatusClass = (status, dueDate) => {
      if (status === 'paid') return 'bg-green-100 text-green-800'
      if (status === 'cancelled') return 'bg-gray-100 text-gray-800'
      if (status === 'pending' && isOverdue(dueDate)) return 'bg-red-100 text-red-800'
      if (status === 'pending') return 'bg-yellow-100 text-yellow-800'
      return 'bg-gray-100 text-gray-800'
    }
    
    const getInvoiceStatusText = (status, dueDate) => {
      if (status === 'paid') return 'Pagada'
      if (status === 'cancelled') return 'Cancelada'
      if (status === 'pending' && isOverdue(dueDate)) return 'Vencida'
      if (status === 'pending') return 'Pendiente'
      return status
    }
    
    const loadClient = async () => {
      try {
        loading.value = true
        error.value = ''
        
        const clientData = await clientService.getById(clientId.value)
        client.value = clientData
        
        // Load client invoices
        const invoicesData = await clientService.getClientInvoices(clientId.value, { limit: 10 })
        invoices.value = invoicesData
        
        // Calculate stats
        clientStats.value = {
          totalInvoices: invoices.value.length,
          totalAmount: invoices.value.reduce((sum, inv) => sum + (inv.total || 0), 0),
          pendingInvoices: invoices.value.filter(inv => inv.status === 'pending').length
        }
        
      } catch (err) {
        console.error('Error loading client:', err)
        error.value = 'Error al cargar la información del cliente'
      } finally {
        loading.value = false
      }
    }
    
    onMounted(() => {
      loadClient()
    })
    
    return {
      loading,
      error,
      client,
      invoices,
      clientStats,
      clientId,
      basePath,
      editPath,
      formatCurrency,
      formatDate,
      getInvoiceStatusClass,
      getInvoiceStatusText
    }
  }
}
</script>