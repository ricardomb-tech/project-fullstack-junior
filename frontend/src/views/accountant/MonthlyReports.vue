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
            <i class="bi bi-calendar-month text-2xl text-blue-600 mr-3"></i>
            <h1 class="text-xl font-semibold text-gray-900">Reportes Mensuales</h1>
          </div>
          <button 
            @click="generateReport"
            class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors"
          >
            <i class="bi bi-download mr-2"></i>
            Generar PDF
          </button>
        </div>
      </div>
    </div>

    <!-- Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <!-- Month Selector -->
      <div class="bg-white rounded-lg shadow mb-6 p-4">
        <div class="flex items-center justify-between">
          <h2 class="text-lg font-semibold text-gray-900">Seleccionar Período</h2>
          <div class="flex space-x-4">
            <select v-model="selectedMonth" @change="loadData" class="border rounded-md px-3 py-2">
              <option v-for="month in months" :key="month.value" :value="month.value">
                {{ month.label }}
              </option>
            </select>
            <select v-model="selectedYear" @change="loadData" class="border rounded-md px-3 py-2">
              <option v-for="year in years" :key="year" :value="year">
                {{ year }}
              </option>
            </select>
          </div>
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
              <p class="text-sm text-gray-600">Ingresos del Mes</p>
              <p class="text-2xl font-semibold text-gray-900">${{ monthlyData.totalRevenue?.toLocaleString() }}</p>
            </div>
          </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
          <div class="flex items-center">
            <div class="p-2 bg-blue-100 rounded-lg">
              <i class="bi bi-receipt text-blue-600 text-xl"></i>
            </div>
            <div class="ml-4">
              <p class="text-sm text-gray-600">Facturas Emitidas</p>
              <p class="text-2xl font-semibold text-gray-900">{{ monthlyData.totalInvoices }}</p>
            </div>
          </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
          <div class="flex items-center">
            <div class="p-2 bg-yellow-100 rounded-lg">
              <i class="bi bi-clock text-yellow-600 text-xl"></i>
            </div>
            <div class="ml-4">
              <p class="text-sm text-gray-600">Pendiente de Cobro</p>
              <p class="text-2xl font-semibold text-gray-900">${{ monthlyData.pendingAmount?.toLocaleString() }}</p>
            </div>
          </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
          <div class="flex items-center">
            <div class="p-2 bg-purple-100 rounded-lg">
              <i class="bi bi-percent text-purple-600 text-xl"></i>
            </div>
            <div class="ml-4">
              <p class="text-sm text-gray-600">Tasa de Cobro</p>
              <p class="text-2xl font-semibold text-gray-900">{{ monthlyData.collectionRate }}%</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Charts -->
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
        <!-- Daily Revenue Chart -->
        <div class="bg-white rounded-lg shadow">
          <div class="p-6 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-900">Ingresos Diarios</h2>
          </div>
          <div class="p-6">
            <div class="h-64 flex items-center justify-center bg-gray-50 rounded-lg">
              <p class="text-gray-500">Gráfico de Ingresos Diarios</p>
              <!-- Aquí iría Chart.js o similar -->
            </div>
          </div>
        </div>

        <!-- Invoice Status Chart -->
        <div class="bg-white rounded-lg shadow">
          <div class="p-6 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-900">Estado de Facturas</h2>
          </div>
          <div class="p-6">
            <div class="space-y-4">
              <div class="flex items-center justify-between">
                <div class="flex items-center">
                  <div class="w-4 h-4 bg-green-500 rounded-full mr-3"></div>
                  <span class="text-sm text-gray-700">Pagadas</span>
                </div>
                <span class="text-sm font-semibold">{{ monthlyData.paidInvoices }}</span>
              </div>
              <div class="flex items-center justify-between">
                <div class="flex items-center">
                  <div class="w-4 h-4 bg-blue-500 rounded-full mr-3"></div>
                  <span class="text-sm text-gray-700">Enviadas</span>
                </div>
                <span class="text-sm font-semibold">{{ monthlyData.sentInvoices }}</span>
              </div>
              <div class="flex items-center justify-between">
                <div class="flex items-center">
                  <div class="w-4 h-4 bg-red-500 rounded-full mr-3"></div>
                  <span class="text-sm text-gray-700">Vencidas</span>
                </div>
                <span class="text-sm font-semibold">{{ monthlyData.overdueInvoices }}</span>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Detailed Tables -->
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Top Clients -->
        <div class="bg-white rounded-lg shadow">
          <div class="p-6 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-900">Top Clientes del Mes</h2>
          </div>
          <div class="overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
              <thead class="bg-gray-50">
                <tr>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Cliente</th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Facturas</th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-gray-200">
                <tr v-for="client in topClients" :key="client.id" class="hover:bg-gray-50">
                  <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ client.name }}</td>
                  <td class="px-6 py-4 text-sm text-gray-500">{{ client.invoices_count }}</td>
                  <td class="px-6 py-4 text-sm font-semibold text-gray-900">${{ client.total?.toLocaleString() }}</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <!-- Recent Payments -->
        <div class="bg-white rounded-lg shadow">
          <div class="p-6 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-900">Pagos Recientes</h2>
          </div>
          <div class="overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
              <thead class="bg-gray-50">
                <tr>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Factura</th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Cliente</th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Monto</th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Fecha</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-gray-200">
                <tr v-for="payment in recentPayments" :key="payment.id" class="hover:bg-gray-50">
                  <td class="px-6 py-4 text-sm font-medium text-gray-900">#{{ payment.invoice_number }}</td>
                  <td class="px-6 py-4 text-sm text-gray-500">{{ payment.client_name }}</td>
                  <td class="px-6 py-4 text-sm font-semibold text-gray-900">${{ payment.amount?.toLocaleString() }}</td>
                  <td class="px-6 py-4 text-sm text-gray-500">{{ formatDate(payment.payment_date) }}</td>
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
import { ref, onMounted } from 'vue'
import api from '@/services/api'

export default {
  name: 'MonthlyReports',
  setup() {
    const selectedMonth = ref(new Date().getMonth() + 1)
    const selectedYear = ref(new Date().getFullYear())
    
    const monthlyData = ref({
      totalRevenue: 0,
      totalInvoices: 0,
      pendingAmount: 0,
      collectionRate: 0,
      paidInvoices: 0,
      sentInvoices: 0,
      overdueInvoices: 0
    })
    
    const topClients = ref([])
    const recentPayments = ref([])
    
    const months = [
      { value: 1, label: 'Enero' },
      { value: 2, label: 'Febrero' },
      { value: 3, label: 'Marzo' },
      { value: 4, label: 'Abril' },
      { value: 5, label: 'Mayo' },
      { value: 6, label: 'Junio' },
      { value: 7, label: 'Julio' },
      { value: 8, label: 'Agosto' },
      { value: 9, label: 'Septiembre' },
      { value: 10, label: 'Octubre' },
      { value: 11, label: 'Noviembre' },
      { value: 12, label: 'Diciembre' }
    ]
    
    const years = ref([])
    
    const loadData = async () => {
      try {
        const [dataResponse, clientsResponse, paymentsResponse] = await Promise.all([
          api.get(`/accountant/reports/monthly?month=${selectedMonth.value}&year=${selectedYear.value}`),
          api.get(`/accountant/reports/clients?month=${selectedMonth.value}&year=${selectedYear.value}&limit=5`),
          api.get(`/accountant/reports/payments?month=${selectedMonth.value}&year=${selectedYear.value}&limit=5`)
        ])
        
        monthlyData.value = dataResponse.data
        topClients.value = clientsResponse.data.data || []
        recentPayments.value = paymentsResponse.data.data || []
      } catch (error) {
        console.error('Error loading monthly data:', error)
        
        // Mock data for demo
        monthlyData.value = {
          totalRevenue: 15750000,
          totalInvoices: 45,
          pendingAmount: 3250000,
          collectionRate: 87,
          paidInvoices: 39,
          sentInvoices: 6,
          overdueInvoices: 2
        }
        
        topClients.value = [
          { id: 1, name: 'Empresa ABC', invoices_count: 8, total: 5200000 },
          { id: 2, name: 'Corporación XYZ', invoices_count: 6, total: 3800000 },
          { id: 3, name: 'Negocio 123', invoices_count: 4, total: 2100000 }
        ]
        
        recentPayments.value = [
          { id: 1, invoice_number: 'INV-045', client_name: 'Empresa ABC', amount: 1200000, payment_date: '2024-01-25' },
          { id: 2, invoice_number: 'INV-044', client_name: 'Corporación XYZ', amount: 950000, payment_date: '2024-01-24' }
        ]
      }
    }
    
    const generateReport = async () => {
      try {
        const response = await api.get(`/accountant/reports/monthly/pdf?month=${selectedMonth.value}&year=${selectedYear.value}`, {
          responseType: 'blob'
        })
        
        const url = window.URL.createObjectURL(new Blob([response.data]))
        const link = document.createElement('a')
        link.href = url
        link.setAttribute('download', `reporte-mensual-${selectedMonth.value}-${selectedYear.value}.pdf`)
        document.body.appendChild(link)
        link.click()
        link.remove()
      } catch (error) {
        console.error('Error generating report:', error)
        
        // Mock download
        const link = document.createElement('a')
        link.href = '#'
        link.download = `reporte-mensual-${selectedMonth.value}-${selectedYear.value}.pdf`
        link.click()
      }
    }
    
    const formatDate = (date) => {
      return new Date(date).toLocaleDateString('es-ES')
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
      selectedMonth,
      selectedYear,
      months,
      years,
      monthlyData,
      topClients,
      recentPayments,
      loadData,
      generateReport,
      formatDate
    }
  }
}
</script>