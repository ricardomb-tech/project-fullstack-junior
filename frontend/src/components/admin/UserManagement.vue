<template>
  <div class="p-6">
    <div class="flex items-center justify-between mb-6">
      <h3 class="text-lg font-medium text-gray-900">Gestión de Usuarios</h3>
      <div class="flex gap-2">
        <button
          @click="loadUsers"
          :disabled="loading"
          class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 disabled:opacity-50"
        >
          <i class="bi bi-arrow-clockwise mr-2" :class="{ 'animate-spin': loading }"></i>
          Actualizar
        </button>
        <button
          @click="exportUsers"
          class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-green-600 hover:bg-green-700"
        >
          <i class="bi bi-download mr-2"></i>
          Exportar
        </button>
      </div>
    </div>

    <!-- Filters -->
    <div class="bg-gray-50 p-4 rounded-lg mb-6">
      <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Buscar</label>
          <input
            v-model="filters.search"
            @input="debouncedSearch"
            type="text"
            placeholder="Nombre o email..."
            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 text-sm"
          />
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Rol</label>
          <select
            v-model="filters.role"
            @change="loadUsers"
            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 text-sm"
          >
            <option value="">Todos los roles</option>
            <option value="user">Usuario</option>
            <option value="customer">Cliente</option>
            <option value="employee">Empleado</option>
            <option value="accountant">Contador</option>
            <option value="admin">Administrador</option>
          </select>
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Estado</label>
          <select
            v-model="filters.status"
            @change="loadUsers"
            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 text-sm"
          >
            <option value="">Todos</option>
            <option value="active">Activos</option>
            <option value="inactive">Inactivos</option>
          </select>
        </div>
        <div class="flex items-end">
          <button
            @click="clearFilters"
            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50"
          >
            Limpiar Filtros
          </button>
        </div>
      </div>
    </div>

    <!-- Loading State -->
    <div v-if="loading" class="flex justify-center py-8">
      <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-500"></div>
    </div>

    <!-- Users Table -->
    <div v-else-if="users.data && users.data.length > 0" class="bg-white shadow overflow-hidden sm:rounded-md">
      <ul class="divide-y divide-gray-200">
        <li v-for="user in users.data" :key="user.id" class="px-6 py-4 hover:bg-gray-50">
          <div class="flex items-center justify-between">
            <div class="flex items-center">
              <div class="flex-shrink-0">
                <div class="h-10 w-10 rounded-full bg-gray-300 flex items-center justify-center">
                  <i class="bi bi-person text-gray-600"></i>
                </div>
              </div>
              <div class="ml-4">
                <div class="flex items-center">
                  <h4 class="text-sm font-medium text-gray-900">{{ user.name }}</h4>
                  <span
                    :class="[
                      user.is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800',
                      'ml-2 px-2 py-1 text-xs font-medium rounded-full'
                    ]"
                  >
                    {{ user.is_active ? 'Activo' : 'Inactivo' }}
                  </span>
                  <span
                    v-if="user.role_request"
                    class="ml-2 px-2 py-1 text-xs font-medium rounded-full bg-yellow-100 text-yellow-800"
                  >
                    Solicitud: {{ getRoleLabel(user.role_request) }}
                  </span>
                </div>
                <div class="flex items-center text-sm text-gray-500">
                  <span>{{ user.email }}</span>
                  <span class="mx-2">•</span>
                  <span>{{ getRoleLabel(user.role) }}</span>
                  <span class="mx-2">•</span>
                  <span>Registrado: {{ formatDate(user.created_at) }}</span>
                </div>
              </div>
            </div>
            <div class="flex items-center space-x-2">
              <!-- Role Change Button -->
              <div class="relative">
                <button
                  @click="toggleUserMenu(user.id)"
                  class="inline-flex items-center px-3 py-1 border border-gray-300 rounded-md text-sm font-medium text-gray-700 bg-white hover:bg-gray-50"
                >
                  <i class="bi bi-person-gear mr-1"></i>
                  Cambiar Rol
                  <i class="bi bi-chevron-down ml-1"></i>
                </button>
                <div
                  v-if="userMenuOpen === user.id"
                  class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg z-10 ring-1 ring-black ring-opacity-5"
                >
                  <div class="py-1">
                    <button
                      v-for="role in availableRoles"
                      :key="role.value"
                      @click="changeUserRole(user, role.value)"
                      :disabled="user.role === role.value"
                      :class="[
                        user.role === role.value ? 'bg-gray-100 text-gray-400' : 'text-gray-700 hover:bg-gray-100',
                        'block px-4 py-2 text-sm w-full text-left disabled:cursor-not-allowed'
                      ]"
                    >
                      {{ role.label }}
                    </button>
                  </div>
                </div>
              </div>

              <!-- Status Toggle -->
              <button
                @click="toggleUserStatus(user)"
                :class="[
                  user.is_active 
                    ? 'bg-red-100 text-red-700 hover:bg-red-200' 
                    : 'bg-green-100 text-green-700 hover:bg-green-200',
                  'inline-flex items-center px-3 py-1 rounded-md text-sm font-medium'
                ]"
              >
                <i :class="user.is_active ? 'bi bi-person-x' : 'bi bi-person-check'" class="mr-1"></i>
                {{ user.is_active ? 'Desactivar' : 'Activar' }}
              </button>

              <!-- Delete Button -->
              <button
                @click="confirmDeleteUser(user)"
                class="inline-flex items-center px-3 py-1 bg-red-100 text-red-700 hover:bg-red-200 rounded-md text-sm font-medium"
              >
                <i class="bi bi-trash mr-1"></i>
                Eliminar
              </button>
            </div>
          </div>
        </li>
      </ul>

      <!-- Pagination -->
      <div v-if="users.last_page > 1" class="bg-white px-4 py-3 flex items-center justify-between border-t border-gray-200 sm:px-6">
        <div class="flex-1 flex justify-between sm:hidden">
          <button
            @click="changePage(users.current_page - 1)"
            :disabled="users.current_page <= 1"
            class="relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed"
          >
            Anterior
          </button>
          <button
            @click="changePage(users.current_page + 1)"
            :disabled="users.current_page >= users.last_page"
            class="ml-3 relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed"
          >
            Siguiente
          </button>
        </div>
        <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
          <div>
            <p class="text-sm text-gray-700">
              Mostrando
              <span class="font-medium">{{ users.from || 0 }}</span>
              a
              <span class="font-medium">{{ users.to || 0 }}</span>
              de
              <span class="font-medium">{{ users.total || 0 }}</span>
              resultados
            </p>
          </div>
          <div>
            <nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px">
              <button
                @click="changePage(users.current_page - 1)"
                :disabled="users.current_page <= 1"
                class="relative inline-flex items-center px-2 py-2 rounded-l-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed"
              >
                <i class="bi bi-chevron-left"></i>
              </button>
              <button
                v-for="page in getPageNumbers()"
                :key="page"
                @click="changePage(page)"
                :class="[
                  page === users.current_page
                    ? 'z-10 bg-blue-50 border-blue-500 text-blue-600'
                    : 'bg-white border-gray-300 text-gray-500 hover:bg-gray-50',
                  'relative inline-flex items-center px-4 py-2 border text-sm font-medium'
                ]"
              >
                {{ page }}
              </button>
              <button
                @click="changePage(users.current_page + 1)"
                :disabled="users.current_page >= users.last_page"
                class="relative inline-flex items-center px-2 py-2 rounded-r-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed"
              >
                <i class="bi bi-chevron-right"></i>
              </button>
            </nav>
          </div>
        </div>
      </div>
    </div>

    <!-- Empty State -->
    <div v-else class="text-center py-12">
      <i class="bi bi-people text-4xl text-gray-400 mb-4"></i>
      <h3 class="text-lg font-medium text-gray-900 mb-2">No se encontraron usuarios</h3>
      <p class="text-gray-500">No hay usuarios que coincidan con los filtros aplicados.</p>
    </div>

    <!-- Delete Confirmation Modal -->
    <div
      v-if="showDeleteModal"
      class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50"
      @click="showDeleteModal = false"
    >
      <div
        class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white"
        @click.stop
      >
        <div class="mt-3 text-center">
          <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100">
            <i class="bi bi-exclamation-triangle text-red-600 text-xl"></i>
          </div>
          <h3 class="text-lg font-medium text-gray-900 mt-4">Eliminar Usuario</h3>
          <div class="mt-2 px-7 py-3">
            <p class="text-sm text-gray-500">
              ¿Estás seguro de que deseas eliminar a <strong>{{ userToDelete?.name }}</strong>?
              Esta acción no se puede deshacer.
            </p>
          </div>
          <div class="flex justify-center gap-4 mt-4">
            <button
              @click="showDeleteModal = false"
              class="px-4 py-2 bg-gray-300 text-gray-800 text-sm font-medium rounded-md hover:bg-gray-400"
            >
              Cancelar
            </button>
            <button
              @click="deleteUser"
              class="px-4 py-2 bg-red-600 text-white text-sm font-medium rounded-md hover:bg-red-700"
            >
              Eliminar
            </button>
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
  name: 'UserManagement',
  setup() {
    const loading = ref(false)
    const users = ref({ data: [] })
    const userMenuOpen = ref(null)
    const showDeleteModal = ref(false)
    const userToDelete = ref(null)
    
    const filters = ref({
      search: '',
      role: '',
      status: ''
    })
    
    const availableRoles = [
      { value: 'user', label: 'Usuario' },
      { value: 'customer', label: 'Cliente' },
      { value: 'employee', label: 'Empleado' },
      { value: 'accountant', label: 'Contador' },
      { value: 'admin', label: 'Administrador' }
    ]
    
    let searchTimeout = null
    
    const debouncedSearch = () => {
      clearTimeout(searchTimeout)
      searchTimeout = setTimeout(() => {
        loadUsers()
      }, 500)
    }
    
    const getRoleLabel = (role) => {
      const roleObj = availableRoles.find(r => r.value === role)
      return roleObj ? roleObj.label : role
    }
    
    const formatDate = (dateString) => {
      return new Date(dateString).toLocaleDateString('es-ES', {
        year: 'numeric',
        month: 'short',
        day: 'numeric'
      })
    }
    
    const loadUsers = async (page = 1) => {
      loading.value = true
      try {
        const params = {
          page,
          ...filters.value
        }
        
        const response = await api.get('/admin/users', { params })
        if (response.data.success) {
          users.value = response.data.data
        }
      } catch (error) {
        console.error('Error loading users:', error)
      } finally {
        loading.value = false
      }
    }
    
    const toggleUserMenu = (userId) => {
      userMenuOpen.value = userMenuOpen.value === userId ? null : userId
    }
    
    const changeUserRole = async (user, newRole) => {
      try {
        const response = await api.put(`/admin/users/${user.id}`, { role: newRole })
        if (response.data.success) {
          user.role = newRole
          userMenuOpen.value = null
        }
      } catch (error) {
        console.error('Error changing user role:', error)
      }
    }
    
    const toggleUserStatus = async (user) => {
      try {
        const response = await api.put(`/admin/users/${user.id}`, { 
          is_active: !user.is_active 
        })
        if (response.data.success) {
          user.is_active = !user.is_active
        }
      } catch (error) {
        console.error('Error toggling user status:', error)
      }
    }
    
    const confirmDeleteUser = (user) => {
      userToDelete.value = user
      showDeleteModal.value = true
    }
    
    const deleteUser = async () => {
      try {
        await api.delete(`/admin/users/${userToDelete.value.id}`)
        users.value.data = users.value.data.filter(u => u.id !== userToDelete.value.id)
        showDeleteModal.value = false
        userToDelete.value = null
      } catch (error) {
        console.error('Error deleting user:', error)
      }
    }
    
    const clearFilters = () => {
      filters.value = {
        search: '',
        role: '',
        status: ''
      }
      loadUsers()
    }
    
    const changePage = (page) => {
      if (page >= 1 && page <= users.value.last_page) {
        loadUsers(page)
      }
    }
    
    const getPageNumbers = () => {
      const pages = []
      const current = users.value.current_page
      const total = users.value.last_page
      
      // Always show first page
      if (total > 0) pages.push(1)
      
      // Add pages around current page
      for (let i = Math.max(2, current - 1); i <= Math.min(total - 1, current + 1); i++) {
        if (!pages.includes(i)) pages.push(i)
      }
      
      // Always show last page
      if (total > 1 && !pages.includes(total)) pages.push(total)
      
      return pages.sort((a, b) => a - b)
    }
    
    const exportUsers = () => {
      console.log('Exporting users...')
      // TODO: Implement user export
    }
    
    onMounted(() => {
      loadUsers()
    })
    
    // Close menu when clicking outside
    document.addEventListener('click', () => {
      userMenuOpen.value = null
    })
    
    return {
      loading,
      users,
      filters,
      availableRoles,
      userMenuOpen,
      showDeleteModal,
      userToDelete,
      debouncedSearch,
      getRoleLabel,
      formatDate,
      loadUsers,
      toggleUserMenu,
      changeUserRole,
      toggleUserStatus,
      confirmDeleteUser,
      deleteUser,
      clearFilters,
      changePage,
      getPageNumbers,
      exportUsers
    }
  }
}
</script>

<style scoped>
/* Estilos adicionales si son necesarios */
</style>