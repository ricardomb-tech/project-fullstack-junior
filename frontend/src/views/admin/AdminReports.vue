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
            <i class="bi bi-bar-chart text-2xl text-blue-600 mr-3"></i>
            <h1 class="text-xl font-semibold text-gray-900">Reportes Administrativos</h1>
          </div>
        </div>
      </div>
    </div>

    <!-- Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <!-- Report Categories -->
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
        <!-- System Reports -->
        <div class="bg-white rounded-lg shadow">
          <div class="p-6 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-900 flex items-center">
              <i class="bi bi-gear text-blue-600 mr-2"></i>
              Reportes del Sistema
            </h2>
          </div>
          <div class="p-6 space-y-3">
            <button 
              @click="generateReport('users')" 
              class="w-full text-left p-3 rounded-lg border hover:bg-gray-50 transition-colors"
            >
              <div class="flex items-center justify-between">
                <div>
                  <h3 class="font-medium text-gray-900">Usuarios del Sistema</h3>
                  <p class="text-sm text-gray-600">Listado completo de usuarios</p>
                </div>
                <i class="bi bi-download text-gray-400"></i>
              </div>
            </button>
            
            <button 
              @click="generateReport('roles')" 
              class="w-full text-left p-3 rounded-lg border hover:bg-gray-50 transition-colors"
            >
              <div class="flex items-center justify-between">
                <div>
                  <h3 class="font-medium text-gray-900">Distribución de Roles</h3>
                  <p class="text-sm text-gray-600">Estadísticas por rol de usuario</p>
                </div>
                <i class="bi bi-download text-gray-400"></i>
              </div>
            </button>
            
            <button 
              @click="generateReport('activity')" 
              class="w-full text-left p-3 rounded-lg border hover:bg-gray-50 transition-colors"
            >
              <div class="flex items-center justify-between">
                <div>
                  <h3 class="font-medium text-gray-900">Actividad del Sistema</h3>
                  <p class="text-sm text-gray-600">Logs de actividad reciente</p>
                </div>
                <i class="bi bi-download text-gray-400"></i>
              </div>
            </button>
          </div>
        </div>

        <!-- Financial Reports -->
        <div class="bg-white rounded-lg shadow">
          <div class="p-6 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-900 flex items-center">
              <i class="bi bi-currency-dollar text-green-600 mr-2"></i>
              Reportes Financieros
            </h2>
          </div>
          <div class="p-6 space-y-3">
            <button 
              @click="generateReport('revenue')" 
              class="w-full text-left p-3 rounded-lg border hover:bg-gray-50 transition-colors"
            >
              <div class="flex items-center justify-between">
                <div>
                  <h3 class="font-medium text-gray-900">Ingresos Generales</h3>
                  <p class="text-sm text-gray-600">Resumen de ingresos totales</p>
                </div>
                <i class="bi bi-download text-gray-400"></i>
              </div>
            </button>
            
            <button 
              @click="generateReport('invoices-summary')" 
              class="w-full text-left p-3 rounded-lg border hover:bg-gray-50 transition-colors"
            >
              <div class="flex items-center justify-between">
                <div>
                  <h3 class="font-medium text-gray-900">Resumen de Facturas</h3>
                  <p class="text-sm text-gray-600">Estado general de facturación</p>
                </div>
                <i class="bi bi-download text-gray-400"></i>
              </div>
            </button>
            
            <button 
              @click="generateReport('pending-payments')" 
              class="w-full text-left p-3 rounded-lg border hover:bg-gray-50 transition-colors"
            >
              <div class="flex items-center justify-between">
                <div>
                  <h3 class="font-medium text-gray-900">Pagos Pendientes</h3>
                  <p class="text-sm text-gray-600">Facturas por cobrar</p>
                </div>
                <i class="bi bi-download text-gray-400"></i>
              </div>
            </button>
          </div>
        </div>

        <!-- Performance Reports -->
        <div class="bg-white rounded-lg shadow">
          <div class="p-6 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-900 flex items-center">
              <i class="bi bi-graph-up text-purple-600 mr-2"></i>
              Reportes de Rendimiento
            </h2>
          </div>
          <div class="p-6 space-y-3">
            <button 
              @click="generateReport('employee-performance')" 
              class="w-full text-left p-3 rounded-lg border hover:bg-gray-50 transition-colors"
            >
              <div class="flex items-center justify-between">
                <div>
                  <h3 class="font-medium text-gray-900">Rendimiento Empleados</h3>
                  <p class="text-sm text-gray-600">Productividad por empleado</p>
                </div>
                <i class="bi bi-download text-gray-400"></i>
              </div>
            </button>
            
            <button 
              @click="generateReport('client-analysis')" 
              class="w-full text-left p-3 rounded-lg border hover:bg-gray-50 transition-colors"
            >
              <div class="flex items-center justify-between">
                <div>
                  <h3 class="font-medium text-gray-900">Análisis de Clientes</h3>
                  <p class="text-sm text-gray-600">Comportamiento de clientes</p>
                </div>
                <i class="bi bi-download text-gray-400"></i>
              </div>
            </button>
            
            <button 
              @click="generateReport('system-metrics')" 
              class="w-full text-left p-3 rounded-lg border hover:bg-gray-50 transition-colors"
            >
              <div class="flex items-center justify-between">
                <div>
                  <h3 class="font-medium text-gray-900">Métricas del Sistema</h3>
                  <p class="text-sm text-gray-600">KPIs y métricas clave</p>
                </div>
                <i class="bi bi-download text-gray-400"></i>
              </div>
            </button>
          </div>
        </div>
      </div>

      <!-- Recent Reports -->
      <div class="bg-white rounded-lg shadow">
        <div class="p-6 border-b border-gray-200">
          <div class="flex justify-between items-center">
            <h2 class="text-lg font-semibold text-gray-900">Reportes Recientes</h2>
            <button 
              @click="loadRecentReports" 
              class="text-blue-600 hover:text-blue-800"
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
                  <span :class="getReportTypeBadge(report.type)" class="px-2 py-1 text-xs font-semibold rounded-full">
                    {{ getReportTypeLabel(report.type) }}
                  </span>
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
                    class="text-blue-600 hover:text-blue-900 mr-3"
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
            <i class="bi bi-file-text text-4xl text-gray-400 mb-4"></i>
            <p class="text-gray-500">No hay reportes recientes</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Loading Modal -->
    <div v-if="generatingReport" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
      <div class="bg-white rounded-lg p-6 text-center">
        <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600 mx-auto mb-4"></div>
        <p class="text-gray-700">Generando reporte...</p>
      </div>
    </div>
  </div>
</template>

<script>
import { ref, onMounted } from 'vue'
import api from '@/services/api'

export default {
  name: 'AdminReports',
  setup() {
    const recentReports = ref([])
    const generatingReport = ref(false)
    
    const loadRecentReports = async () => {
      try {
        const response = await api.get('/admin/reports/recent')
        recentReports.value = response.data.data || []
      } catch (error) {
        console.error('Error loading recent reports:', error)
        // Mock data for demo
        recentReports.value = [
          {
            id: 1,
            name: 'Reporte de Usuarios',
            description: 'Lista completa de usuarios del sistema',
            type: 'users',
            status: 'completed',
            created_at: new Date().toISOString()
          },
          {
            id: 2,
            name: 'Resumen Financiero',
            description: 'Ingresos del mes actual',
            type: 'financial',
            status: 'processing',
            created_at: new Date(Date.now() - 86400000).toISOString()
          }
        ]
      }
    }
    
    const generateReport = async (type) => {
      generatingReport.value = true
      
      try {
        const response = await api.post('/admin/reports/generate', {
          type: type,
          format: 'pdf'
        })
        
        if (response.data.download_url) {
          // Direct download
          window.open(response.data.download_url, '_blank')
        } else {
          // Will be processed asynchronously
          await loadRecentReports()
        }
      } catch (error) {
        console.error('Error generating report:', error)
        // Mock download for demo
        setTimeout(() => {
          const link = document.createElement('a')
          link.href = '#'
          link.download = `reporte-${type}-${new Date().toISOString().split('T')[0]}.pdf`
          link.click()
        }, 2000)
      } finally {
        generatingReport.value = false
      }
    }
    
    const downloadReport = (report) => {
      // Mock download
      const link = document.createElement('a')
      link.href = '#'
      link.download = `${report.name.toLowerCase().replace(/\s+/g, '-')}.pdf`
      link.click()
    }
    
    const deleteReport = async (report) => {
      if (!confirm('¿Estás seguro de que quieres eliminar este reporte?')) return
      
      try {
        await api.delete(`/admin/reports/${report.id}`)
        await loadRecentReports()
      } catch (error) {
        console.error('Error deleting report:', error)
      }
    }
    
    const getReportTypeLabel = (type) => {
      const labels = {
        users: 'Sistema',
        financial: 'Financiero',
        performance: 'Rendimiento'
      }
      return labels[type] || type
    }
    
    const getReportTypeBadge = (type) => {
      const badges = {
        users: 'bg-blue-100 text-blue-800',
        financial: 'bg-green-100 text-green-800',
        performance: 'bg-purple-100 text-purple-800'
      }
      return badges[type] || 'bg-gray-100 text-gray-800'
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
      loadRecentReports()
    })
    
    return {
      recentReports,
      generatingReport,
      loadRecentReports,
      generateReport,
      downloadReport,
      deleteReport,
      getReportTypeLabel,
      getReportTypeBadge,
      getStatusBadge,
      formatDate
    }
  }
}
</script>