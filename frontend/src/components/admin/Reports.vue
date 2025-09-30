<template>
  <div class="p-6">
    <div class="flex items-center justify-between mb-6">
      <h3 class="text-lg font-medium text-gray-900">Reportes del Sistema</h3>
      <button
        @click="refreshReports"
        :disabled="loading"
        class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 disabled:opacity-50"
      >
        <i class="bi bi-arrow-clockwise mr-2" :class="{ 'animate-spin': loading }"></i>
        Actualizar
      </button>
    </div>

    <!-- Report Categories -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
      <!-- Users Reports -->
      <div class="bg-white shadow rounded-lg overflow-hidden">
        <div class="bg-blue-50 px-6 py-4 border-b border-blue-200">
          <div class="flex items-center">
            <i class="bi bi-people text-2xl text-blue-600 mr-3"></i>
            <div>
              <h4 class="text-lg font-medium text-blue-900">Reportes de Usuarios</h4>
              <p class="text-sm text-blue-700">Información sobre usuarios registrados</p>
            </div>
          </div>
        </div>
        <div class="p-6">
          <div class="space-y-4">
            <div class="flex items-center justify-between">
              <div>
                <h5 class="font-medium text-gray-900">Usuarios Completo</h5>
                <p class="text-sm text-gray-500">Lista completa con roles y estados</p>
              </div>
              <div class="flex gap-2">
                <button
                  @click="downloadReport('users', 'pdf')"
                  :disabled="downloading.users"
                  class="p-2 text-red-600 hover:bg-red-50 rounded-full transition-colors"
                  title="Descargar PDF"
                >
                  <i class="bi bi-file-pdf" :class="{ 'animate-spin': downloading.users === 'pdf' }"></i>
                </button>
              </div>
            </div>
            
          </div>
          
          <div class="mt-6 pt-4 border-t border-gray-200">
            <div class="text-sm text-gray-600">
              <div class="flex justify-between mb-1">
                <span>Total Usuarios:</span>
                <span class="font-medium">{{ reportStats.total_users || 0 }}</span>
              </div>
              <div class="flex justify-between">
                <span>Usuarios Activos:</span>
                <span class="font-medium text-green-600">{{ reportStats.active_users || 0 }}</span>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Invoice Reports -->
      <div class="bg-white shadow rounded-lg overflow-hidden">
        <div class="bg-green-50 px-6 py-4 border-b border-green-200">
          <div class="flex items-center">
            <i class="bi bi-file-earmark-text text-2xl text-green-600 mr-3"></i>
            <div>
              <h4 class="text-lg font-medium text-green-900">Reportes de Facturas</h4>
              <p class="text-sm text-green-700">Información sobre facturación</p>
            </div>
          </div>
        </div>
        <div class="p-6">
          <div class="space-y-4">
            <div class="flex items-center justify-between">
              <div>
                <h5 class="font-medium text-gray-900">Facturas del Mes</h5>
                <p class="text-sm text-gray-500">Facturas del mes actual</p>
              </div>
              <div class="flex gap-2">
                <button
                  @click="downloadReport('monthly-invoices', 'pdf')"
                  :disabled="downloading.monthlyInvoices"
                  class="p-2 text-red-600 hover:bg-red-50 rounded-full transition-colors"
                >
                  <i class="bi bi-file-pdf" :class="{ 'animate-spin': downloading.monthlyInvoices === 'pdf' }"></i>
                </button>
                
              </div>
            </div>
            
            <div class="flex items-center justify-between">
              <div>
                <h5 class="font-medium text-gray-900">Todas las Facturas</h5>
                <p class="text-sm text-gray-500">Reporte completo de facturas</p>
              </div>
              <div class="flex gap-2">
                <button
                  @click="downloadReport('all-invoices', 'pdf')"
                  :disabled="downloading.allInvoices"
                  class="p-2 text-red-600 hover:bg-red-50 rounded-full transition-colors"
                >
                  <i class="bi bi-file-pdf" :class="{ 'animate-spin': downloading.allInvoices === 'pdf' }"></i>
                </button>
            
              </div>
            </div>
          </div>
          
          <div class="mt-6 pt-4 border-t border-gray-200">
            <div class="text-sm text-gray-600">
              <div class="flex justify-between mb-1">
                <span>Facturas del Mes:</span>
                <span class="font-medium">{{ reportStats.monthly_invoices || 0 }}</span>
              </div>
              <div class="flex justify-between">
                <span>Total Facturas:</span>
                <span class="font-medium text-green-600">{{ reportStats.total_invoices || 0 }}</span>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Financial Reports -->
      <div class="bg-white shadow rounded-lg overflow-hidden">
        <div class="bg-purple-50 px-6 py-4 border-b border-purple-200">
          <div class="flex items-center">
            <i class="bi bi-currency-dollar text-2xl text-purple-600 mr-3"></i>
            <div>
              <h4 class="text-lg font-medium text-purple-900">Reportes Financieros</h4>
              <p class="text-sm text-purple-700">Análisis de ingresos y finanzas</p>
            </div>
          </div>
        </div>
        <div class="p-6">
          <div class="space-y-4">
            <div class="flex items-center justify-between">
              <div>
                <h5 class="font-medium text-gray-900">Ingresos Mensuales</h5>
                <p class="text-sm text-gray-500">Análisis de ingresos por mes</p>
              </div>
              <div class="flex gap-2">
                <button
                  @click="downloadReport('monthly-revenue', 'pdf')"
                  :disabled="downloading.monthlyRevenue"
                  class="p-2 text-red-600 hover:bg-red-50 rounded-full transition-colors"
                >
                  <i class="bi bi-file-pdf" :class="{ 'animate-spin': downloading.monthlyRevenue === 'pdf' }"></i>
                </button>
                
              </div>
            </div>
            
            <div class="flex items-center justify-between">
              <div>
                <h5 class="font-medium text-gray-900">Reporte Anual</h5>
                <p class="text-sm text-gray-500">Resumen financiero del año</p>
              </div>
              <div class="flex gap-2">
                <button
                  @click="downloadReport('annual-report', 'pdf')"
                  :disabled="downloading.annualReport"
                  class="p-2 text-red-600 hover:bg-red-50 rounded-full transition-colors"
                >
                  <i class="bi bi-file-pdf" :class="{ 'animate-spin': downloading.annualReport === 'pdf' }"></i>
                </button>
                
              </div>
            </div>
          </div>
          
          <div class="mt-6 pt-4 border-t border-gray-200">
            <div class="text-sm text-gray-600">
              <div class="flex justify-between mb-1">
                <span>Ingresos del Mes:</span>
                <span class="font-medium">${{ formatCurrency(reportStats.monthly_revenue) }}</span>
              </div>
              <div class="flex justify-between">
                <span>Ingresos Totales:</span>
                <span class="font-medium text-purple-600">${{ formatCurrency(reportStats.total_revenue) }}</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Custom Report Generator -->
    <div class="bg-white shadow rounded-lg">
      <div class="px-6 py-4 border-b border-gray-200">
        <h4 class="text-lg font-medium text-gray-900">Generador de Reportes Personalizados</h4>
        <p class="text-sm text-gray-600">Crea reportes específicos con filtros personalizados</p>
      </div>
      <div class="p-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Tipo de Reporte</label>
            <select
              v-model="customReport.type"
              class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
            >
              <option value="">Seleccionar tipo</option>
              <option value="users">Usuarios</option>
              <option value="invoices">Facturas</option>
              <option value="revenue">Ingresos</option>
              <option value="clients">Clientes</option>
            </select>
          </div>
          
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Fecha Desde</label>
            <input
              v-model="customReport.date_from"
              type="date"
              class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
            />
          </div>
          
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Fecha Hasta</label>
            <input
              v-model="customReport.date_to"
              type="date"
              class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
            />
          </div>
        </div>
        
        <div class="flex justify-end space-x-3">
          <button
            @click="generateCustomReport('pdf')"
            :disabled="!customReport.type || generatingCustom"
            class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-red-600 hover:bg-red-700 disabled:opacity-50 disabled:cursor-not-allowed"
          >
            <i class="bi bi-file-pdf mr-2" :class="{ 'animate-spin': generatingCustom === 'pdf' }"></i>
            Generar PDF
          </button>
          
        </div>
      </div>
    </div>

    <!-- Report History -->
    <div class="bg-white shadow rounded-lg mt-8">
      <div class="px-6 py-4 border-b border-gray-200">
        <h4 class="text-lg font-medium text-gray-900">Historial de Reportes</h4>
        <p class="text-sm text-gray-600">Reportes generados recientemente</p>
      </div>
      <div class="p-6">
        <div v-if="reportHistory.length > 0" class="space-y-3">
          <div
            v-for="report in reportHistory"
            :key="report.id"
            class="flex items-center justify-between p-4 bg-gray-50 rounded-lg"
          >
            <div class="flex items-center">
              <i :class="getReportIcon(report.type)" class="text-xl mr-3"></i>
              <div>
                <h5 class="font-medium text-gray-900">{{ report.name }}</h5>
                <p class="text-sm text-gray-500">
                  Generado {{ formatDate(report.created_at) }} • {{ report.format.toUpperCase() }}
                </p>
              </div>
            </div>
            <button
              @click="downloadGeneratedReport(report)"
              class="inline-flex items-center px-3 py-1 border border-gray-300 rounded-md text-sm font-medium text-gray-700 bg-white hover:bg-gray-50"
            >
              <i class="bi bi-download mr-1"></i>
              Descargar
            </button>
          </div>
        </div>
        <div v-else class="text-center py-8">
          <i class="bi bi-file-earmark text-4xl text-gray-400 mb-2"></i>
          <p class="text-gray-500">No hay reportes generados recientemente</p>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import { ref, onMounted } from 'vue'
import api from '@/services/api'

export default {
  name: 'Reports',
  setup() {
    const loading = ref(false)
    const downloading = ref({})
    const generatingCustom = ref(null)
    
    const reportStats = ref({
      total_users: 0,
      active_users: 0,
      monthly_invoices: 0,
      total_invoices: 0,
      monthly_revenue: 0,
      total_revenue: 0
    })
    
    const customReport = ref({
      type: '',
      date_from: '',
      date_to: ''
    })
    
    const reportHistory = ref([
      {
        id: 1,
        name: 'Reporte de Usuarios - Octubre 2024',
        type: 'users',
        format: 'pdf',
        created_at: '2024-10-15T10:30:00Z'
      },
      {
        id: 2,
        name: 'Facturas Mensuales - Septiembre 2024',
        type: 'invoices',
        format: 'excel',
        created_at: '2024-10-01T14:15:00Z'
      }
    ])
    
    const formatCurrency = (amount) => {
      if (!amount) return '0.00'
      return new Intl.NumberFormat('es-CO', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
      }).format(amount)
    }
    
    const formatDate = (dateString) => {
      return new Date(dateString).toLocaleDateString('es-ES', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
      })
    }
    
    const getReportIcon = (type) => {
      const icons = {
        users: 'bi bi-people text-blue-600',
        invoices: 'bi bi-file-earmark-text text-green-600',
        revenue: 'bi bi-currency-dollar text-purple-600',
        clients: 'bi bi-building text-orange-600'
      }
      return icons[type] || 'bi bi-file-earmark text-gray-600'
    }
    
    const loadReportStats = async () => {
      try {
        const response = await api.get('/admin/dashboard/stats')
        if (response.data.success) {
          Object.assign(reportStats.value, response.data.data)
        }
      } catch (error) {
        console.error('Error loading report stats:', error)
      }
    }
    
    const downloadReport = async (reportType, format) => {
      const downloadKey = reportType.replace('-', '')
      downloading.value[downloadKey] = format

      // Solo permitir PDF
      if (format !== 'pdf') {
        showNotification('Solo disponible en PDF', 'error')
        downloading.value[downloadKey] = null
        return
      }

      // Mapear el tipo de reporte al endpoint
      const endpoints = {
        users: '/admin/reportes/usuarios-completos/pdf',
        'active-users': '/admin/reportes/usuarios-activos/pdf',
        'monthly-invoices': '/admin/reportes/facturas-mes/pdf',
        'all-invoices': '/admin/reportes/todas-facturas/pdf',
        'monthly-revenue': '/admin/reportes/ingresos-mensuales/pdf',
        'annual-report': '/admin/reportes/reporte-anual/pdf'
      }
      const url = endpoints[reportType]
      if (!url) {
        showNotification('Reporte no disponible', 'error')
        downloading.value[downloadKey] = null
        return
      }
      try {
        const response = await api.get(url, { responseType: 'blob' })
        const blob = new Blob([response.data], { type: 'application/pdf' })
        const link = document.createElement('a')
        link.href = window.URL.createObjectURL(blob)
        link.download = `${reportType}-${new Date().toISOString().split('T')[0]}.pdf`
        document.body.appendChild(link)
        link.click()
        document.body.removeChild(link)
        showNotification('Descarga iniciada', 'success')
      } catch (error) {
        console.error('Error downloading report:', error)
        showNotification('Error al descargar el reporte', 'error')
      } finally {
        downloading.value[downloadKey] = null
      }
    }
    
    const generateCustomReport = async (format) => {
      generatingCustom.value = format;
      try {
        let endpoint = '';
        switch (customReport.value.type) {
          case 'users':
            endpoint = '/admin/reportes/usuarios-completos/pdf';
            break;
          case 'invoices':
            endpoint = '/admin/reportes/todas-facturas/pdf';
            break;
          case 'revenue':
            endpoint = '/admin/reportes/ingresos-mensuales/pdf';
            break;
          case 'clients':
            endpoint = '/admin/reportes/clientes/pdf';
            break;
          default:
            showNotification('Tipo de reporte no soportado', 'error');
            generatingCustom.value = null;
            return;
        }
        const params = {
          date_from: customReport.value.date_from,
          date_to: customReport.value.date_to
        };
        const response = await api.get(endpoint, {
          params,
          responseType: 'blob'
        });
        const blob = new Blob([response.data], { type: 'application/pdf' });
        const link = document.createElement('a');
        link.href = window.URL.createObjectURL(blob);
        link.download = `${customReport.value.type}-custom-report.pdf`;
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        // Agregar al historial
        const newReport = {
          id: Date.now(),
          name: `Reporte ${customReport.value.type} - ${new Date().toLocaleDateString()}`,
          type: customReport.value.type,
          format,
          created_at: new Date().toISOString()
        };
        reportHistory.value.unshift(newReport);
        showNotification('Reporte generado y descargado', 'success');
      } catch (error) {
        console.error('Error generando reporte personalizado:', error);
        showNotification('Error al generar el reporte', 'error');
      } finally {
        generatingCustom.value = null;
      }
    }
    
    const downloadGeneratedReport = (report) => {
      console.log('Downloading generated report:', report)
      showNotification(`Descargando ${report.name}`, 'success')
      // TODO: Implement actual download logic
    }
    
    const refreshReports = () => {
      loading.value = true
      setTimeout(() => {
        loadReportStats()
        loading.value = false
      }, 1000)
    }
    
    const showNotification = (message, type) => {
      // TODO: Implement notification system
      console.log(`${type}: ${message}`)
    }
    
    onMounted(() => {
      loadReportStats()
    })
    
    return {
      loading,
      downloading,
      generatingCustom,
      reportStats,
      customReport,
      reportHistory,
      formatCurrency,
      formatDate,
      getReportIcon,
      downloadReport,
      generateCustomReport,
      downloadGeneratedReport,
      refreshReports
    }
  }
}
</script>

<style scoped>
/* Estilos adicionales si son necesarios */
</style>