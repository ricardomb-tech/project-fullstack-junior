<template>
  <div class="px-4 py-6">
    <div class="mb-6">
      <h1 class="text-2xl font-bold text-gray-900">{{ isEdit ? 'Edit Invoice' : 'Create Invoice' }}</h1>
      <p class="mt-1 text-sm text-gray-600">{{ isEdit ? 'Update invoice details' : 'Create a new invoice for your client' }}</p>
    </div>
    
    <div class="bg-white shadow sm:rounded-lg">
      <form @submit.prevent="handleSubmit" class="space-y-8 divide-y divide-gray-200">
        <div class="space-y-8 divide-y divide-gray-200 sm:space-y-5">
          <div class="px-4 py-5 sm:p-6">
            <div class="grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-6">
              
              <!-- Invoice Number -->
              <div class="sm:col-span-3">
                <label for="invoice_number" class="block text-sm font-medium text-gray-700">
                  Invoice Number
                </label>
                <div class="mt-1">
                  <input
                    type="text"
                    id="invoice_number"
                    v-model="form.invoice_number"
                    class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 rounded-md"
                    placeholder="INV-001"
                    required
                  />
                </div>
              </div>

              <!-- Client Selection -->
              <div class="sm:col-span-3">
                <label for="client_id" class="block text-sm font-medium text-gray-700">
                  Client
                </label>
                <div class="mt-1">
                  <select
                    id="client_id"
                    v-model="form.client_id"
                    class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 rounded-md"
                    required
                  >
                    <option value="">Select a client</option>
                    <option value="1">John Doe</option>
                    <option value="2">Jane Smith</option>
                  </select>
                </div>
              </div>

              <!-- Description -->
              <div class="sm:col-span-6">
                <label for="description" class="block text-sm font-medium text-gray-700">
                  Description
                </label>
                <div class="mt-1">
                  <textarea
                    id="description"
                    v-model="form.description"
                    rows="3"
                    class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 rounded-md"
                    placeholder="Brief description of services or products"
                  ></textarea>
                </div>
              </div>

              <!-- Issue Date -->
              <div class="sm:col-span-3">
                <label for="issue_date" class="block text-sm font-medium text-gray-700">
                  Issue Date
                </label>
                <div class="mt-1">
                  <input
                    type="date"
                    id="issue_date"
                    v-model="form.issue_date"
                    class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 rounded-md"
                    required
                  />
                </div>
              </div>

              <!-- Due Date -->
              <div class="sm:col-span-3">
                <label for="due_date" class="block text-sm font-medium text-gray-700">
                  Due Date
                </label>
                <div class="mt-1">
                  <input
                    type="date"
                    id="due_date"
                    v-model="form.due_date"
                    class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 rounded-md"
                    required
                  />
                </div>
              </div>

              <!-- Status -->
              <div class="sm:col-span-3">
                <label for="status" class="block text-sm font-medium text-gray-700">
                  Status
                </label>
                <div class="mt-1">
                  <select
                    id="status"
                    v-model="form.status"
                    class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 rounded-md"
                    required
                  >
                    <option value="pending">Pending</option>
                    <option value="paid">Paid</option>
                    <option value="overdue">Overdue</option>
                  </select>
                </div>
              </div>

              <!-- Total Amount -->
              <div class="sm:col-span-3">
                <label for="total_amount" class="block text-sm font-medium text-gray-700">
                  Total Amount ($)
                </label>
                <div class="mt-1">
                  <input
                    type="number"
                    step="0.01"
                    id="total_amount"
                    v-model="form.total_amount"
                    class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 rounded-md"
                    placeholder="0.00"
                    required
                  />
                </div>
              </div>

            </div>
          </div>

          <!-- Invoice Items Section -->
          <div class="px-4 py-5 sm:p-6">
            <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Invoice Items</h3>
            
            <div class="space-y-4">
              <div v-for="(item, index) in form.items" :key="index" class="flex items-end space-x-4 p-4 border border-gray-200 rounded-md">
                <div class="flex-1">
                  <label class="block text-sm font-medium text-gray-700">Item Name</label>
                  <input
                    type="text"
                    v-model="item.name"
                    class="mt-1 shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 rounded-md"
                    placeholder="Service or product name"
                  />
                </div>
                <div class="w-24">
                  <label class="block text-sm font-medium text-gray-700">Quantity</label>
                  <input
                    type="number"
                    v-model="item.quantity"
                    class="mt-1 shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 rounded-md"
                    placeholder="1"
                    min="1"
                  />
                </div>
                <div class="w-24">
                  <label class="block text-sm font-medium text-gray-700">Tax Rate (%)</label>
                  <input
                    type="number"
                    step="0.01"
                    v-model="item.tax_rate"
                    class="mt-1 shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 rounded-md"
                    placeholder="19"
                  />
                </div>
                <div class="flex-shrink-0">
                  <button
                    type="button"
                    @click="removeItem(index)"
                    class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-red-700 bg-red-100 hover:bg-red-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500"
                  >
                    Remove
                  </button>
                </div>
              </div>
              
              <button
                type="button"
                @click="addItem"
                class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
              >
                Add Item
              </button>
            </div>
          </div>
        </div>

        <!-- Form Actions -->
        <div class="px-4 py-3 bg-gray-50 text-right sm:px-6">
          <div class="space-x-3">
            <router-link
              to="/invoices"
              class="bg-white py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
            >
              Cancel
            </router-link>
            <button
              type="submit"
              :disabled="loading"
              class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 disabled:opacity-50"
            >
              {{ loading ? 'Saving...' : (isEdit ? 'Update Invoice' : 'Create Invoice') }}
            </button>
          </div>
        </div>
      </form>
    </div>
  </div>
</template>

<script>
import { ref, computed, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'

export default {
  name: 'InvoiceFormView',
  setup() {
    const route = useRoute()
    const router = useRouter()
    const isEdit = computed(() => !!route.params.id)
    const loading = ref(false)
    
    const form = ref({
      invoice_number: '',
      client_id: '',
      description: '',
      issue_date: new Date().toISOString().split('T')[0],
      due_date: new Date(Date.now() + 30 * 24 * 60 * 60 * 1000).toISOString().split('T')[0], // 30 days from now
      status: 'pending',
      total_amount: 0,
      items: [
        {
          name: '',
          quantity: 1,
          tax_rate: 19
        }
      ]
    })
    
    const addItem = () => {
      form.value.items.push({
        name: '',
        quantity: 1,
        tax_rate: 19
      })
    }
    
    const removeItem = (index) => {
      if (form.value.items.length > 1) {
        form.value.items.splice(index, 1)
      }
    }
    
    const handleSubmit = async () => {
      try {
        loading.value = true
        
        // Simulate API call
        await new Promise(resolve => setTimeout(resolve, 1000))
        
        // Success message would go here
        router.push('/invoices')
      } catch (error) {
        console.error('Error saving invoice:', error)
      } finally {
        loading.value = false
      }
    }
    
    onMounted(() => {
      if (isEdit.value) {
        // In a real app, we'd load the invoice data here
        form.value.invoice_number = 'INV-' + route.params.id.padStart(3, '0')
      }
    })
    
    return {
      form,
      isEdit,
      loading,
      addItem,
      removeItem,
      handleSubmit
    }
  }
}
</script>