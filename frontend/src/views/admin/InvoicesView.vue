<template>
  <div>
    <!-- Header -->
    <div class="md:flex md:items-center md:justify-between mb-8">
      <div class="flex-1 min-w-0">
        <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:text-3xl sm:truncate">
          Gestión de Facturas
        </h2>
        <p class="mt-1 text-sm text-gray-500">
          Administra todas las facturas del sistema
        </p>
      </div>
      <div class="mt-4 flex md:mt-0 md:ml-4">
        <router-link
          to="/employee/invoices/create"
          class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
        >
          <i class="bi bi-plus mr-2"></i>
          Nueva Factura
        </router-link>
      </div>
    </div>

    <!-- TODO: Implementar componente de gestión de facturas -->
    <div class="bg-white shadow rounded-lg p-6">
      <div class="text-center py-12">
        <i class="bi bi-receipt text-4xl text-gray-400 mb-4"></i>
        <h3 class="text-lg font-medium text-gray-900 mb-2">Gestión de Facturas</h3>
        <p class="text-gray-500">La gestión completa de facturas estará disponible próximamente.</p>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'AdminInvoicesView'
}
</script>