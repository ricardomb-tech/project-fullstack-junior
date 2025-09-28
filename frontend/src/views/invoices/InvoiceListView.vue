<template>
  <div class="px-4 py-6">
    <div class="mb-6 flex justify-between items-center">
      <h1 class="text-2xl font-bold text-gray-900">Invoices</h1>
      <router-link 
        to="/invoices/create" 
        class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700"
      >
        Create Invoice
      </router-link>
    </div>
    
    <div class="bg-white shadow overflow-hidden sm:rounded-md">
      <div v-if="loading" class="px-4 py-5 sm:p-6">
        <div class="text-center">
          <div class="spinner-border" role="status">
            <span class="sr-only">Loading...</span>
          </div>
          <p class="mt-2 text-gray-500">Loading invoices...</p>
        </div>
      </div>
      
      <div v-else-if="error" class="px-4 py-5 sm:p-6">
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
          {{ error }}
        </div>
      </div>
      
      <ul v-else-if="invoices.length > 0" class="divide-y divide-gray-200">
        <li v-for="invoice in invoices" :key="invoice.id" class="px-4 py-4 hover:bg-gray-50">
          <div class="flex items-center justify-between">
            <div class="flex items-center">
              <div class="flex-shrink-0">
                <div class="h-10 w-10 rounded-full bg-blue-100 flex items-center justify-center">
                  <span class="text-blue-600 font-medium text-sm">{{ invoice.invoice_number }}</span>
                </div>
              </div>
              <div class="ml-4">
                <div class="text-sm font-medium text-gray-900">
                  {{ invoice.client_name }}
                </div>
                <div class="text-sm text-gray-500">
                  Invoice #{{ invoice.invoice_number }} • Due: {{ formatDate(invoice.due_date) }}
                </div>
              </div>
            </div>
            <div class="flex items-center space-x-4">
              <div class="text-right">
                <div class="text-sm font-medium text-gray-900">
                  ${{ invoice.total_amount.toFixed(2) }}
                </div>
                <div class="text-sm">
                  <span :class="getStatusClass(invoice.status)" class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium">
                    {{ invoice.status.charAt(0).toUpperCase() + invoice.status.slice(1) }}
                  </span>
                </div>
              </div>
              <div class="flex-shrink-0">
                <router-link 
                  :to="`/invoices/${invoice.id}`"
                  class="text-blue-600 hover:text-blue-900 text-sm font-medium"
                >
                  View
                </router-link>
              </div>
            </div>
          </div>
        </li>
      </ul>
      
      <div v-else class="px-4 py-5 sm:p-6">
        <div class="text-center">
          <p class="text-gray-500">No invoices found.</p>
          <router-link 
            to="/invoices/create" 
            class="mt-4 inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700"
          >
            Create Your First Invoice
          </router-link>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import { ref, onMounted } from 'vue'
import api from '../../services/api'

export default {
  name: 'InvoiceListView',
  setup() {
    const invoices = ref([])
    const loading = ref(false)
    const error = ref(null)
    
    const fetchInvoices = async () => {
      try {
        loading.value = true
        error.value = null
        
        const response = await api.get('/invoices')
        invoices.value = response.data.data || []
      } catch (err) {
        error.value = err.response?.data?.message || 'Failed to load invoices'
      } finally {
        loading.value = false
      }
    }
    
    const formatDate = (dateString) => {
      return new Date(dateString).toLocaleDateString()
    }
    
    const getStatusClass = (status) => {
      switch (status) {
        case 'paid':
          return 'bg-green-100 text-green-800'
        case 'pending':
          return 'bg-yellow-100 text-yellow-800'
        case 'overdue':
          return 'bg-red-100 text-red-800'
        default:
          return 'bg-gray-100 text-gray-800'
      }
    }
    
    onMounted(() => {
      fetchInvoices()
    })
    
    return {
      invoices,
      loading,
      error,
      formatDate,
      getStatusClass
    }
  }
}
</script>