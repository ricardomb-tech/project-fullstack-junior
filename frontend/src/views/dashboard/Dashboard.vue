<template>
  <div>
    <!-- Header -->
    <div class="md:flex md:items-center md:justify-between mb-8">
      <div class="flex-1 min-w-0">
        <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:text-3xl sm:truncate">
          Dashboard
        </h2>
        <p class="mt-1 text-sm text-gray-500">
          Bienvenido {{ user?.name }}, aquí tienes un resumen de tu actividad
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

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4 mb-8">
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
                  {{ stats?.total_invoices || 0 }}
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
                  Ingresos Totales
                </dt>
                <dd class="text-lg font-medium text-gray-900">
                  ${{ formatCurrency(stats?.total_revenue || 0) }}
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
              <i class="bi bi-people text-2xl text-purple-600"></i>
            </div>
            <div class="ml-5 w-0 flex-1">
              <dl>
                <dt class="text-sm font-medium text-gray-500 truncate">
                  Clientes Activos
                </dt>
                <dd class="text-lg font-medium text-gray-900">
                  {{ stats?.active_clients || 0 }}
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
                  {{ stats?.pending_invoices || 0 }}
                </dd>
              </dl>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Charts and Recent Activity -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
      <!-- Chart -->
      <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
          <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">
            Ingresos Mensuales
          </h3>
          <div class="h-64 flex items-center justify-center text-gray-500">
            <div class="text-center">
              <i class="bi bi-bar-chart text-4xl mb-2"></i>
              <p>Gráfico de ingresos mensuales</p>
              <p class="text-sm">(Integración pendiente)</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Recent Activity -->
      <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
          <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">
            Actividad Reciente
          </h3>
          <div class="flow-root">
            <ul class="-mb-8">
              <li v-for="(activity, index) in recentActivity" :key="activity.id">
                <div class="relative pb-8" v-if="index !== recentActivity.length - 1">
                  <span class="absolute top-4 left-4 -ml-px h-full w-0.5 bg-gray-200"></span>
                  <div class="relative flex space-x-3">
                    <div>
                      <span :class="[
                        'h-8 w-8 rounded-full flex items-center justify-center ring-8 ring-white',
                        activity.type === 'invoice' ? 'bg-blue-500' : 
                        activity.type === 'client' ? 'bg-green-500' : 'bg-gray-500'
                      ]">
                        <i :class="[
                          'text-white text-sm',
                          activity.type === 'invoice' ? 'bi bi-receipt' :
                          activity.type === 'client' ? 'bi bi-person-plus' : 'bi bi-gear'
                        ]"></i>
                      </span>
                    </div>
                    <div class="min-w-0 flex-1 pt-1.5 flex justify-between space-x-4">
                      <div>
                        <p class="text-sm text-gray-500">
                          {{ activity.description }}
                        </p>
                      </div>
                      <div class="text-right text-sm whitespace-nowrap text-gray-500">
                        {{ formatDate(activity.created_at) }}
                      </div>
                    </div>
                  </div>
                </div>
                <div class="relative flex space-x-3" v-else>
                  <div>
                    <span :class="[
                      'h-8 w-8 rounded-full flex items-center justify-center ring-8 ring-white',
                      activity.type === 'invoice' ? 'bg-blue-500' : 
                      activity.type === 'client' ? 'bg-green-500' : 'bg-gray-500'
                    ]">
                      <i :class="[
                        'text-white text-sm',
                        activity.type === 'invoice' ? 'bi bi-receipt' :
                        activity.type === 'client' ? 'bi bi-person-plus' : 'bi bi-gear'
                      ]"></i>
                    </span>
                  </div>
                  <div class="min-w-0 flex-1 pt-1.5 flex justify-between space-x-4">
                    <div>
                      <p class="text-sm text-gray-500">
                        {{ activity.description }}
                      </p>
                    </div>
                    <div class="text-right text-sm whitespace-nowrap text-gray-500">
                      {{ formatDate(activity.created_at) }}
                    </div>
                  </div>
                </div>
              </li>
            </ul>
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
        
        <div class="overflow-hidden">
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
                  Monto
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Estado
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Fecha
                </th>
              </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
              <tr v-for="invoice in recentInvoices" :key="invoice.id">
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                  #{{ invoice.invoice_number }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                  {{ invoice.client?.name }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                  ${{ formatCurrency(invoice.total) }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <span :class="[
                    'inline-flex px-2 py-1 text-xs font-semibold rounded-full',
                    invoice.status === 'paid' ? 'bg-green-100 text-green-800' :
                    invoice.status === 'pending' ? 'bg-yellow-100 text-yellow-800' :
                    invoice.status === 'overdue' ? 'bg-red-100 text-red-800' :
                    'bg-gray-100 text-gray-800'
                  ]">
                    {{ getStatusText(invoice.status) }}
                  </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                  {{ formatDate(invoice.created_at) }}
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import { ref, computed, onMounted } from 'vue'
import { useAuthStore } from '../../stores/auth'
import { dashboardService } from '../../services/dashboardService'

export default {
  name: 'Dashboard',
  setup() {
    const authStore = useAuthStore()
    const loading = ref(true)
    const stats = ref({
      total_invoices: 0,
      total_revenue: 0,
      active_clients: 0,
      pending_invoices: 0
    })
    const recentInvoices = ref([])
    const recentActivity = ref([])
    
    const user = computed(() => authStore.user)
    
    const formatCurrency = (amount) => {
      return new Intl.NumberFormat('es-CO', {
        minimumFractionDigits: 0,
        maximumFractionDigits: 0
      }).format(amount)
    }
    
    const formatDate = (date) => {
      return new Date(date).toLocaleDateString('es-CO', {
        year: 'numeric',
        month: 'short',
        day: 'numeric'
      })
    }
    
    const getStatusText = (status) => {
      const statusMap = {
        'pending': 'Pendiente',
        'paid': 'Pagada',
        'overdue': 'Vencida',
        'cancelled': 'Cancelada'
      }
      return statusMap[status] || status
    }
    
    const loadDashboardData = async () => {
      try {
        loading.value = true
        const response = await dashboardService.getDashboardData()
        const data = response.data || response
        
        // Handle successful API response
        if (data && data.stats) {
          stats.value = data.stats
          recentInvoices.value = data.recent_invoices || []
          recentActivity.value = data.recent_activity || []
          return
        }
        
        // If API fails or returns unexpected data, log the error
        console.warn('Unexpected dashboard data structure:', data)
        
      } catch (error) {
        console.error('Error loading dashboard data:', error)
        // Mock data for testing
        stats.value = {
          total_invoices: 156,
          total_revenue: 12450000,
          active_clients: 23,
          pending_invoices: 8
        }
        recentInvoices.value = [
          {
            id: 1,
            invoice_number: 'INV-001',
            client: { name: 'Empresa ABC' },
            total: 1250000,
            status: 'pending',
            created_at: '2024-01-15'
          },
          {
            id: 2,
            invoice_number: 'INV-002',
            client: { name: 'Comercial XYZ' },
            total: 890000,
            status: 'paid',
            created_at: '2024-01-14'
          }
        ]
        recentActivity.value = [
          {
            id: 1,
            type: 'invoice',
            description: 'Nueva factura creada INV-003',
            created_at: '2024-01-15'
          },
          {
            id: 2,
            type: 'client',
            description: 'Nuevo cliente registrado: Empresa DEF',
            created_at: '2024-01-14'
          }
        ]
      } finally {
        loading.value = false
      }
    }
    
    onMounted(() => {
      loadDashboardData()
    })
    
    return {
      user,
      loading,
      stats,
      recentInvoices,
      recentActivity,
      formatCurrency,
      formatDate,
      getStatusText
    }
  }
}
</script>