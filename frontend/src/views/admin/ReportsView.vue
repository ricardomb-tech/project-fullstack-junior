<template>
  <div>
    <!-- Header -->
    <div class="md:flex md:items-center md:justify-between mb-8">
      <div class="flex-1 min-w-0">
        <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:text-3xl sm:truncate">
          Reportes del Sistema
        </h2>
        <p class="mt-1 text-sm text-gray-500">
          Genera y descarga reportes de usuarios, facturas e ingresos
        </p>
      </div>
    </div>

    <Reports />
  </div>
</template>

<script>
import Reports from '@/components/admin/Reports.vue'

export default {
  name: 'AdminReportsView',
  components: {
    Reports
  }
}
</script>