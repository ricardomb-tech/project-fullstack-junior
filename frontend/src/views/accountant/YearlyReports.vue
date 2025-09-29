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
            <i class="bi bi-calendar text-2xl text-purple-600 mr-3"></i>
            <h1 class="text-xl font-semibold text-gray-900">Reportes Anuales</h1>
          </div>
          <button 
            @click="generateReport"
            class="bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700 transition-colors"
          >
            <i class="bi bi-download mr-2"></i>
            Generar PDF
          </button>
        </div>
      </div>
    </div>

    <!-- Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <!-- Year Selector -->
      <div class="bg-white rounded-lg shadow mb-6 p-4">
        <div class="flex items-center justify-between">
          <h2 class="text-lg font-semibold text-gray-900">Seleccionar Año</h2>
          <select v-model="selectedYear" @change="loadData" class="border rounded-md px-3 py-2">
            <option v-for="year in years" :key="year" :value="year">
              {{ year }}
            </option>
          </select>
        </div>
      </div>

      <!-- Summary Cards -->
      <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow p-6">
          <div class="flex items-center">
            <div class="p-2 bg-green-100 rounded-lg">
              <i class="bi bi-currency-dollar text-green-600 text-xl"></i>
            </div>
            <div class="ml-4">
              <p class="text-sm text-gray-600">Ingresos del Año</p>
              <p class="text-2xl font-semibold text-gray-900">${{ yearlyData.totalRevenue?.toLocaleString() }}</p>
            </div>
          </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
          <div class="flex items-center">
            <div class="p-2 bg-blue-100 rounded-lg">
              <i class="bi bi-receipt text-blue-600 text-xl"></i>
            </div>
            <div class="ml-4">
              <p class="text-sm text-gray-600">Total Facturas</p>
              <p class="text-2xl font-semibold text-gray-900">{{ yearlyData.totalInvoices }}</p>
            </div>
          </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
          <div class="flex items-center">
            <div class="p-2 bg-yellow-100 rounded-lg">
              <i class="bi bi-graph-up text-yellow-600 text-xl"></i>
            </div>
            <div class="ml-4">
              <p class="text-sm text-gray-600">Crecimiento</p>
              <p class="text-2xl font-semibold text-gray-900">+{{ yearlyData.growthRate }}%</p>
            </div>
          </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
          <div class="flex items-center">
            <div class="p-2 bg-purple-100 rounded-lg">
              <i class="bi bi-people text-purple-600 text-xl"></i>
            </div>
            <div class="ml-4">
              <p class="text-sm text-gray-600">Clientes Activos</p>
              <p class="text-2xl font-semibold text-gray-900">{{ yearlyData.activeClients }}</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Monthly Breakdown Chart -->
      <div class="bg-white rounded-lg shadow mb-8">
        <div class="p-6 border-b border-gray-200">
          <h2 class="text-lg font-semibold text-gray-900">Ingresos por Mes</h2>
        </div>
        <div class="p-6">
          <div class="h-80 flex items-center justify-center bg-gray-50 rounded-lg">
            <p class="text-gray-500">Gráfico de Ingresos Mensuales</p>
            <!-- Aquí iría Chart.js -->
          </div>
        </div>
      </div>

      <!-- Quarterly Summary -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <div class="bg-white rounded-lg shadow">
          <div class="p-6 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-900">Resumen Trimestral</h2>
          </div>
          <div class="p-6">
            <div class="space-y-4">
              <div v-for="quarter in quarterlyData" :key="quarter.quarter" class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                <div>
                  <h4 class="font-medium text-gray-900">{{ quarter.name }}</h4>
                  <p class="text-sm text-gray-600">{{ quarter.invoices }} facturas</p>
                </div>
                <div class="text-right">
                  <p class="font-semibold text-gray-900">${{ quarter.revenue?.toLocaleString() }}</p>
                  <p :class="quarter.growth >= 0 ? 'text-green-600' : 'text-red-600'" class="text-sm">
                    {{ quarter.growth >= 0 ? '+' : '' }}{{ quarter.growth }}%
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="bg-white rounded-lg shadow">
          <div class="p-6 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-900">Top Clientes del Año</h2>
          </div>
          <div class="p-6">
            <div class="space-y-4">
              <div v-for="client in topClients" :key="client.id" class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                <div>
                  <h4 class="font-medium text-gray-900">{{ client.name }}</h4>
                  <p class="text-sm text-gray-600">{{ client.invoices_count }} facturas</p>
                </div>
                <div class="text-right">
                  <p class="font-semibold text-gray-900">${{ client.total?.toLocaleString() }}</p>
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
import { ref, onMounted } from 'vue'
import api from '@/services/api'

export default {
  name: 'YearlyReports',
  setup() {
    const selectedYear = ref(new Date().getFullYear())
    const years = ref([])
    
    const yearlyData = ref({
      totalRevenue: 0,
      totalInvoices: 0,
      growthRate: 0,
      activeClients: 0
    })
    
    const quarterlyData = ref([])
    const topClients = ref([])
    
    const loadData = async () => {
      try {
        const [dataResponse, clientsResponse] = await Promise.all([
          api.get(`/accountant/reports/yearly?year=${selectedYear.value}`),
          api.get(`/accountant/reports/clients?year=${selectedYear.value}&limit=5`)
        ])
        
        yearlyData.value = dataResponse.data
        topClients.value = clientsResponse.data.data || []
        quarterlyData.value = dataResponse.data.quarters || []
      } catch (error) {
        console.error('Error loading yearly data:', error)
        
        // Mock data for demo
        yearlyData.value = {
          totalRevenue: 189000000,
          totalInvoices: 540,
          growthRate: 15.3,
          activeClients: 85
        }
        
        quarterlyData.value = [
          { quarter: 1, name: 'Q1 2024', invoices: 120, revenue: 42000000, growth: 12.5 },
          { quarter: 2, name: 'Q2 2024', invoices: 135, revenue: 48000000, growth: 14.3 },
          { quarter: 3, name: 'Q3 2024', invoices: 140, revenue: 51000000, growth: 16.7 },
          { quarter: 4, name: 'Q4 2024', invoices: 145, revenue: 48000000, growth: 18.2 }
        ]
        
        topClients.value = [
          { id: 1, name: 'Empresa ABC', invoices_count: 96, total: 62400000 },
          { id: 2, name: 'Corporación XYZ', invoices_count: 72, total: 45600000 },
          { id: 3, name: 'Negocio 123', invoices_count: 48, total: 25200000 }
        ]
      }
    }
    
    const generateReport = async () => {
      try {
        const response = await api.get(`/accountant/reports/yearly/pdf?year=${selectedYear.value}`, {
          responseType: 'blob'
        })
        
        const url = window.URL.createObjectURL(new Blob([response.data]))
        const link = document.createElement('a')
        link.href = url
        link.setAttribute('download', `reporte-anual-${selectedYear.value}.pdf`)
        document.body.appendChild(link)
        link.click()
        link.remove()
      } catch (error) {
        console.error('Error generating report:', error)
        
        // Mock download
        const link = document.createElement('a')
        link.href = '#'
        link.download = `reporte-anual-${selectedYear.value}.pdf`
        link.click()
      }
    }
    
    onMounted(() => {
      // Generate years array
      const currentYear = new Date().getFullYear()
      for (let i = currentYear; i >= currentYear - 5; i--) {
        years.value.push(i)
      }
      
      loadData()
    })
    
    return {
      selectedYear,
      years,
      yearlyData,
      quarterlyData,
      topClients,
      loadData,
      generateReport
    }
  }
}
</script>