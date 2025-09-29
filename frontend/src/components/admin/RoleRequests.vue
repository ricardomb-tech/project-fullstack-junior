<template>
  <div class="p-6">
    <div class="flex items-center justify-between mb-6">
      <h3 class="text-lg font-medium text-gray-900">Solicitudes de Roles</h3>
      <button
        @click="loadRoleRequests"
        :disabled="loading"
        class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 disabled:opacity-50"
      >
        <i class="bi bi-arrow-clockwise mr-2" :class="{ 'animate-spin': loading }"></i>
        Actualizar
      </button>
    </div>

    <!-- Loading State -->
    <div v-if="loading" class="flex justify-center py-8">
      <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-500"></div>
    </div>

    <!-- Role Requests List -->
    <div v-else-if="roleRequests.length > 0" class="space-y-4">
      <div
        v-for="request in roleRequests"
        :key="request.id"
        class="bg-white border border-gray-200 rounded-lg p-6 hover:shadow-md transition-shadow"
      >
        <div class="flex items-center justify-between">
          <div class="flex items-center space-x-4">
            <div class="flex-shrink-0">
              <div class="h-12 w-12 rounded-full bg-yellow-100 flex items-center justify-center">
                <i class="bi bi-person-plus text-yellow-600 text-xl"></i>
              </div>
            </div>
            <div>
              <h4 class="text-lg font-medium text-gray-900">{{ request.name }}</h4>
              <p class="text-sm text-gray-600">{{ request.email }}</p>
              <div class="flex items-center mt-2 space-x-4">
                <div class="flex items-center text-sm text-gray-500">
                  <i class="bi bi-person mr-1"></i>
                  <span>Rol actual: <strong>{{ getRoleLabel(request.role) }}</strong></span>
                </div>
                <div class="flex items-center text-sm text-yellow-600">
                  <i class="bi bi-arrow-right mr-1"></i>
                  <span>Solicita: <strong>{{ getRoleLabel(request.role_request) }}</strong></span>
                </div>
                <div class="flex items-center text-sm text-gray-500">
                  <i class="bi bi-calendar mr-1"></i>
                  <span>{{ formatDate(request.created_at) }}</span>
                </div>
              </div>
            </div>
          </div>
          
          <div class="flex items-center space-x-3">
            <button
              @click="showRejectModal(request)"
              class="inline-flex items-center px-4 py-2 border border-red-300 rounded-md shadow-sm text-sm font-medium text-red-700 bg-white hover:bg-red-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500"
            >
              <i class="bi bi-x-circle mr-2"></i>
              Rechazar
            </button>
            <button
              @click="approveRequest(request)"
              :disabled="processing === request.id"
              class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 disabled:opacity-50"
            >
              <i class="bi bi-check-circle mr-2" :class="{ 'animate-spin': processing === request.id }"></i>
              {{ processing === request.id ? 'Aprobando...' : 'Aprobar' }}
            </button>
          </div>
        </div>
        
        <!-- Role Description -->
        <div class="mt-4 bg-gray-50 rounded-lg p-4">
          <h5 class="text-sm font-medium text-gray-900 mb-2">
            Permisos del rol {{ getRoleLabel(request.role_request) }}:
          </h5>
          <div class="text-sm text-gray-600">
            <ul class="list-disc list-inside space-y-1">
              <li v-for="permission in getRolePermissions(request.role_request)" :key="permission">
                {{ permission }}
              </li>
            </ul>
          </div>
        </div>
      </div>
    </div>

    <!-- Empty State -->
    <div v-else class="text-center py-12">
      <i class="bi bi-check-circle text-4xl text-green-400 mb-4"></i>
      <h3 class="text-lg font-medium text-gray-900 mb-2">No hay solicitudes pendientes</h3>
      <p class="text-gray-500">Todas las solicitudes de cambio de rol han sido procesadas.</p>
    </div>

    <!-- Reject Modal -->
    <div
      v-if="showRejectModalFlag"
      class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50"
      @click="closeRejectModal"
    >
      <div
        class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white"
        @click.stop
      >
        <div class="mt-3">
          <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100">
            <i class="bi bi-x-circle text-red-600 text-xl"></i>
          </div>
          <h3 class="text-lg font-medium text-gray-900 mt-4 text-center">Rechazar Solicitud</h3>
          <div class="mt-4">
            <p class="text-sm text-gray-600 mb-4">
              ¿Estás seguro de que deseas rechazar la solicitud de 
              <strong>{{ requestToReject?.name }}</strong> para el rol de 
              <strong>{{ getRoleLabel(requestToReject?.role_request) }}</strong>?
            </p>
            
            <label class="block text-sm font-medium text-gray-700 mb-2">
              Razón del rechazo (opcional):
            </label>
            <textarea
              v-model="rejectionReason"
              rows="3"
              class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 text-sm"
              placeholder="Explica por qué se rechaza la solicitud..."
            ></textarea>
          </div>
          
          <div class="flex justify-end gap-3 mt-6">
            <button
              @click="closeRejectModal"
              class="px-4 py-2 bg-gray-300 text-gray-800 text-sm font-medium rounded-md hover:bg-gray-400"
            >
              Cancelar
            </button>
            <button
              @click="rejectRequest"
              :disabled="processing"
              class="px-4 py-2 bg-red-600 text-white text-sm font-medium rounded-md hover:bg-red-700 disabled:opacity-50"
            >
              {{ processing ? 'Rechazando...' : 'Rechazar' }}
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
  name: 'RoleRequests',
  setup() {
    const loading = ref(false)
    const processing = ref(null)
    const roleRequests = ref([])
    const showRejectModalFlag = ref(false)
    const requestToReject = ref(null)
    const rejectionReason = ref('')
    
    const roleLabels = {
      user: 'Usuario',
      customer: 'Cliente',
      employee: 'Empleado',
      accountant: 'Contador',
      admin: 'Administrador'
    }
    
    const rolePermissions = {
      customer: [
        'Ver sus propias facturas',
        'Descargar facturas en PDF',
        'Marcar facturas como recibidas',
        'Actualizar perfil personal'
      ],
      employee: [
        'Crear y editar facturas',
        'Gestionar clientes',
        'Ver estadísticas de ventas',
        'Generar reportes básicos'
      ],
      accountant: [
        'Ver todas las facturas',
        'Generar reportes financieros',
        'Análisis de ingresos y gastos',
        'Exportar datos contables'
      ],
      admin: [
        'Control total del sistema',
        'Gestionar usuarios y roles',
        'Configurar sistema',
        'Acceso a todos los módulos'
      ]
    }
    
    const getRoleLabel = (role) => {
      return roleLabels[role] || role
    }
    
    const getRolePermissions = (role) => {
      return rolePermissions[role] || []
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
    
    const loadRoleRequests = async () => {
      loading.value = true
      try {
        const response = await api.get('/admin/role-requests')
        if (response.data.success) {
          roleRequests.value = response.data.data
        }
      } catch (error) {
        console.error('Error loading role requests:', error)
      } finally {
        loading.value = false
      }
    }
    
    const approveRequest = async (request) => {
      processing.value = request.id
      try {
        const response = await api.post(`/admin/role-requests/${request.id}/approve`)
        if (response.data.success) {
          // Remove the approved request from the list
          roleRequests.value = roleRequests.value.filter(r => r.id !== request.id)
          
          // Show success message
          showNotification('Solicitud aprobada exitosamente', 'success')
        }
      } catch (error) {
        console.error('Error approving request:', error)
        showNotification('Error al aprobar la solicitud', 'error')
      } finally {
        processing.value = null
      }
    }
    
    const showRejectModal = (request) => {
      requestToReject.value = request
      rejectionReason.value = ''
      showRejectModalFlag.value = true
    }
    
    const closeRejectModal = () => {
      showRejectModalFlag.value = false
      requestToReject.value = null
      rejectionReason.value = ''
    }
    
    const rejectRequest = async () => {
      if (!requestToReject.value) return
      
      processing.value = true
      try {
        const response = await api.post(`/admin/role-requests/${requestToReject.value.id}/reject`, {
          reason: rejectionReason.value
        })
        
        if (response.data.success) {
          // Remove the rejected request from the list
          roleRequests.value = roleRequests.value.filter(r => r.id !== requestToReject.value.id)
          
          // Close modal and show success message
          closeRejectModal()
          showNotification('Solicitud rechazada', 'success')
        }
      } catch (error) {
        console.error('Error rejecting request:', error)
        showNotification('Error al rechazar la solicitud', 'error')
      } finally {
        processing.value = false
      }
    }
    
    const showNotification = (message, type) => {
      // TODO: Implement notification system
      console.log(`${type}: ${message}`)
    }
    
    onMounted(() => {
      loadRoleRequests()
    })
    
    return {
      loading,
      processing,
      roleRequests,
      showRejectModalFlag,
      requestToReject,
      rejectionReason,
      getRoleLabel,
      getRolePermissions,
      formatDate,
      loadRoleRequests,
      approveRequest,
      showRejectModal,
      closeRejectModal,
      rejectRequest
    }
  }
}
</script>

<style scoped>
/* Estilos adicionales si son necesarios */
</style>