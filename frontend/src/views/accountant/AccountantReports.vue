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
            <i class="bi bi-bar-chart text-2xl text-indigo-600 mr-3"></i>
            <h1 class="text-xl font-semibold text-gray-900">Reportes Contables</h1>
          </div>
        </div>
      </div>
    </div>

    <!-- Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <!-- Quick Actions -->
      <div class="bg-white rounded-lg shadow mb-8 p-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Acciones Rápidas</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
          <button 
            @click="generateQuickReport('monthly')"
            class="p-4 border rounded-lg hover:bg-gray-50 text-left transition-colors"
          >
            <i class="bi bi-calendar-month text-blue-600 text-2xl mb-2"></i>
            <h3 class="font-medium text-gray-900">Reporte Mensual</h3>
            <p class="text-sm text-gray-600">Generar reporte del mes actual</p>
          </button>
          
          <button 
            @click="generateQuickReport('quarterly')"
            class="p-4 border rounded-lg hover:bg-gray-50 text-left transition-colors"
          >
            <i class="bi bi-calendar3 text-green-600 text-2xl mb-2"></i>
            <h3 class="font-medium text-gray-900">Reporte Trimestral</h3>
            <p class="text-sm text-gray-600">Generar reporte del trimestre</p>
          </button>
          
          <button 
            @click="generateQuickReport('yearly')"
            class="p-4 border rounded-lg hover:bg-gray-50 text-left transition-colors"
          >
            <i class="bi bi-calendar text-purple-600 text-2xl mb-2"></i>
            <h3 class="font-medium text-gray-900">Reporte Anual</h3>
            <p class="text-sm text-gray-600">Generar reporte del año</p>
          </button>
        </div>
      </div>

      <!-- Report Generator -->
      <div class="bg-white rounded-lg shadow mb-8">
        <div class="p-6 border-b border-gray-200">
          <h2 class="text-lg font-semibold text-gray-900">Generador de Reportes Personalizados</h2>
        </div>
        <div class="p-6">
          <form @submit.prevent="generateCustomReport" class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Tipo de Reporte</label>
                <select v-model="customReport.type" required class="w-full border rounded-md px-3 py-2">
                  <option value="">Seleccionar tipo</option>
                  <option value="financial">Financiero</option>
                  <option value="clients">Clientes</option>
                  <option value="invoices">Facturas</option>
                  <option value="payments">Pagos</option>
                  <option value="taxes">Impuestos</option>
                </select>
              </div>
              
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Período</label>
                <select v-model="customReport.period" required class="w-full border rounded-md px-3 py-2">
                  <option value="">Seleccionar período</option>
                  <option value="this_month">Este Mes</option>
                  <option value="last_month">Mes Anterior</option>
                  <option value="this_quarter">Este Trimestre</option>
                  <option value="last_quarter">Trimestre Anterior</option>
                  <option value="this_year">Este Año</option>
                  <option value="last_year">Año Anterior</option>
                  <option value="custom">Personalizado</option>
                </select>
              </div>
              
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Formato</label>
                <select v-model="customReport.format" required class="w-full border rounded-md px-3 py-2">
                  <option value="pdf">PDF</option>
                  <option value="excel">Excel</option>
                  <option value="csv">CSV</option>
                </select>
              </div>
            </div>
            
            <!-- Custom Date Range -->
            <div v-if="customReport.period === 'custom'" class="grid grid-cols-1 md:grid-cols-2 gap-6">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Fecha Desde</label>
                <input 
                  v-model="customReport.dateFrom" 
                  type="date" 
                  required 
                  class="w-full border rounded-md px-3 py-2"
                >
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Fecha Hasta</label>
                <input 
                  v-model="customReport.dateTo" 
                  type="date" 
                  required 
                  class="w-full border rounded-md px-3 py-2"
                >
              </div>
            </div>
            
            <!-- Filters -->
            <div class="border-t pt-6">
              <h3 class="text-md font-medium text-gray-900 mb-4">Filtros Adicionales</h3>
              <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div v-if="customReport.type === 'clients' || customReport.type === 'invoices'">
                  <label class="block text-sm font-medium text-gray-700 mb-2">Cliente</label>
                  <select v-model="customReport.clientId" class="w-full border rounded-md px-3 py-2">
                    <option value="">Todos los clientes</option>
                    <option v-for="client in clients" :key="client.id" :value="client.id">
                      {{ client.name }}
                    </option>
                  </select>
                </div>
                
                <div v-if="customReport.type === 'invoices'">
                  <label class="block text-sm font-medium text-gray-700 mb-2">Estado de Factura</label>
                  <select v-model="customReport.invoiceStatus" class="w-full border rounded-md px-3 py-2">
                    <option value="">Todos los estados</option>
                    <option value="draft">Borrador</option>
                    <option value="sent">Enviada</option>
                    <option value="paid">Pagada</option>
                    <option value="overdue">Vencida</option>
                  </select>
                </div>
                
                <div v-if="customReport.type === 'payments'">
                  <label class="block text-sm font-medium text-gray-700 mb-2">Método de Pago</label>
                  <select v-model="customReport.paymentMethod" class="w-full border rounded-md px-3 py-2">
                    <option value="">Todos los métodos</option>
                    <option value="bank_transfer">Transferencia</option>
                    <option value="credit_card">Tarjeta</option>
                    <option value="cash">Efectivo</option>
                    <option value="check">Cheque</option>
                  </select>
                </div>
              </div>
            </div>
            
            <div class="flex justify-end">
              <button 
                type="submit" 
                :disabled="generating"
                class="px-6 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 disabled:opacity-50"
              >
                <span v-if="generating">Generando...</span>
                <span v-else>Generar Reporte</span>
              </button>
            </div>
          </form>
        </div>
      </div>

      <!-- Recent Reports -->
      <div class="bg-white rounded-lg shadow">
        <div class="p-6 border-b border-gray-200">
          <div class="flex justify-between items-center">
            <h2 class="text-lg font-semibold text-gray-900">Reportes Recientes</h2>
            <button 
              @click="loadRecentReports" 
              class="text-indigo-600 hover:text-indigo-800"
            >
              <i class="bi bi-arrow-clockwise"></i>
            </button>
          </div>
        </div>
        <div class="overflow-hidden">
          <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
              <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Reporte
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Tipo
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Período
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Generado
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
              <tr v-for="report in recentReports" :key="report.id" class="hover:bg-gray-50">
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="text-sm font-medium text-gray-900">{{ report.name }}</div>
                  <div class="text-sm text-gray-500">{{ report.description }}</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <span :class="getTypeBadge(report.type)" class="px-2 py-1 text-xs font-semibold rounded-full">
                    {{ getTypeLabel(report.type) }}
                  </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                  {{ getPeriodLabel(report.period) }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                  {{ formatDate(report.created_at) }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <span :class="getStatusBadge(report.status)" class="px-2 py-1 text-xs font-semibold rounded-full">
                    {{ report.status }}
                  </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                  <button 
                    v-if="report.status === 'completed'"
                    @click="downloadReport(report)" 
                    class="text-indigo-600 hover:text-indigo-900 mr-3"
                    title="Descargar"
                  >
                    <i class="bi bi-download"></i>
                  </button>
                  <button 
                    @click="deleteReport(report)" 
                    class="text-red-600 hover:text-red-900"
                    title="Eliminar"
                  >
                    <i class="bi bi-trash"></i>
                  </button>
                </td>
              </tr>
            </tbody>
          </table>
          
          <!-- Empty State -->
          <div v-if="recentReports.length === 0" class="text-center py-12">
            <i class="bi bi-file-earmark-bar-graph text-4xl text-gray-400 mb-4"></i>
            <p class="text-gray-500">No hay reportes recientes</p>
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
  name: 'AccountantReports',
  setup() {
    const generating = ref(false)
    const clients = ref([])
    const recentReports = ref([])
    
    const customReport = ref({
      type: '',
      period: '',
      format: 'pdf',
      dateFrom: '',
      dateTo: '',
      clientId: '',
      invoiceStatus: '',
      paymentMethod: ''
    })
    
    const loadClients = async () => {
      try {
        const response = await api.get('/clients')
        clients.value = response.data.data || []
      } catch (error) {
        console.error('Error loading clients:', error)
      }
    }
    
    const loadRecentReports = async () => {
      try {
        const response = await api.get('/accountant/reports/recent')
        recentReports.value = response.data.data || []
      } catch (error) {
        console.error('Error loading recent reports:', error)
        // Mock data for demo
        recentReports.value = [
          {
            id: 1,
            name: 'Reporte Financiero Mensual',
            description: 'Resumen financiero de enero 2024',
            type: 'financial',
            period: 'this_month',
            status: 'completed',
            created_at: new Date().toISOString()
          },
          {
            id: 2,
            name: 'Análisis de Clientes',
            description: 'Top clientes por facturación',
            type: 'clients',
            period: 'this_quarter',
            status: 'processing',
            created_at: new Date(Date.now() - 86400000).toISOString()
          }
        ]
      }
    }
    
    const generateQuickReport = async (period) => {
      generating.value = true
      
      try {
        const response = await api.post('/accountant/reports/generate', {
          type: 'financial',
          period: period,
          format: 'pdf'
        })
        
        if (response.data.download_url) {
          window.open(response.data.download_url, '_blank')
        }
        
        await loadRecentReports()
      } catch (error) {
        console.error('Error generating quick report:', error)
      } finally {
        generating.value = false
      }
    }
    
    const generateCustomReport = async () => {
      generating.value = true
      
      try {
        const payload = { ...customReport.value }
        
        // Clean up empty fields
        Object.keys(payload).forEach(key => {
          if (payload[key] === '') {
            delete payload[key]
          }
        })
        
        const response = await api.post('/accountant/reports/generate', payload)
        
        if (response.data.download_url) {
          window.open(response.data.download_url, '_blank')
        }
        
        await loadRecentReports()
        
        // Reset form
        customReport.value = {
          type: '',
          period: '',
          format: 'pdf',
          dateFrom: '',
          dateTo: '',
          clientId: '',
          invoiceStatus: '',
          paymentMethod: ''
        }
      } catch (error) {
        console.error('Error generating custom report:', error)
      } finally {
        generating.value = false
      }
    }
    
    const downloadReport = (report) => {
      // Mock download
      const link = document.createElement('a')
      link.href = '#'
      link.download = `${report.name.toLowerCase().replace(/\s+/g, '-')}.${report.format || 'pdf'}`
      link.click()
    }
    
    const deleteReport = async (report) => {
      if (!confirm('¿Estás seguro de que quieres eliminar este reporte?')) return
      
      try {
        await api.delete(`/accountant/reports/${report.id}`)
        await loadRecentReports()
      } catch (error) {
        console.error('Error deleting report:', error)
      }
    }
    
    const getTypeLabel = (type) => {
      const labels = {
        financial: 'Financiero',
        clients: 'Clientes',
        invoices: 'Facturas',
        payments: 'Pagos',
        taxes: 'Impuestos'
      }
      return labels[type] || type
    }
    
    const getTypeBadge = (type) => {
      const badges = {
        financial: 'bg-green-100 text-green-800',
        clients: 'bg-blue-100 text-blue-800',
        invoices: 'bg-purple-100 text-purple-800',
        payments: 'bg-yellow-100 text-yellow-800',
        taxes: 'bg-red-100 text-red-800'
      }
      return badges[type] || 'bg-gray-100 text-gray-800'
    }
    
    const getPeriodLabel = (period) => {
      const labels = {
        this_month: 'Este Mes',
        last_month: 'Mes Anterior',
        this_quarter: 'Este Trimestre',
        last_quarter: 'Trimestre Anterior',
        this_year: 'Este Año',
        last_year: 'Año Anterior',
        custom: 'Personalizado'
      }
      return labels[period] || period
    }
    
    const getStatusBadge = (status) => {
      const badges = {
        completed: 'bg-green-100 text-green-800',
        processing: 'bg-yellow-100 text-yellow-800',
        failed: 'bg-red-100 text-red-800'
      }
      return badges[status] || 'bg-gray-100 text-gray-800'
    }
    
    const formatDate = (date) => {
      return new Date(date).toLocaleString('es-ES')
    }
    
    onMounted(() => {
      loadClients()
      loadRecentReports()
    })
    
    return {
      generating,
      clients,
      recentReports,
      customReport,
      generateQuickReport,
      generateCustomReport,
      downloadReport,
      deleteReport,
      loadRecentReports,
      getTypeLabel,
      getTypeBadge,
      getPeriodLabel,
      getStatusBadge,
      formatDate
    }
  }
}
</script>