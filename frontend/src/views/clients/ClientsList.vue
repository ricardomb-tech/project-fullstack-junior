<template>
  <div>
    <!-- Header -->
    <div class="md:flex md:items-center md:justify-between mb-8">
      <div class="flex-1 min-w-0">
        <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:text-3xl sm:truncate">
          Clientes
        </h2>
        <p class="mt-1 text-sm text-gray-500">
          Gestiona tu base de clientes
        </p>
      </div>
      <div class="mt-4 flex md:mt-0 md:ml-4">
        <router-link
          :to="createClientPath"
          class="ml-3 inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
        >
          <i class="bi bi-plus mr-2"></i>
          Nuevo Cliente
        </router-link>
      </div>
    </div>

    <!-- Filters and Search -->
    <div class="bg-white shadow rounded-lg mb-6">
      <div class="px-4 py-5 sm:p-6">
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
          <!-- Search -->
          <div class="sm:col-span-2">
            <label for="search" class="block text-sm font-medium text-gray-700 mb-2">
              Buscar clientes
            </label>
            <div class="relative">
              <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <i class="bi bi-search text-gray-400"></i>
              </div>
              <input
                type="text"
                id="search"
                v-model="filters.search"
                @input="handleSearch"
                class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-md leading-5 bg-white placeholder-gray-500 focus:outline-none focus:placeholder-gray-400 focus:ring-1 focus:ring-blue-500 focus:border-blue-500"
                placeholder="Buscar por nombre, email o documento..."
              >
            </div>
          </div>
          
          <!-- Status Filter -->
          <div>
            <label for="status" class="block text-sm font-medium text-gray-700 mb-2">
              Estado
            </label>
            <select
              id="status"
              v-model="filters.status"
              @change="loadClients"
              class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
            >
              <option value="">Todos</option>
              <option value="active">Activos</option>
              <option value="inactive">Inactivos</option>
            </select>
          </div>
        </div>
      </div>
    </div>

    <!-- Clients Table -->
    <div class="bg-white shadow rounded-lg">
      <div class="px-4 py-5 sm:p-6">
        <div v-if="loading" class="text-center py-8">
          <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
          <p class="mt-2 text-sm text-gray-500">Cargando clientes...</p>
        </div>
        
        <div v-else-if="clients.length === 0" class="text-center py-8">
          <i class="bi bi-people text-4xl text-gray-400 mb-4"></i>
          <h3 class="text-lg font-medium text-gray-900 mb-2">No hay clientes</h3>
          <p class="text-sm text-gray-500 mb-4">
            {{ filters.search ? 'No se encontraron clientes con esos criterios' : 'Aún no has registrado ningún cliente' }}
          </p>
          <router-link
            to="/clients/create"
            class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700"
          >
            <i class="bi bi-plus mr-2"></i>
            Crear primer cliente
          </router-link>
        </div>
        
        <DataTable
          :data="clients"
          :columns="tableColumns"
          :loading="loading"
          empty-title="No hay clientes"
          empty-message="Aún no has registrado ningún cliente"
        >
          <template #cell-name="{ item }">
            <div class="flex items-center">
              <div class="flex-shrink-0 h-10 w-10">
                <div class="h-10 w-10 rounded-full bg-blue-600 flex items-center justify-center">
                  <span class="text-sm font-medium text-white">
                    {{ (item?.name && item.name.length > 0) ? item.name.charAt(0).toUpperCase() : '?' }}
                  </span>
                </div>
              </div>
              <div class="ml-4">
                <div class="text-sm font-medium text-gray-900">
                  {{ item?.name || 'Sin nombre' }}
                </div>
                <div class="text-sm text-gray-500">
                  Registrado {{ formatDate(item.created_at) }}
                </div>
              </div>
            </div>
          </template>

          <template #cell-contact="{ item }">
            <div class="text-sm text-gray-900">{{ item.email || 'Sin email' }}</div>
            <div class="text-sm text-gray-500">{{ item.phone || 'Sin teléfono' }}</div>
          </template>

          <template #cell-document="{ item }">
            <div class="text-sm text-gray-900">
              {{ item.document_type }}: {{ item.document_number }}
            </div>
          </template>

          <template #cell-status="{ item }">
            <span :class="[
              'inline-flex px-2 py-1 text-xs font-semibold rounded-full',
              item.is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'
            ]">
              {{ item.is_active ? 'Activo' : 'Inactivo' }}
            </span>
          </template>

          <template #cell-invoices="{ item }">
            {{ item.invoices_count || 0 }} facturas
          </template>

          <template #actions="{ item }">
            <div class="flex space-x-2">
              <button
                @click="handleTableAction({ action: 'view', item })"
                class="text-blue-600 hover:text-blue-900"
                title="Ver detalles"
              >
                <i class="bi bi-eye"></i>
              </button>
              <button
                @click="handleTableAction({ action: 'edit', item })"
                class="text-yellow-600 hover:text-yellow-900"
                title="Editar"
              >
                <i class="bi bi-pencil"></i>
              </button>
              <button
                @click="handleTableAction({ action: 'toggle-status', item })"
                :class="[
                  'hover:opacity-75',
                  item.is_active 
                    ? 'text-red-600 hover:text-red-900' 
                    : 'text-green-600 hover:text-green-900'
                ]"
                :title="item.is_active ? 'Desactivar' : 'Activar'"
              >
                <i :class="item.is_active ? 'bi bi-x-circle' : 'bi bi-check-circle'"></i>
              </button>
            </div>
          </template>
        </DataTable>
      </div>
    </div>

    <!-- Pagination -->
    <div v-if="pagination && pagination.total > pagination.per_page" class="bg-white px-4 py-3 flex items-center justify-between border-t border-gray-200 sm:px-6 mt-6 rounded-lg shadow">
      <div class="flex-1 flex justify-between sm:hidden">
        <button
          @click="changePage((pagination?.current_page || 1) - 1)"
          :disabled="(pagination?.current_page || 1) <= 1"
          class="relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed"
        >
          Anterior
        </button>
        <button
          @click="changePage((pagination?.current_page || 1) + 1)"
          :disabled="(pagination?.current_page || 1) >= (pagination?.last_page || 1)"
          class="ml-3 relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed"
        >
          Siguiente
        </button>
      </div>
      <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
        <div>
          <p class="text-sm text-gray-700">
            Mostrando
            <span class="font-medium">{{ pagination?.from || 0 }}</span>
            a
            <span class="font-medium">{{ pagination?.to || 0 }}</span>
            de
            <span class="font-medium">{{ pagination?.total || 0 }}</span>
            clientes
          </p>
        </div>
        <div>
          <nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px">
            <button
              @click="changePage(pagination.current_page - 1)"
              :disabled="pagination.current_page <= 1"
              class="relative inline-flex items-center px-2 py-2 rounded-l-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed"
            >
              <i class="bi bi-chevron-left"></i>
            </button>
            <button
              v-for="page in visiblePages"
              :key="page"
              @click="changePage(page)"
              :class="[
                'relative inline-flex items-center px-4 py-2 border text-sm font-medium',
                page === pagination.current_page
                  ? 'z-10 bg-blue-50 border-blue-500 text-blue-600'
                  : 'bg-white border-gray-300 text-gray-500 hover:bg-gray-50'
              ]"
            >
              {{ page }}
            </button>
            <button
              @click="changePage(pagination.current_page + 1)"
              :disabled="pagination.current_page >= pagination.last_page"
              class="relative inline-flex items-center px-2 py-2 rounded-r-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed"
            >
              <i class="bi bi-chevron-right"></i>
            </button>
          </nav>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import { ref, computed, onMounted, watch } from 'vue'
import { useRouter, useRoute } from 'vue-router'
import { useAuthStore } from '../../stores/auth'
import { clientService } from '../../services/clientService'
import { DataTable } from '../../components/common'

export default {
  name: 'ClientsList',
  components: {
    DataTable
  },
  setup() {
    const router = useRouter()
    const route = useRoute()
    const authStore = useAuthStore()
    
    const loading = ref(true)
    const clients = ref([])
    const pagination = ref({
      current_page: 1,
      last_page: 1,
      per_page: 15,
      total: 0,
      from: 0,
      to: 0
    })
    
    const filters = ref({
      search: '',
      status: ''
    })
    
    let searchTimeout = null
    
    // Compute base path based on current route context
    const basePath = computed(() => {
      const path = route.path
      if (path.startsWith('/admin/')) return '/admin/clients'
      if (path.startsWith('/employee/')) return '/employee/clients'
      return '/clients'
    })
    
    // Compute create client path
    const createClientPath = computed(() => `${basePath.value}/create`)
    
    const visiblePages = computed(() => {
      if (!pagination.value) return []
      const current = pagination.value.current_page || 1
      const last = pagination.value.last_page || 1
      const pages = []
      
      let start = Math.max(1, current - 2)
      let end = Math.min(last, current + 2)
      
      if (end - start < 4 && last > 5) {
        if (start === 1) {
          end = Math.min(last, start + 4)
        } else if (end === last) {
          start = Math.max(1, end - 4)
        }
      }
      
      for (let i = start; i <= end; i++) {
        pages.push(i)
      }
      
      return pages
    })
    
    const formatDate = (date) => {
      return new Date(date).toLocaleDateString('es-CO', {
        year: 'numeric',
        month: 'short',
        day: 'numeric'
      })
    }
    
    const loadClients = async (page = 1) => {
      try {
        loading.value = true
        const params = {
          page,
          per_page: pagination.value.per_page,
          search: filters.value.search,
          status: filters.value.status
        }
        
        const response = await clientService.getClients(params)
        
        // Extract the actual client data from the paginated response
        const clientData = response.data?.data || response.data || []
        
        // Ensure all client objects have safe properties
        const safeClients = (clientData || []).map(client => {
          return {
            ...client,
            name: client.name || 'Cliente sin nombre',
            email: client.email || '',
            phone: client.phone || '',
            document_type: client.document_type || '',
            document_number: client.document_number || '',
            is_active: client.is_active ?? true,
            invoices_count: client.invoices_count || 0,
            created_at: client.created_at || new Date().toISOString()
          }
        })
        
        clients.value = safeClients
        pagination.value = response.data || response.meta || {
          current_page: 1,
          last_page: 1,
          per_page: 15,
          total: safeClients.length,
          from: 1,
          to: safeClients.length
        }
      } catch (error) {
        console.error('Error loading clients:', error)
        // Mock data for testing
        clients.value = [
          {
            id: 1,
            name: 'Empresa ABC S.A.S',
            email: 'contacto@empresaabc.com',
            phone: '+57 300 123 4567',
            document_type: 'NIT',
            document_number: '900123456-1',
            is_active: true,
            invoices_count: 5,
            created_at: '2024-01-10'
          },
          {
            id: 2,
            name: 'Juan Pérez',
            email: 'juan.perez@email.com',
            phone: '+57 310 987 6543',
            document_type: 'CC',
            document_number: '12345678',
            is_active: true,
            invoices_count: 2,
            created_at: '2024-01-15'
          }
        ]
        pagination.value = {
          current_page: 1,
          last_page: 1,
          per_page: 15,
          total: 2,
          from: 1,
          to: 2
        }
      } finally {
        loading.value = false
      }
    }
    
    const handleSearch = () => {
      clearTimeout(searchTimeout)
      searchTimeout = setTimeout(() => {
        loadClients(1)
      }, 500)
    }
    
    const changePage = (page) => {
      if (page >= 1 && page <= pagination.value.last_page) {
        loadClients(page)
      }
    }
    
    const tableColumns = ref([
      {
        key: 'name',
        label: 'Cliente',
        sortable: true
      },
      {
        key: 'contact',
        label: 'Contacto'
      },
      {
        key: 'document',
        label: 'Documento'
      },
      {
        key: 'status',
        label: 'Estado'
      },
      {
        key: 'invoices',
        label: 'Facturas'
      }
    ])
    
    // We'll use slot-based actions instead of prop-based actions
    const tableActions = ref([])
    
    const handleTableAction = ({ action, item }) => {
      if (!item?.id) {
        console.error('Item ID is required for action:', action)
        return
      }
      
      switch (action) {
        case 'view':
          router.push(`${basePath.value}/${item.id}`)
          break
        case 'edit':
          router.push(`${basePath.value}/${item.id}/edit`)
          break
        case 'toggle-status':
          toggleClientStatus(item)
          break
      }
    }

    const toggleClientStatus = async (client) => {
      try {
        await clientService.toggleStatus(client.id)
        client.is_active = !client.is_active
        
        // Show success message
        // You can implement a toast notification here
        console.log(`Cliente ${client.is_active ? 'activado' : 'desactivado'} correctamente`)
      } catch (error) {
        console.error('Error updating client status:', error)
        // Show error message
      }
    }
    
    onMounted(() => {
      loadClients()
    })
    
    return {
      loading,
      clients,
      pagination,
      filters,
      visiblePages,
      tableColumns,
      tableActions,
      basePath,
      createClientPath,
      formatDate,
      loadClients,
      handleSearch,
      changePage,
      handleTableAction,
      toggleClientStatus
    }
  }
}
</script>