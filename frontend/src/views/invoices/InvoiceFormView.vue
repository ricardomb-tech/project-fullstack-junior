<template>
  <div class="px-4 py-6">
    <h1 class="text-2xl font-bold text-gray-900 mb-6">{{ isEdit ? 'Edit Invoice' : 'Create Invoice' }}</h1>
    
    <div class="bg-white shadow sm:rounded-lg">
      <div class="px-4 py-5 sm:p-6">
        <p class="text-gray-500">Invoice form coming soon...</p>
      </div>
    </div>
  </div>
</template>

<script>
import { computed } from 'vue'
import { useRoute } from 'vue-router'

export default {
  name: 'InvoiceFormView',
  setup() {
    const route = useRoute()
    const isEdit = computed(() => !!route.params.id)
    
    return {
      isEdit
    }
  }
}
</script>