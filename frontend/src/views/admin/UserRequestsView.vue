<template>
  <div class="p-6">
    <h2 class="text-2xl font-bold mb-4">Solicitudes de Usuarios Pendientes</h2>
    <div v-if="loading" class="text-gray-500">Cargando...</div>
    <div v-else>
      <table class="min-w-full bg-white border rounded-lg shadow">
        <thead>
          <tr>
            <th class="px-4 py-2">Nombre</th>
            <th class="px-4 py-2">Correo</th>
            <th class="px-4 py-2">Rol</th>
            <th class="px-4 py-2">Acciones</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="user in pendingUsers" :key="user.id">
            <td class="px-4 py-2">{{ user.name }}</td>
            <td class="px-4 py-2">{{ user.email }}</td>
            <td class="px-4 py-2">{{ user.role }}</td>
            <td class="px-4 py-2">
              <button @click="approveUser(user.id)" class="bg-green-500 text-white px-3 py-1 rounded mr-2">Aprobar</button>
              <button @click="rejectUser(user.id)" class="bg-red-500 text-white px-3 py-1 rounded">Rechazar</button>
            </td>
          </tr>
        </tbody>
      </table>
      <div v-if="pendingUsers.length === 0" class="mt-4 text-gray-500">No hay solicitudes pendientes.</div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import adminService from '@/services/adminService'
import showToast from '@/utils/showToast'

const loading = ref(true)
const pendingUsers = ref([])

const fetchPendingUsers = async () => {
  loading.value = true
  try {
    const response = await adminService.getPendingUsers()
    pendingUsers.value = response.data
  } catch (error) {
    showToast.error('Error al cargar usuarios pendientes')
  } finally {
    loading.value = false
  }
}

const approveUser = async (userId) => {
  try {
    await adminService.approveUser(userId)
    showToast.success('Usuario aprobado')
    fetchPendingUsers()
  } catch (error) {
    showToast.error('Error al aprobar usuario')
  }
}

const rejectUser = async (userId) => {
  try {
    await adminService.rejectUser(userId)
    showToast.success('Usuario rechazado')
    fetchPendingUsers()
  } catch (error) {
    showToast.error('Error al rechazar usuario')
  }
}

onMounted(fetchPendingUsers)
</script>

<style scoped>
table th, table td {
  border-bottom: 1px solid #e5e7eb;
}
</style>
