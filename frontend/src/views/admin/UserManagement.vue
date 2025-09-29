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
            <i class="bi bi-people text-2xl text-blue-600 mr-3"></i>
            <h1 class="text-xl font-semibold text-gray-900">Gestión de Usuarios</h1>
          </div>
          <button 
            @click="showCreateModal = true"
            class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors"
          >
            <i class="bi bi-plus mr-2"></i>
            Nuevo Usuario
          </button>
        </div>
      </div>
    </div>

    <!-- Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <!-- Filters -->
      <div class="bg-white rounded-lg shadow mb-6 p-4">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Buscar</label>
            <input 
              v-model="searchTerm"
              type="text" 
              placeholder="Nombre, email..."
              class="w-full border rounded-md px-3 py-2"
            >
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Rol</label>
            <select v-model="filterRole" class="w-full border rounded-md px-3 py-2">
              <option value="">Todos los roles</option>
              <option value="admin">Administrador</option>
              <option value="employee">Empleado</option>
              <option value="customer">Cliente</option>
              <option value="accountant">Contador</option>
              <option value="user">Usuario</option>
            </select>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Estado</label>
            <select v-model="filterStatus" class="w-full border rounded-md px-3 py-2">
              <option value="">Todos</option>
              <option value="active">Activo</option>
              <option value="pending">Pendiente Aprobación</option>
              <option value="inactive">Inactivo</option>
            </select>
          </div>
          <div class="flex items-end">
            <button 
              @click="clearFilters"
              class="px-4 py-2 text-gray-600 border rounded-md hover:bg-gray-50"
            >
              Limpiar
            </button>
          </div>
        </div>
      </div>

      <!-- Users Table -->
      <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="overflow-x-auto">
          <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
              <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Usuario
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Rol
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Estado
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Registro
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Acciones
                </th>
              </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
              <tr v-for="user in filteredUsers" :key="user.id" class="hover:bg-gray-50">
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="flex items-center">
                    <div class="flex-shrink-0 h-10 w-10">
                      <div class="h-10 w-10 rounded-full bg-gray-300 flex items-center justify-center">
                        <i class="bi bi-person text-gray-600"></i>
                      </div>
                    </div>
                    <div class="ml-4">
                      <div class="text-sm font-medium text-gray-900">{{ user.name }}</div>
                      <div class="text-sm text-gray-500">{{ user.email }}</div>
                      <div v-if="user.phone" class="text-xs text-gray-400">{{ user.phone }}</div>
                    </div>
                  </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="flex items-center">
                    <span :class="getRoleBadgeClass(user.role)" class="px-2 py-1 text-xs font-semibold rounded-full">
                      {{ getRoleLabel(user.role) }}
                    </span>
                    <div v-if="user.role_request && user.role_request !== user.role" class="ml-2">
                      <span class="px-2 py-1 text-xs bg-yellow-100 text-yellow-800 rounded-full">
                        Solicita: {{ getRoleLabel(user.role_request) }}
                      </span>
                    </div>
                  </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <span :class="getStatusBadgeClass(user)" class="px-2 py-1 text-xs font-semibold rounded-full">
                    {{ getStatusLabel(user) }}
                  </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                  {{ formatDate(user.created_at) }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-2">
                  <button 
                    v-if="user.role_request && !user.role_approved"
                    @click="approveRoleRequest(user)"
                    class="text-green-600 hover:text-green-900"
                    title="Aprobar cambio de rol"
                  >
                    <i class="bi bi-check-circle"></i>
                  </button>
                  <button 
                    @click="editUser(user)"
                    class="text-blue-600 hover:text-blue-900"
                    title="Editar usuario"
                  >
                    <i class="bi bi-pencil-square"></i>
                  </button>
                  <button 
                    @click="toggleUserStatus(user)"
                    :class="user.status === 'active' ? 'text-red-600 hover:text-red-900' : 'text-green-600 hover:text-green-900'"
                    :title="user.status === 'active' ? 'Desactivar usuario' : 'Activar usuario'"
                  >
                    <i :class="user.status === 'active' ? 'bi-x-circle' : 'bi-check-circle'"></i>
                  </button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
        
        <!-- Empty State -->
        <div v-if="filteredUsers.length === 0" class="text-center py-12">
          <i class="bi bi-people text-4xl text-gray-400 mb-4"></i>
          <p class="text-gray-500">No se encontraron usuarios</p>
        </div>
      </div>
    </div>

    <!-- Create/Edit User Modal -->
    <div v-if="showCreateModal || editingUser" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
      <div class="bg-white rounded-lg p-6 w-full max-w-md">
        <h3 class="text-lg font-semibold mb-4">
          {{ editingUser ? 'Editar Usuario' : 'Crear Usuario' }}
        </h3>
        
        <form @submit.prevent="saveUser" class="space-y-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Nombre</label>
            <input 
              v-model="userForm.name" 
              type="text" 
              required 
              class="w-full border rounded-md px-3 py-2"
            >
          </div>
          
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
            <input 
              v-model="userForm.email" 
              type="email" 
              required 
              class="w-full border rounded-md px-3 py-2"
            >
          </div>
          
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Teléfono</label>
            <input 
              v-model="userForm.phone" 
              type="tel" 
              class="w-full border rounded-md px-3 py-2"
            >
          </div>
          
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Rol</label>
            <select v-model="userForm.role" required class="w-full border rounded-md px-3 py-2">
              <option value="">Seleccionar rol</option>
              <option value="user">Usuario</option>
              <option value="customer">Cliente</option>
              <option value="employee">Empleado</option>
              <option value="accountant">Contador</option>
              <option value="admin">Administrador</option>
            </select>
          </div>
          
          <div v-if="!editingUser">
            <label class="block text-sm font-medium text-gray-700 mb-2">Contraseña</label>
            <input 
              v-model="userForm.password" 
              type="password" 
              required 
              class="w-full border rounded-md px-3 py-2"
            >
          </div>
          
          <div class="flex justify-end space-x-2 pt-4">
            <button 
              type="button" 
              @click="cancelEdit"
              class="px-4 py-2 text-gray-600 border rounded-md hover:bg-gray-50"
            >
              Cancelar
            </button>
            <button 
              type="submit" 
              class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700"
            >
              {{ editingUser ? 'Actualizar' : 'Crear' }}
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<script>
import { ref, computed, onMounted } from 'vue'
import api from '@/services/api'

export default {
  name: 'UserManagement',
  setup() {
    const users = ref([])
    const searchTerm = ref('')
    const filterRole = ref('')
    const filterStatus = ref('')
    const showCreateModal = ref(false)
    const editingUser = ref(null)
    
    const userForm = ref({
      name: '',
      email: '',
      phone: '',
      role: '',
      password: ''
    })
    
    const filteredUsers = computed(() => {
      return users.value.filter(user => {
        const matchesSearch = !searchTerm.value || 
          user.name.toLowerCase().includes(searchTerm.value.toLowerCase()) ||
          user.email.toLowerCase().includes(searchTerm.value.toLowerCase())
        
        const matchesRole = !filterRole.value || user.role === filterRole.value
        
        const matchesStatus = !filterStatus.value || getStatus(user) === filterStatus.value
        
        return matchesSearch && matchesRole && matchesStatus
      })
    })
    
    const loadUsers = async () => {
      try {
        const response = await api.get('/admin/users')
        users.value = response.data.data || response.data
      } catch (error) {
        console.error('Error loading users:', error)
      }
    }
    
    const getRoleLabel = (role) => {
      const labels = {
        admin: 'Administrador',
        employee: 'Empleado',
        customer: 'Cliente',
        accountant: 'Contador',
        user: 'Usuario'
      }
      return labels[role] || role
    }
    
    const getRoleBadgeClass = (role) => {
      const classes = {
        admin: 'bg-red-100 text-red-800',
        employee: 'bg-blue-100 text-blue-800',
        customer: 'bg-green-100 text-green-800',
        accountant: 'bg-purple-100 text-purple-800',
        user: 'bg-gray-100 text-gray-800'
      }
      return classes[role] || 'bg-gray-100 text-gray-800'
    }
    
    const getStatus = (user) => {
      if (user.role_request && !user.role_approved) return 'pending'
      return user.status || 'active'
    }
    
    const getStatusLabel = (user) => {
      const status = getStatus(user)
      const labels = {
        active: 'Activo',
        pending: 'Pendiente',
        inactive: 'Inactivo'
      }
      return labels[status] || status
    }
    
    const getStatusBadgeClass = (user) => {
      const status = getStatus(user)
      const classes = {
        active: 'bg-green-100 text-green-800',
        pending: 'bg-yellow-100 text-yellow-800',
        inactive: 'bg-red-100 text-red-800'
      }
      return classes[status] || 'bg-gray-100 text-gray-800'
    }
    
    const formatDate = (date) => {
      return new Date(date).toLocaleDateString('es-ES')
    }
    
    const clearFilters = () => {
      searchTerm.value = ''
      filterRole.value = ''
      filterStatus.value = ''
    }
    
    const editUser = (user) => {
      editingUser.value = user
      userForm.value = {
        name: user.name,
        email: user.email,
        phone: user.phone || '',
        role: user.role,
        password: ''
      }
    }
    
    const cancelEdit = () => {
      showCreateModal.value = false
      editingUser.value = null
      userForm.value = {
        name: '',
        email: '',
        phone: '',
        role: '',
        password: ''
      }
    }
    
    const saveUser = async () => {
      try {
        if (editingUser.value) {
          await api.put(`/admin/users/${editingUser.value.id}`, userForm.value)
        } else {
          await api.post('/admin/users', userForm.value)
        }
        
        await loadUsers()
        cancelEdit()
      } catch (error) {
        console.error('Error saving user:', error)
      }
    }
    
    const approveRoleRequest = async (user) => {
      try {
        await api.post(`/admin/users/${user.id}/approve-role`)
        await loadUsers()
      } catch (error) {
        console.error('Error approving role:', error)
      }
    }
    
    const toggleUserStatus = async (user) => {
      try {
        const newStatus = user.status === 'active' ? 'inactive' : 'active'
        await api.patch(`/admin/users/${user.id}/status`, { status: newStatus })
        await loadUsers()
      } catch (error) {
        console.error('Error updating user status:', error)
      }
    }
    
    onMounted(() => {
      loadUsers()
    })
    
    return {
      users,
      filteredUsers,
      searchTerm,
      filterRole,
      filterStatus,
      showCreateModal,
      editingUser,
      userForm,
      loadUsers,
      getRoleLabel,
      getRoleBadgeClass,
      getStatusLabel,
      getStatusBadgeClass,
      formatDate,
      clearFilters,
      editUser,
      cancelEdit,
      saveUser,
      approveRoleRequest,
      toggleUserStatus
    }
  }
}
</script>