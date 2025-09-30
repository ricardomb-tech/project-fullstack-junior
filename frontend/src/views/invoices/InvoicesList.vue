<template>
  <div>
    <!-- Header -->
    <div class="md:flex md:items-center md:justify-between mb-8">
      <div class="flex-1 min-w-0">
        <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:text-3xl sm:truncate">
          Facturas
        </h2>
        <p class="mt-1 text-sm text-gray-500">
          Gestiona todas las facturas del sistema
        </p>
      </div>
      <div class="mt-4 flex md:mt-0 md:ml-4">
        <router-link
          to="/invoices/create"
          class="ml-3 inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
        >
          <i class="bi bi-plus mr-2"></i>
          Nueva Factura
        </router-link>
      </div>
    </div>

    <!-- Filters and Search -->
    <div class="bg-white shadow rounded-lg mb-6">
      <div class="px-4 py-5 sm:p-6">
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-4">
          <!-- Search -->
          <div class="sm:col-span-2">
            <label for="search" class="block text-sm font-medium text-gray-700 mb-2">
              Buscar facturas
            </label>
            <div class="relative">
              <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <i class="bi bi-search text-gray-400"></i>
              </div>
              <input
                type="text"
                id="search"
                v-model="filters.search"
                @input="handleSearch"
                class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-md leading-5 bg-white placeholder-gray-500 focus:outline-none focus:placeholder-gray-400 focus:ring-1 focus:ring-blue-500 focus:border-blue-500"
                placeholder="Buscar por número, cliente..."
              >
            </div>
          </div>
          
          <!-- Status Filter -->
          <div>
            <label for="status" class="block text-sm font-medium text-gray-700 mb-2">
              Estado
            </label>
            <select
              id="status"
              v-model="filters.status"
              @change="loadInvoices"
              class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
            >
              <option value="">Todos</option>
              <option value="pending">Pendientes</option>
              <option value="paid">Pagadas</option>
              <option value="overdue">Vencidas</option>
              <option value="cancelled">Canceladas</option>
            </select>
          </div>

          <!-- Date Range -->
          <div>
            <label for="date_from" class="block text-sm font-medium text-gray-700 mb-2">
              Desde
            </label>
            <input
              type="date"
              id="date_from"
              v-model="filters.date_from"
              @change="loadInvoices"
              class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
            >
          </div>
        </div>
      </div>
    </div>

    <!-- Invoices Table -->
    <div class="bg-white shadow rounded-lg">
      <div class="px-4 py-5 sm:p-6">
        <div v-if="loading" class="text-center py-8">
          <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
          <p class="mt-2 text-sm text-gray-500">Cargando facturas...</p>
        </div>
        
        <div v-else-if="invoices.length === 0" class="text-center py-8">
          <i class="bi bi-receipt text-4xl text-gray-400 mb-4"></i>
          <h3 class="text-lg font-medium text-gray-900 mb-2">No hay facturas</h3>
          <p class="text-sm text-gray-500 mb-4">
            {{ filters.search ? 'No se encontraron facturas con esos criterios' : 'Aún no has creado ninguna factura' }}
          </p>
          <router-link
            to="/invoices/create"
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
                  Cliente
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Fecha
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Vencimiento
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
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="text-sm font-medium text-gray-900">
                    #{{ invoice.invoice_number }}
                  </div>
                  <div class="text-sm text-gray-500">
                    {{ invoice.items?.length || 0 }} ítems
                  </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="flex items-center">
                    <div class="flex-shrink-0 h-8 w-8">
                      <div class="h-8 w-8 rounded-full bg-blue-600 flex items-center justify-center">
                        <span class="text-xs font-medium text-white">
                          {{ (invoice.client?.name && invoice.client.name.length > 0) ? invoice.client.name.charAt(0).toUpperCase() : '?' }}
                        </span>
                      </div>
                    </div>
                    <div class="ml-3">
                      <div class="text-sm font-medium text-gray-900">
                        {{ invoice.client?.name }}
                      </div>
                      <div class="text-sm text-gray-500">
                        {{ invoice.client?.document_type }}: {{ invoice.client?.document_number }}
                      </div>
                    </div>
                  </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                  {{ formatDate(invoice.invoice_date) }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                  <div :class="[
                    isOverdue(invoice.due_date) && invoice.status !== 'paid' ? 'text-red-600 font-medium' : ''
                  ]">
                    {{ formatDate(invoice.due_date) }}
                  </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                  ${{ formatCurrency(invoice.total_amount || invoice.total || 0) }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <span :class="[
                    'inline-flex px-2 py-1 text-xs font-semibold rounded-full',
                    getStatusClass(invoice.status, invoice.due_date)
                  ]">
                    {{ getStatusText(invoice.status, invoice.due_date) }}
                  </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                  <div class="flex items-center space-x-2">
                    <button
                      v-if="isAdmin"
                      @click="openDeleteModal(invoice)"
                      :disabled="invoice.status === 'paid'"
                      class="text-red-600 hover:text-red-900 disabled:opacity-50 disabled:cursor-not-allowed"
                      title="Eliminar"
                    >
                      <i class="bi bi-trash"></i>
                    </button>
                    <router-link
                      :to="`/invoices/${invoice.id}`"
                      class="text-blue-600 hover:text-blue-900"
                      title="Ver detalles"
                    >
                      <i class="bi bi-eye"></i>
                    </router-link>
                    <router-link
                      :to="`/invoices/${invoice.id}/edit`"
                      class="text-yellow-600 hover:text-yellow-900"
                      title="Editar"
                      v-if="invoice.status !== 'paid'"
                    >
                      <i class="bi bi-pencil"></i>
                    </router-link>
                    <button
                      @click="downloadPDF(invoice)"
                      class="text-green-600 hover:text-green-900"
                      title="Descargar PDF"
                    >
                      <i class="bi bi-download"></i>
                    </button>
                    <button
                      @click="markAsPaid(invoice)"
                      class="text-purple-600 hover:text-purple-900"
                      title="Marcar como pagada"
                      v-if="invoice.status === 'pending'"
                    >
                      <i class="bi bi-check-circle"></i>
                    </button>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <div v-if="pagination.total > pagination.per_page" class="bg-white px-4 py-3 flex items-center justify-between border-t border-gray-200 sm:px-6 mt-6 rounded-lg shadow">
      <div class="flex-1 flex justify-between sm:hidden">
        <button
          @click="changePage(pagination.current_page - 1)"
          :disabled="pagination.current_page <= 1"
          class="relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed"
        >
          Anterior
        </button>
        <button
          @click="changePage(pagination.current_page + 1)"
          :disabled="pagination.current_page >= pagination.last_page"
          class="ml-3 relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed"
        >
          Siguiente
        </button>
      </div>
      <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
        <div>
          <p class="text-sm text-gray-700">
            Mostrando
            <span class="font-medium">{{ pagination.from }}</span>
            a
            <span class="font-medium">{{ pagination.to }}</span>
            de
            <span class="font-medium">{{ pagination.total }}</span>
            facturas
          </p>
        </div>
        <div>
          <nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px">
            <button
              @click="changePage(pagination.current_page - 1)"
              :disabled="pagination.current_page <= 1"
              class="relative inline-flex items-center px-2 py-2 rounded-l-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed"
            >
              <i class="bi bi-chevron-left"></i>
            </button>
            <button
              v-for="page in visiblePages"
              :key="page"
              @click="changePage(page)"
              :class="[
                'relative inline-flex items-center px-4 py-2 border text-sm font-medium',
                page === pagination.current_page
                  ? 'z-10 bg-blue-50 border-blue-500 text-blue-600'
                  : 'bg-white border-gray-300 text-gray-500 hover:bg-gray-50'
              ]"
            >
              {{ page }}
            </button>
            <button
              @click="changePage(pagination.current_page + 1)"
              :disabled="pagination.current_page >= pagination.last_page"
              class="relative inline-flex items-center px-2 py-2 rounded-r-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed"
            >
              <i class="bi bi-chevron-right"></i>
            </button>
          </nav>
        </div>
      </div>
    </div>

    <div v-if="errorMessage" class="mt-4 text-sm text-red-600 text-center">
      {{ errorMessage }}
    </div>

    <!-- Modal de confirmación -->
    <div v-if="showDeleteModal" class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-30 z-50">
      <div class="bg-white rounded-lg shadow-lg p-6 w-full max-w-md">
        <div class="flex flex-col items-center">
          <div class="mb-4">
            <i class="bi bi-exclamation-triangle text-red-500 text-4xl"></i>
          </div>
          <h2 class="text-xl font-bold mb-2">Eliminar Factura</h2>
          <p class="mb-4 text-center">
            ¿Estás seguro de que deseas eliminar la factura <b>#{{ facturaSeleccionada?.invoice_number }}</b>?<br>
            <span class="text-gray-500 text-sm">Esta acción no se puede deshacer.</span>
          </p>
          <div class="flex justify-center gap-4">
            <button @click="closeDeleteModal" class="px-4 py-2 bg-gray-200 rounded text-gray-700">Cancelar</button>
            <button @click="confirmDeleteInvoice" class="px-4 py-2 bg-red-600 text-white rounded">Eliminar</button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import { ref, computed, onMounted } from 'vue'
import { invoiceService } from '../../services/invoiceService'
import { useAuthStore } from '../../stores/auth'

export default {
  name: 'InvoicesList',
  setup() {
    const loading = ref(true)
    const invoices = ref([])
    const pagination = ref({
      current_page: 1,
      last_page: 1,
      per_page: 15,
      total: 0,
      from: 0,
      to: 0
    })
    
    const filters = ref({
      search: '',
      status: '',
      date_from: '',
      date_to: ''
    })
    
    let searchTimeout = null
    
    const visiblePages = computed(() => {
      if (!pagination.value) return []
      const current = pagination.value.current_page || 1
      const last = pagination.value.last_page || 1
      const pages = []
      
      let start = Math.max(1, current - 2)
      let end = Math.min(last, current + 2)
      
      if (end - start < 4 && last > 5) {
        if (start === 1) {
          end = Math.min(last, start + 4)
        } else if (end === last) {
          start = Math.max(1, end - 4)
        }
      }
      
      for (let i = start; i <= end; i++) {
        pages.push(i)
      }
      
      return pages
    })
    
    const formatDate = (date) => {
      return new Date(date).toLocaleDateString('es-CO', {
        year: 'numeric',
        month: 'short',
        day: 'numeric'
      })
    }
    
    const formatCurrency = (amount) => {
      return new Intl.NumberFormat('es-CO', {
        minimumFractionDigits: 0,
        maximumFractionDigits: 0
      }).format(amount)
    }
    
    const isOverdue = (dueDate) => {
      return new Date(dueDate) < new Date()
    }
    
    const getStatusClass = (status, dueDate) => {
      if (status === 'paid') return 'bg-green-100 text-green-800'
      if (status === 'cancelled') return 'bg-gray-100 text-gray-800'
      if (status === 'pending' && isOverdue(dueDate)) return 'bg-red-100 text-red-800'
      if (status === 'pending') return 'bg-yellow-100 text-yellow-800'
      return 'bg-gray-100 text-gray-800'
    }
    
    const getStatusText = (status, dueDate) => {
      if (status === 'paid') return 'Pagada'
      if (status === 'cancelled') return 'Cancelada'
      if (status === 'pending' && isOverdue(dueDate)) return 'Vencida'
      if (status === 'pending') return 'Pendiente'
      return status
    }
    
    const loadInvoices = async (page = 1) => {
      try {
        loading.value = true
        const params = {
          page,
          per_page: pagination.value.per_page,
          search: filters.value.search,
          status: filters.value.status,
          date_from: filters.value.date_from,
          date_to: filters.value.date_to
        }
        
        const response = await invoiceService.getInvoices(params)
        
        // Extract the actual invoice data from the paginated response
        const invoiceData = response.data?.data || response.data || []
        
        // Ensure all invoice objects have safe properties
        const safeInvoices = (invoiceData || []).map(invoice => {
          return {
            ...invoice,
            invoice_number: invoice.invoice_number || 'Sin número',
            client: invoice.client ? {
              ...invoice.client,
              name: invoice.client.name || 'Cliente sin nombre',
              document_type: invoice.client.document_type || '',
              document_number: invoice.client.document_number || ''
            } : {
              name: 'Cliente sin nombre',
              document_type: '',
              document_number: ''
            },
            status: invoice.status || 'draft',
            total_amount: invoice.total_amount || invoice.total || 0,
            invoice_date: invoice.invoice_date || invoice.issue_date || new Date().toISOString(),
            due_date: invoice.due_date || new Date().toISOString(),
            items: invoice.items || []
          }
        })
        
        invoices.value = safeInvoices
        pagination.value = response.data || response.meta || {
          current_page: 1,
          last_page: 1,
          per_page: 15,
          total: safeInvoices.length,
          from: 1,
          to: safeInvoices.length
        }
      } catch (error) {
        console.error('Error loading invoices:', error)
        // Mock data for testing
        invoices.value = [
          {
            id: 1,
            invoice_number: 'INV-001',
            client: {
              name: 'Empresa ABC S.A.S',
              document_type: 'NIT',
              document_number: '900123456-1'
            },
            invoice_date: '2024-01-15',
            due_date: '2024-02-15',
            total: 1250000,
            status: 'pending',
            items: [
              { description: 'Servicio 1', quantity: 1, price: 1250000 }
            ]
          },
          {
            id: 2,
            invoice_number: 'INV-002',
            client: {
              name: 'Juan Pérez',
              document_type: 'CC',
              document_number: '12345678'
            },
            invoice_date: '2024-01-10',
            due_date: '2024-01-10',
            total: 890000,
            status: 'paid',
            items: [
              { description: 'Producto 1', quantity: 2, price: 445000 }
            ]
          }
        ]
        pagination.value = {
          current_page: 1,
          last_page: 1,
          per_page: 15,
          total: 2,
          from: 1,
          to: 2
        }
      } finally {
        loading.value = false
      }
    }
    
    const handleSearch = () => {
      clearTimeout(searchTimeout)
      searchTimeout = setTimeout(() => {
        loadInvoices(1)
      }, 500)
    }
    
    const changePage = (page) => {
      if (page >= 1 && page <= pagination.value.last_page) {
        loadInvoices(page)
      }
    }
    
    const downloadPDF = async (invoice) => {
      try {
        if (!invoice?.id) {
          throw new Error('Factura no válida')
        }
        await invoiceService.downloadPDF(invoice.id)
      } catch (error) {
        console.error('Error downloading PDF:', error)
      }
    }
    
    const markAsPaid = async (invoice) => {
      try {
        if (!invoice?.id) {
          throw new Error('Factura no válida')
        }
        await invoiceService.markAsPaid(invoice.id)
        invoice.status = 'paid'
        // Show success message
        console.log('Factura marcada como pagada')
      } catch (error) {
        console.error('Error marking as paid:', error)
      }
    }
    
    const auth = useAuthStore()
    const isAdmin = computed(() => auth.isAdmin)
    
    const errorMessage = ref('');
    
    const deleteInvoice = async (invoice) => {
      errorMessage.value = '';
      if (!confirm('¿Está seguro de eliminar esta factura?')) return;
      try {
        loading.value = true;
        await invoiceService.delete(invoice.id);
        await loadInvoices(); // Recarga la lista desde el backend
      } catch (err) {
        if (err?.response?.data?.message) {
          errorMessage.value = err.response.data.message;
        } else {
          errorMessage.value = 'Error al eliminar la factura';
        }
        console.error('Error eliminando factura:', err);
      } finally {
        loading.value = false;
      }
    };
    
    // Nueva lógica para el modal de eliminación
    const showDeleteModal = ref(false);
    const facturaSeleccionada = ref(null);
    
    const openDeleteModal = (invoice) => {
      facturaSeleccionada.value = invoice;
      showDeleteModal.value = true;
    };
    
    const closeDeleteModal = () => {
      showDeleteModal.value = false;
      facturaSeleccionada.value = null;
    };
    
    const confirmDeleteInvoice = async () => {
      errorMessage.value = '';
      try {
        loading.value = true;
        await invoiceService.delete(facturaSeleccionada.value.id);
        await loadInvoices();
        closeDeleteModal();
      } catch (err) {
        if (err?.response?.data?.message) {
          errorMessage.value = err.response.data.message;
        } else {
          errorMessage.value = 'Error al eliminar la factura';
        }
        closeDeleteModal();
      } finally {
        loading.value = false;
      }
    };
    
    onMounted(() => {
      loadInvoices()
    })
    
    return {
      loading,
      invoices,
      pagination,
      filters,
      visiblePages,
      formatDate,
      formatCurrency,
      isOverdue,
      getStatusClass,
      getStatusText,
      loadInvoices,
      handleSearch,
      changePage,
      downloadPDF,
      markAsPaid,
      isAdmin,
      deleteInvoice,
      errorMessage,
      showDeleteModal,
      openDeleteModal,
      closeDeleteModal,
      confirmDeleteInvoice
    }
  }
}
</script>
