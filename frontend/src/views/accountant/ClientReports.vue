<template>
  <div class="min-h-screen bg-gray-50">
    <!-- Header -->
    <div class="bg-white shadow-sm border-b border-gray-200">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
          <div class="flex items-center">
            <button @click="$router.go(-1)" class="mr-4 text-gray-600 hover:text-gray-800">
              <i class="bi bi-arrow-left text-xl"></i>
            </button>
            <i class="bi bi-person-lines-fill text-2xl text-green-600 mr-3"></i>
            <h1 class="text-xl font-semibold text-gray-900">Reportes de Clientes</h1>
          </div>
          <button 
            @click="generateReport"
            class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition-colors"
          >
            <i class="bi bi-download mr-2"></i>
            Generar PDF
          </button>
        </div>
      </div>
    </div>

    <!-- Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <!-- Filters -->
      <div class="bg-white rounded-lg shadow mb-6 p-4">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Buscar Cliente</label>
            <input 
              v-model="searchTerm"
              type="text" 
              placeholder="Nombre del cliente..."
              class="w-full border rounded-md px-3 py-2"
            >
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Período</label>
            <select v-model="selectedPeriod" @change="loadData" class="w-full border rounded-md px-3 py-2">
              <option value="this_month">Este Mes</option>
              <option value="last_month">Mes Anterior</option>
              <option value="this_quarter">Este Trimestre</option>
              <option value="this_year">Este Año</option>
            </select>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Estado</label>
            <select v-model="filterStatus" class="w-full border rounded-md px-3 py-2">
              <option value="">Todos</option>
              <option value="active">Activos</option>
              <option value="inactive">Inactivos</option>
              <option value="overdue">Con Vencidos</option>
            </select>
          </div>
          <div class="flex items-end">
            <button 
              @click="clearFilters"
              class="px-4 py-2 text-gray-600 border rounded-md hover:bg-gray-50"
            >
              Limpiar
            </button>
          </div>
        </div>
      </div>

      <!-- Summary Cards -->
      <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow p-6">
          <div class="flex items-center">
            <div class="p-2 bg-blue-100 rounded-lg">
              <i class="bi bi-people text-blue-600 text-xl"></i>
            </div>
            <div class="ml-4">
              <p class="text-sm text-gray-600">Total Clientes</p>
              <p class="text-2xl font-semibold text-gray-900">{{ stats.totalClients }}</p>
            </div>
          </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
          <div class="flex items-center">
            <div class="p-2 bg-green-100 rounded-lg">
              <i class="bi bi-graph-up text-green-600 text-xl"></i>
            </div>
            <div class="ml-4">
              <p class="text-sm text-gray-600">Clientes Activos</p>
              <p class="text-2xl font-semibold text-gray-900">{{ stats.activeClients }}</p>
            </div>
          </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
          <div class="flex items-center">
            <div class="p-2 bg-yellow-100 rounded-lg">
              <i class="bi bi-currency-dollar text-yellow-600 text-xl"></i>
            </div>
            <div class="ml-4">
              <p class="text-sm text-gray-600">Ingresos Promedio</p>
              <p class="text-2xl font-semibold text-gray-900">${{ stats.averageRevenue?.toLocaleString() }}</p>
            </div>
          </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
          <div class="flex items-center">
            <div class="p-2 bg-red-100 rounded-lg">
              <i class="bi bi-exclamation-triangle text-red-600 text-xl"></i>
            </div>
            <div class="ml-4">
              <p class="text-sm text-gray-600">Con Vencidos</p>
              <p class="text-2xl font-semibold text-gray-900">{{ stats.overdueClients }}</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Clients Table -->
      <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="overflow-x-auto">
          <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
              <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Cliente
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Facturas
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Total Facturado
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Total Pagado
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Pendiente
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
              <tr v-for="client in filteredClients" :key="client.id" class="hover:bg-gray-50">
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="flex items-center">
                    <div class="flex-shrink-0 h-10 w-10">
                      <div class="h-10 w-10 rounded-full bg-gray-300 flex items-center justify-center">
                        <i class="bi bi-person text-gray-600"></i>
                      </div>
                    </div>
                    <div class="ml-4">
                      <div class="text-sm font-medium text-gray-900">{{ client.name }}</div>
                      <div class="text-sm text-gray-500">{{ client.email }}</div>
                      <div v-if="client.phone" class="text-xs text-gray-400">{{ client.phone }}</div>
                    </div>
                  </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                  <div class="flex flex-col">
                    <span class="font-medium">{{ client.total_invoices }}</span>
                    <span class="text-xs text-gray-500">
                      {{ client.paid_invoices }} pagadas
                    </span>
                  </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                  ${{ client.total_billed?.toLocaleString() }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-green-600 font-medium">
                  ${{ client.total_paid?.toLocaleString() }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                  <span :class="client.pending_amount > 0 ? 'text-red-600' : 'text-gray-500'">
                    ${{ client.pending_amount?.toLocaleString() }}
                  </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <span :class="getStatusBadgeClass(client)" class="px-2 py-1 text-xs font-semibold rounded-full">
                    {{ getStatusLabel(client) }}
                  </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-2">
                  <button 
                    @click="viewClientDetail(client)"
                    class="text-blue-600 hover:text-blue-900"
                    title="Ver detalles"
                  >
                    <i class="bi bi-eye"></i>
                  </button>
                  <button 
                    @click="generateClientReport(client)"
                    class="text-green-600 hover:text-green-900"
                    title="Reporte individual"
                  >
                    <i class="bi bi-file-earmark-text"></i>
                  </button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
        
        <!-- Empty State -->
        <div v-if="filteredClients.length === 0" class="text-center py-12">
          <i class="bi bi-people text-4xl text-gray-400 mb-4"></i>
          <p class="text-gray-500">No se encontraron clientes</p>
        </div>
      </div>
    </div>

    <!-- Client Detail Modal -->
    <div v-if="detailModal.show" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
      <div class="bg-white rounded-lg p-6 w-full max-w-2xl max-h-screen overflow-y-auto">
        <div class="flex justify-between items-center mb-4">
          <h3 class="text-lg font-semibold">Detalles del Cliente</h3>
          <button @click="closeDetailModal" class="text-gray-500 hover:text-gray-700">
            <i class="bi bi-x-lg"></i>
          </button>
        </div>
        
        <div v-if="detailModal.client" class="space-y-6">
          <!-- Client Info -->
          <div class="grid grid-cols-2 gap-4">
            <div>
              <label class="block text-sm font-medium text-gray-700">Nombre</label>
              <p class="text-sm text-gray-900">{{ detailModal.client.name }}</p>
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700">Email</label>
              <p class="text-sm text-gray-900">{{ detailModal.client.email }}</p>
            </div>
          </div>
          
          <!-- Financial Summary -->
          <div class="border-t pt-4">
            <h4 class="font-medium text-gray-900 mb-3">Resumen Financiero</h4>
            <div class="grid grid-cols-3 gap-4">
              <div class="text-center p-3 bg-blue-50 rounded-lg">
                <p class="text-sm text-gray-600">Total Facturado</p>
                <p class="text-lg font-semibold text-blue-600">${{ detailModal.client.total_billed?.toLocaleString() }}</p>
              </div>
              <div class="text-center p-3 bg-green-50 rounded-lg">
                <p class="text-sm text-gray-600">Total Pagado</p>
                <p class="text-lg font-semibold text-green-600">${{ detailModal.client.total_paid?.toLocaleString() }}</p>
              </div>
              <div class="text-center p-3 bg-red-50 rounded-lg">
                <p class="text-sm text-gray-600">Pendiente</p>
                <p class="text-lg font-semibold text-red-600">${{ detailModal.client.pending_amount?.toLocaleString() }}</p>
              </div>
            </div>
          </div>
          
          <!-- Recent Invoices -->
          <div class="border-t pt-4">
            <h4 class="font-medium text-gray-900 mb-3">Facturas Recientes</h4>
            <div class="space-y-2">
              <div v-for="invoice in detailModal.client.recent_invoices" :key="invoice.id" 
                   class="flex justify-between items-center p-2 bg-gray-50 rounded">
                <div>
                  <span class="text-sm font-medium">#{{ invoice.invoice_number }}</span>
                  <span class="text-xs text-gray-500 ml-2">{{ formatDate(invoice.issue_date) }}</span>
                </div>
                <div class="text-right">
                  <span class="text-sm font-medium">${{ invoice.total?.toLocaleString() }}</span>
                  <span :class="getInvoiceStatusClass(invoice.status)" class="text-xs ml-2 px-2 py-1 rounded-full">
                    {{ getInvoiceStatusLabel(invoice.status) }}
                  </span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import { ref, computed, onMounted } from 'vue'
import api from '@/services/api'

export default {
  name: 'ClientReports',
  setup() {
    const searchTerm = ref('')
    const selectedPeriod = ref('this_month')
    const filterStatus = ref('')
    
    const clients = ref([])
    const stats = ref({
      totalClients: 0,
      activeClients: 0,
      averageRevenue: 0,
      overdueClients: 0
    })
    
    const detailModal = ref({
      show: false,
      client: null
    })
    
    const filteredClients = computed(() => {
      return clients.value.filter(client => {
        const matchesSearch = !searchTerm.value || 
          client.name.toLowerCase().includes(searchTerm.value.toLowerCase()) ||
          client.email.toLowerCase().includes(searchTerm.value.toLowerCase())
        
        const matchesStatus = !filterStatus.value || getClientStatus(client) === filterStatus.value
        
        return matchesSearch && matchesStatus
      })
    })
    
    const loadData = async () => {
      try {
        const response = await api.get(`/accountant/reports/clients?period=${selectedPeriod.value}`)
        clients.value = response.data.data || []
        stats.value = response.data.stats || {}
      } catch (error) {
        console.error('Error loading client data:', error)
        
        // Mock data for demo
        clients.value = [
          {
            id: 1,
            name: 'Empresa ABC',
            email: 'contacto@empresaabc.com',
            phone: '+57 300 123 4567',
            total_invoices: 12,
            paid_invoices: 10,
            total_billed: 6200000,
            total_paid: 5800000,
            pending_amount: 400000,
            recent_invoices: [
              { id: 1, invoice_number: 'INV-045', issue_date: '2024-01-20', total: 800000, status: 'paid' },
              { id: 2, invoice_number: 'INV-042', issue_date: '2024-01-15', total: 600000, status: 'sent' }
            ]
          },
          {
            id: 2,
            name: 'Corporación XYZ',
            email: 'admin@corpxyz.com',
            phone: '+57 301 234 5678',
            total_invoices: 8,
            paid_invoices: 8,
            total_billed: 4800000,
            total_paid: 4800000,
            pending_amount: 0,
            recent_invoices: [
              { id: 3, invoice_number: 'INV-041', issue_date: '2024-01-10', total: 1200000, status: 'paid' }
            ]
          }
        ]
        
        stats.value = {
          totalClients: 25,
          activeClients: 22,
          averageRevenue: 2850000,
          overdueClients: 3
        }
      }
    }
    
    const getClientStatus = (client) => {
      if (client.pending_amount > 0) return 'overdue'
      if (client.total_invoices > 0) return 'active'
      return 'inactive'
    }
    
    const getStatusLabel = (client) => {
      const status = getClientStatus(client)
      const labels = {
        active: 'Activo',
        inactive: 'Inactivo',
        overdue: 'Con Vencidos'
      }
      return labels[status] || status
    }
    
    const getStatusBadgeClass = (client) => {
      const status = getClientStatus(client)
      const classes = {
        active: 'bg-green-100 text-green-800',
        inactive: 'bg-gray-100 text-gray-800',
        overdue: 'bg-red-100 text-red-800'
      }
      return classes[status] || 'bg-gray-100 text-gray-800'
    }
    
    const getInvoiceStatusLabel = (status) => {
      const labels = {
        draft: 'Borrador',
        sent: 'Enviada',
        paid: 'Pagada',
        overdue: 'Vencida'
      }
      return labels[status] || status
    }
    
    const getInvoiceStatusClass = (status) => {
      const classes = {
        draft: 'bg-gray-100 text-gray-800',
        sent: 'bg-blue-100 text-blue-800',
        paid: 'bg-green-100 text-green-800',
        overdue: 'bg-red-100 text-red-800'
      }
      return classes[status] || 'bg-gray-100 text-gray-800'
    }
    
    const formatDate = (date) => {
      return new Date(date).toLocaleDateString('es-ES')
    }
    
    const clearFilters = () => {
      searchTerm.value = ''
      filterStatus.value = ''
    }
    
    const viewClientDetail = (client) => {
      detailModal.value = {
        show: true,
        client: client
      }
    }
    
    const closeDetailModal = () => {
      detailModal.value = {
        show: false,
        client: null
      }
    }
    
    const generateClientReport = (client) => {
      // Mock download
      const link = document.createElement('a')
      link.href = '#'
      link.download = `reporte-cliente-${client.name.toLowerCase().replace(/\s+/g, '-')}.pdf`
      link.click()
    }
    
    const generateReport = () => {
      // Mock download
      const link = document.createElement('a')
      link.href = '#'
      link.download = `reporte-clientes-${selectedPeriod.value}.pdf`
      link.click()
    }
    
    onMounted(() => {
      loadData()
    })
    
    return {
      searchTerm,
      selectedPeriod,
      filterStatus,
      clients,
      filteredClients,
      stats,
      detailModal,
      loadData,
      getStatusLabel,
      getStatusBadgeClass,
      getInvoiceStatusLabel,
      getInvoiceStatusClass,
      formatDate,
      clearFilters,
      viewClientDetail,
      closeDetailModal,
      generateClientReport,
      generateReport
    }
  }
}
</script>