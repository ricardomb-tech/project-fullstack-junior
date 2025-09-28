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
      <div class="px-4 py-5 sm:p-6">
        <p class="text-gray-500">Invoice management coming soon...</p>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'InvoiceListView'
}
</script>