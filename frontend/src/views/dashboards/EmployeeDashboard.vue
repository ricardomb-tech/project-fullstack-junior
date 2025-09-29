<template>
  <div>
    <!-- Header -->
    <div class="md:flex md:items-center md:justify-between mb-8">
      <div class="flex-1 min-w-0">
        <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:text-3xl sm:truncate">
          Panel de Empleado
        </h2>
        <p class="mt-1 text-sm text-gray-500">
          Bienvenido {{ user?.name }}, gestiona facturas y clientes
        </p>
      </div>
      <div class="mt-4 flex md:mt-0 md:ml-4">
        <router-link
          to="/employee/invoices/create"
          class="ml-3 inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
        >
          <i class="bi bi-plus mr-2"></i>
          Nueva Factura
        </router-link>
      </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3 mb-8">
      <div class="bg-white overflow-hidden shadow rounded-lg">
        <div class="p-5">
          <div class="flex items-center">
            <div class="flex-shrink-0">
              <i class="bi bi-receipt text-2xl text-green-600"></i>
            </div>
            <div class="ml-5 w-0 flex-1">
              <dl>
                <dt class="text-sm font-medium text-gray-500 truncate">
                  Mis Facturas
                </dt>
                <dd class="text-lg font-medium text-gray-900">
                  {{ stats.myInvoices || 0 }}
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
              <i class="bi bi-calendar-month text-2xl text-blue-600"></i>
            </div>
            <div class="ml-5 w-0 flex-1">
              <dl>
                <dt class="text-sm font-medium text-gray-500 truncate">
                  Este Mes
                </dt>
                <dd class="text-lg font-medium text-gray-900">
                  {{ stats.thisMonth || 0 }}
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
                  Pendientes
                </dt>
                <dd class="text-lg font-medium text-gray-900">
                  {{ stats.pending || 0 }}
                </dd>
              </dl>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Action Cards -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
      <!-- Crear Factura -->
      <div class="bg-white overflow-hidden shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
          <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">
            <i class="bi bi-plus-circle-fill text-green-600 mr-2"></i>
            Crear Nueva Factura
          </h3>
          <p class="text-gray-600 mb-4">Crea facturas para tus clientes de manera rápida y eficiente.</p>
          <button 
            @click="navigateTo('/employee/invoices/create')"
            class="w-full bg-green-600 text-white px-4 py-3 rounded-lg hover:bg-green-700 transition-colors flex items-center justify-center"
          >
            <i class="bi bi-plus-lg mr-2"></i>
            Crear Factura
          </button>
        </div>
      </div>

      <!-- Gestionar Clientes -->
      <div class="bg-white overflow-hidden shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
          <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">
            <i class="bi bi-people-fill text-blue-600 mr-2"></i>
            Gestionar Clientes
          </h3>
          <p class="text-gray-600 mb-4">Administra la información de tus clientes.</p>
          <button 
            @click="navigateTo('/employee/clients')"
            class="w-full bg-blue-600 text-white px-4 py-3 rounded-lg hover:bg-blue-700 transition-colors flex items-center justify-center"
          >
            <i class="bi bi-people mr-2"></i>
            Ver Clientes
          </button>
        </div>
      </div>
    </div>

    <!-- Recent Invoices -->
    <div class="bg-white overflow-hidden shadow rounded-lg">
      <div class="px-4 py-5 sm:p-6">
        <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">
          <i class="bi bi-clock-history text-gray-600 mr-2"></i>
          Facturas Recientes
        </h3>
        <div class="overflow-x-auto">
          <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
              <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Cliente
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Total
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
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="text-sm font-medium text-gray-900">
                    {{ invoice.client?.name || 'Cliente no disponible' }}
                  </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="text-sm text-gray-900">
                    ${{ invoice.total?.toLocaleString() }}
                  </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <span 
                    class="inline-flex px-2 py-1 text-xs font-semibold rounded-full"
                    :class="{
                      'bg-yellow-100 text-yellow-800': invoice.status === 'pending',
                      'bg-green-100 text-green-800': invoice.status === 'paid',
                      'bg-red-100 text-red-800': invoice.status === 'overdue',
                      'bg-gray-100 text-gray-800': invoice.status === 'draft'
                    }"
                  >
                    {{ invoice.status }}
                  </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                  {{ new Date(invoice.created_at).toLocaleDateString() }}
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
import { ref, onMounted, computed } from 'vue'
import { useAuthStore } from '@/stores/auth'
import { useRouter } from 'vue-router'
import api from '@/services/api'

export default {
  name: 'EmployeeDashboard',
  setup() {
    const authStore = useAuthStore()
    const router = useRouter()
    
    const stats = ref({
      myInvoices: 0,
      thisMonth: 0,
      pending: 0
    })
    
    const recentInvoices = ref([])
    
    const user = computed(() => authStore.user)
    
    const loadData = async () => {
      try {
        const response = await api.get('/employee/dashboard')
        stats.value = response.data.stats
        recentInvoices.value = response.data.recent_invoices
      } catch (error) {
        console.error('Error loading employee dashboard:', error)
      }
    }
    
    const navigateTo = (path) => {
      router.push(path)
    }
    
    onMounted(() => {
      loadData()
    })
    
    return {
      stats,
      recentInvoices,
      user,
      loadData,
      navigateTo
    }
  }
}
</script>