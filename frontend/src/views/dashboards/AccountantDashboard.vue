<template>
  <div>
    <!-- Header -->
    <div class="md:flex md:items-center md:justify-between mb-8">
      <div class="flex-1 min-w-0">
        <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:text-3xl sm:truncate">
          Panel de Contador
        </h2>
        <p class="mt-1 text-sm text-gray-500">
          Bienvenido {{ user?.name }}, analiza reportes financieros y estadísticas
        </p>
      </div>
      <div class="mt-4 flex md:mt-0 md:ml-4">
        <router-link
          to="/accountant/reports"
          class="ml-3 inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
        >
          <i class="bi bi-graph-up mr-2"></i>
          Ver Reportes
        </router-link>
      </div>
    </div>

    <!-- Period Selector -->
    <div class="mb-6 bg-white rounded-lg shadow p-4">
      <div class="flex items-center justify-between">
        <h2 class="text-lg font-semibold text-gray-900">Período de Análisis</h2>
        <div class="flex space-x-2">
          <select v-model="selectedPeriod" @change="loadData" class="border rounded-md px-3 py-2">
            <option value="this_month">Este Mes</option>
            <option value="last_month">Mes Anterior</option>
            <option value="this_quarter">Este Trimestre</option>
            <option value="this_year">Este Año</option>
          </select>
        </div>
      </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4 mb-8">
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
                  ${{ stats.totalRevenue?.toLocaleString() || 0 }}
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
              <i class="bi bi-receipt text-2xl text-blue-600"></i>
            </div>
            <div class="ml-5 w-0 flex-1">
              <dl>
                <dt class="text-sm font-medium text-gray-500 truncate">
                  Facturas Emitidas
                </dt>
                <dd class="text-lg font-medium text-gray-900">
                  {{ stats.totalInvoices || 0 }}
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
              <i class="bi bi-clock text-2xl text-yellow-600"></i>
            </div>
            <div class="ml-5 w-0 flex-1">
              <dl>
                <dt class="text-sm font-medium text-gray-500 truncate">
                  Por Cobrar
                </dt>
                <dd class="text-lg font-medium text-gray-900">
                  ${{ stats.pendingAmount?.toLocaleString() || 0 }}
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
              <i class="bi bi-graph-up text-2xl text-purple-600"></i>
            </div>
            <div class="ml-5 w-0 flex-1">
              <dl>
                <dt class="text-sm font-medium text-gray-500 truncate">
                  Tasa de Cobro
                </dt>
                <dd class="text-lg font-medium text-gray-900">
                  {{ stats.collectionRate || 0 }}%
                </dd>
              </dl>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Charts and Reports -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
      <!-- Revenue Chart -->
      <div class="bg-white overflow-hidden shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
          <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">
            <i class="bi bi-bar-chart-line text-blue-600 mr-2"></i>
            Ingresos por Mes
          </h3>
          <div class="h-64 flex items-center justify-center bg-gray-50 rounded-lg">
            <p class="text-gray-500">Gráfico de Ingresos</p>
          </div>
        </div>
      </div>

      <!-- Top Clients -->
      <div class="bg-white overflow-hidden shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
          <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">
            <i class="bi bi-people text-green-600 mr-2"></i>
            Top Clientes
          </h3>
          <div class="space-y-4">
            <div v-for="client in topClients" :key="client.id" class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
              <div>
                <h4 class="font-medium text-gray-900">{{ client.name }}</h4>
                <p class="text-sm text-gray-600">{{ client.invoices_count }} facturas</p>
              </div>
              <div class="text-right">
                <p class="font-semibold text-gray-900">${{ client.total_amount?.toLocaleString() }}</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Reports Section -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
      <!-- Monthly Reports -->
      <div class="bg-white overflow-hidden shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
          <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">
            <i class="bi bi-calendar-month text-indigo-600 mr-2"></i>
            Reportes Mensuales
          </h3>
          <div class="space-y-4">
            <button 
              @click="generateReport('monthly')"
              class="w-full text-left p-4 rounded-lg border hover:bg-gray-50 transition-colors"
            >
              <div class="flex items-center justify-between">
                <div>
                  <h4 class="font-medium text-gray-900">Reporte Mensual</h4>
                  <p class="text-sm text-gray-600">Resumen del mes actual</p>
                </div>
                <i class="bi bi-download text-gray-400"></i>
              </div>
            </button>
          </div>
        </div>
      </div>

      <!-- Yearly Reports -->
      <div class="bg-white overflow-hidden shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
          <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">
            <i class="bi bi-calendar text-purple-600 mr-2"></i>
            Reportes Anuales
          </h3>
          <div class="space-y-4">
            <button 
              @click="generateReport('yearly')"
              class="w-full text-left p-4 rounded-lg border hover:bg-gray-50 transition-colors"
            >
              <div class="flex items-center justify-between">
                <div>
                  <h4 class="font-medium text-gray-900">Reporte Anual</h4>
                  <p class="text-sm text-gray-600">Resumen del año actual</p>
                </div>
                <i class="bi bi-download text-gray-400"></i>
              </div>
            </button>
          </div>
        </div>
      </div>

      <!-- Client Reports -->
      <div class="bg-white overflow-hidden shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
          <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">
            <i class="bi bi-person-lines-fill text-green-600 mr-2"></i>
            Reportes de Clientes
          </h3>
          <div class="space-y-4">
            <button 
              @click="generateReport('clients')"
              class="w-full text-left p-4 rounded-lg border hover:bg-gray-50 transition-colors"
            >
              <div class="flex items-center justify-between">
                <div>
                  <h4 class="font-medium text-gray-900">Reporte de Clientes</h4>
                  <p class="text-sm text-gray-600">Análisis por cliente</p>
                </div>
                <i class="bi bi-download text-gray-400"></i>
              </div>
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import { ref, onMounted, computed } from 'vue'
import { useAuthStore } from '@/stores/auth'
import { useRouter } from 'vue-router'
import api from '@/services/api'

export default {
  name: 'AccountantDashboard',
  setup() {
    const authStore = useAuthStore()
    const router = useRouter()
    
    const selectedPeriod = ref('this_month')
    
    const stats = ref({
      totalRevenue: 0,
      totalInvoices: 0,
      pendingAmount: 0,
      collectionRate: 0
    })
    
    const topClients = ref([])
    
    const user = computed(() => authStore.user)
    
    const loadData = async () => {
      try {
        const [statsResponse, clientsResponse] = await Promise.all([
          api.get(`/accountant/dashboard?period=${selectedPeriod.value}`),
          api.get('/accountant/reports/clients?limit=5')
        ])
        
        stats.value = statsResponse.data.stats
        topClients.value = clientsResponse.data.data
      } catch (error) {
        console.error('Error loading accountant dashboard:', error)
      }
    }
    
    const navigateTo = (path) => {
      router.push(path)
    }
    
    const generateReport = async (type) => {
      try {
        const response = await api.get(`/accountant/reports/${type}?format=pdf&period=${selectedPeriod.value}`, {
          responseType: 'blob'
        })
        
        // Create download link
        const url = window.URL.createObjectURL(new Blob([response.data]))
        const link = document.createElement('a')
        link.href = url
        link.setAttribute('download', `reporte-${type}-${selectedPeriod.value}.pdf`)
        document.body.appendChild(link)
        link.click()
        link.remove()
      } catch (error) {
        console.error('Error generating report:', error)
      }
    }
    
    onMounted(() => {
      loadData()
    })
    
    return {
      selectedPeriod,
      stats,
      topClients,
      user,
      loadData,
      navigateTo,
      generateReport
    }
  }
}
</script>