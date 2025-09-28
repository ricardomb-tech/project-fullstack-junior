<template>
  <div class="px-4 py-6">
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Clients</h1>
    
    <div class="bg-white shadow overflow-hidden sm:rounded-md">
      <div v-if="loading" class="px-4 py-5 sm:p-6">
        <div class="text-center">
          <p class="text-gray-500">Loading clients...</p>
        </div>
      </div>
      
      <div v-else-if="error" class="px-4 py-5 sm:p-6">
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
          {{ error }}
        </div>
      </div>
      
      <ul v-else-if="clients.length > 0" class="divide-y divide-gray-200">
        <li v-for="client in clients" :key="client.id" class="px-4 py-4 hover:bg-gray-50">
          <div class="flex items-center justify-between">
            <div class="flex items-center">
              <div class="flex-shrink-0">
                <div class="h-10 w-10 rounded-full bg-green-100 flex items-center justify-center">
                  <span class="text-green-600 font-medium text-sm">{{ client.full_name.charAt(0) }}</span>
                </div>
              </div>
              <div class="ml-4">
                <div class="text-sm font-medium text-gray-900">
                  {{ client.full_name }}
                </div>
                <div class="text-sm text-gray-500">
                  {{ client.document_type }} {{ client.document_number }} • {{ client.email }}
                </div>
              </div>
            </div>
            <div class="flex items-center space-x-4">
              <div class="text-sm text-gray-500">
                {{ client.phone }}
              </div>
              <div class="flex-shrink-0">
                <router-link 
                  :to="`/clients/${client.id}/edit`"
                  class="text-blue-600 hover:text-blue-900 text-sm font-medium"
                >
                  Edit
                </router-link>
              </div>
            </div>
          </div>
        </li>
      </ul>
      
      <div v-else class="px-4 py-5 sm:p-6">
        <div class="text-center">
          <p class="text-gray-500">No clients found.</p>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import { ref, onMounted } from 'vue'
import api from '../../services/api'

export default {
  name: 'ClientListView',
  setup() {
    const clients = ref([])
    const loading = ref(false)
    const error = ref(null)
    
    const fetchClients = async () => {
      try {
        loading.value = true
        error.value = null
        
        const response = await api.get('/clients')
        clients.value = response.data.data || []
      } catch (err) {
        error.value = err.response?.data?.message || 'Failed to load clients'
      } finally {
        loading.value = false
      }
    }
    
    onMounted(() => {
      fetchClients()
    })
    
    return {
      clients,
      loading,
      error
    }
  }
}
</script>