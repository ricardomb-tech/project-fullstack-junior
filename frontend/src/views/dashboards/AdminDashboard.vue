<template>
  <div>
    <!-- Header -->
    <div class="md:flex md:items-center md:justify-between mb-8">
      <div class="flex-1 min-w-0">
        <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:text-3xl sm:truncate">
          Panel de Administración
        </h2>
        <p class="mt-1 text-sm text-gray-500">
          Bienvenido {{ user?.name }}, gestiona usuarios y el sistema completo
        </p>
      </div>
      <div class="mt-4 flex flex-wrap gap-2 md:mt-0 md:ml-4">
        <button
          @click="refreshStats"
          :disabled="loading"
          class="inline-flex items-center px-3 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 disabled:opacity-50"
        >
          <i class="bi bi-arrow-clockwise mr-2" :class="{ 'animate-spin': loading }"></i>
          Actualizar
        </button>
        <router-link
          to="/admin/users"
          class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
        >
          <i class="bi bi-people mr-2"></i>
          Gestionar Usuarios
        </router-link>
      </div>
    </div>

    <!-- Loading Spinner -->
    <div v-if="loading && !dashboardStats.total_users" class="flex justify-center items-center py-12">
      <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-500"></div>
    </div>

    <!-- Main Content -->
    <div v-else>
      <!-- Stats Cards -->
      <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4 mb-8">
        <div class="bg-white overflow-hidden shadow rounded-lg hover:shadow-lg transition-shadow">
          <div class="p-5">
            <div class="flex items-center">
              <div class="flex-shrink-0">
                <i class="bi bi-people text-2xl text-blue-600"></i>
              </div>
              <div class="ml-5 w-0 flex-1">
                <dl>
                  <dt class="text-sm font-medium text-gray-500 truncate">
                    Total Usuarios
                  </dt>
                  <dd class="text-2xl font-bold text-gray-900">
                    {{ dashboardStats.total_users || 0 }}
                  </dd>
                  <dd class="text-xs text-green-600">
                    {{ dashboardStats.active_users || 0 }} activos
                  </dd>
                </dl>
              </div>
            </div>
          </div>
        </div>

        <div class="bg-white overflow-hidden shadow rounded-lg hover:shadow-lg transition-shadow">
          <div class="p-5">
            <div class="flex items-center">
              <div class="flex-shrink-0">
                <i class="bi bi-file-earmark-text text-2xl text-green-600"></i>
              </div>
              <div class="ml-5 w-0 flex-1">
                <dl>
                  <dt class="text-sm font-medium text-gray-500 truncate">
                    Facturas del Mes
                  </dt>
                  <dd class="text-2xl font-bold text-gray-900">
                    {{ dashboardStats.monthly_invoices || 0 }}
                  </dd>
                  <dd class="text-xs text-blue-600">
                    {{ dashboardStats.yearly_invoices || 0 }} este año
                  </dd>
                </dl>
              </div>
            </div>
          </div>
        </div>

        <div class="bg-white overflow-hidden shadow rounded-lg hover:shadow-lg transition-shadow">
          <div class="p-5">
            <div class="flex items-center">
              <div class="flex-shrink-0">
                <i class="bi bi-clock-history text-2xl text-yellow-600"></i>
              </div>
              <div class="ml-5 w-0 flex-1">
                <dl>
                  <dt class="text-sm font-medium text-gray-500 truncate">
                    Solicitudes Pendientes
                  </dt>
                  <dd class="text-2xl font-bold text-gray-900">
                    {{ dashboardStats.pending_role_requests || 0 }}
                  </dd>
                  <dd class="text-xs text-yellow-600">
                    Roles pendientes
                  </dd>
                </dl>
              </div>
            </div>
          </div>
        </div>

        <div class="bg-white overflow-hidden shadow rounded-lg hover:shadow-lg transition-shadow">
          <div class="p-5">
            <div class="flex items-center">
              <div class="flex-shrink-0">
                <i class="bi bi-currency-dollar text-2xl text-purple-600"></i>
              </div>
              <div class="ml-5 w-0 flex-1">
                <dl>
                  <dt class="text-sm font-medium text-gray-500 truncate">
                    Ingresos Totales
                  </dt>
                  <dd class="text-2xl font-bold text-gray-900">
                    ${{ formatCurrency(dashboardStats.total_revenue) }}
                  </dd>
                  <dd class="text-xs text-purple-600">
                    ${{ formatCurrency(dashboardStats.monthly_revenue) }} este mes
                  </dd>
                </dl>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Dashboard Content -->
      <div class="bg-white shadow rounded-lg">
        <div class="p-6">
          <h3 class="text-lg font-medium text-gray-900 mb-6">Resumen del Sistema</h3>
          
          <!-- Quick Stats Grid -->
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
            <div class="bg-gray-50 p-6 rounded-lg">
              <h4 class="text-sm font-medium text-gray-900 mb-4">Estado de Facturas</h4>
              <div class="space-y-2">
                <div class="flex justify-between text-sm">
                  <span class="text-gray-600">Pendientes:</span>
                  <span class="font-medium text-yellow-600">{{ dashboardStats.pending_invoices || 0 }}</span>
                </div>
                <div class="flex justify-between text-sm">
                  <span class="text-gray-600">Vencidas:</span>
                  <span class="font-medium text-red-600">{{ dashboardStats.overdue_invoices || 0 }}</span>
                </div>
              </div>
            </div>
            
            <div class="bg-gray-50 p-6 rounded-lg">
              <h4 class="text-sm font-medium text-gray-900 mb-4">Sistema</h4>
              <div class="space-y-2">
                <div class="flex justify-between text-sm">
                  <span class="text-gray-600">Estado:</span>
                  <span class="font-medium text-green-600">Operativo</span>
                </div>
                <div class="flex justify-between text-sm">
                  <span class="text-gray-600">Versión:</span>
                  <span class="font-medium">1.0.0</span>
                </div>
              </div>
            </div>
          </div>
          
          <!-- Recent Activity -->
          <div>
            <h4 class="text-sm font-medium text-gray-900 mb-4">Accesos Rápidos</h4>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
              <router-link
                to="/admin/users"
                class="bg-blue-50 hover:bg-blue-100 p-4 rounded-lg text-left transition-colors block"
              >
                <div class="flex items-center justify-between">
                  <div>
                    <h5 class="font-medium text-blue-900">Gestionar Usuarios</h5>
                    <p class="text-sm text-blue-700">{{ dashboardStats.total_users || 0 }} usuarios</p>
                  </div>
                  <i class="bi bi-people text-blue-600 text-xl"></i>
                </div>
              </router-link>
              
              <router-link
                to="/admin/role-requests"
                class="bg-yellow-50 hover:bg-yellow-100 p-4 rounded-lg text-left transition-colors block"
              >
                <div class="flex items-center justify-between">
                  <div>
                    <h5 class="font-medium text-yellow-900">Solicitudes de Roles</h5>
                    <p class="text-sm text-yellow-700">{{ dashboardStats.pending_role_requests || 0 }} pendientes</p>
                  </div>
                  <i class="bi bi-clock-history text-yellow-600 text-xl"></i>
                </div>
              </router-link>
              
              <router-link
                to="/admin/invoices"
                class="bg-green-50 hover:bg-green-100 p-4 rounded-lg text-left transition-colors block"
              >
                <div class="flex items-center justify-between">
                  <div>
                    <h5 class="font-medium text-green-900">Facturas</h5>
                    <p class="text-sm text-green-700">{{ dashboardStats.monthly_invoices || 0 }} este mes</p>
                  </div>
                  <i class="bi bi-receipt text-green-600 text-xl"></i>
                </div>
              </router-link>
              
              <router-link
                to="/admin/reports"
                class="bg-purple-50 hover:bg-purple-100 p-4 rounded-lg text-left transition-colors block"
              >
                <div class="flex items-center justify-between">
                  <div>
                    <h5 class="font-medium text-purple-900">Reportes</h5>
                    <p class="text-sm text-purple-700">Descargar informes</p>
                  </div>
                  <i class="bi bi-file-earmark-bar-graph text-purple-600 text-xl"></i>
                </div>
              </router-link>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import { ref, onMounted, computed } from 'vue'
import { useAuthStore } from '@/stores/auth'
import api from '@/services/api'

export default {
  name: 'AdminDashboard',
  setup() {
    const authStore = useAuthStore()
    
    const loading = ref(false)
    const dashboardStats = ref({})
    
    const user = computed(() => authStore.user)
    
    const formatCurrency = (amount) => {
      if (!amount) return '0.00'
      return new Intl.NumberFormat('es-CO', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
      }).format(amount)
    }
    
    const loadDashboardStats = async () => {
      loading.value = true
      try {
        const response = await api.get('/admin/dashboard/stats')
        if (response.data.success) {
          dashboardStats.value = response.data.data
        }
      } catch (error) {
        console.error('Error loading dashboard stats:', error)
        // Set default values on error
        dashboardStats.value = {
          total_users: 0,
          active_users: 0,
          pending_role_requests: 0,
          monthly_invoices: 0,
          yearly_invoices: 0,
          total_revenue: 0,
          monthly_revenue: 0,
          pending_invoices: 0,
          overdue_invoices: 0
        }
      } finally {
        loading.value = false
      }
    }
    
    const refreshStats = async () => {
      await loadDashboardStats()
    }
    

    
    onMounted(() => {
      loadDashboardStats()
    })
    
    return {
      user,
      loading,
      dashboardStats,
      formatCurrency,
      refreshStats
    }
  }
}
</script>

<style scoped>
/* Estilos adicionales si son necesarios */
</style>