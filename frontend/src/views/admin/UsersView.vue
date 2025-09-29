<template>
  <div>
    <!-- Header -->
    <div class="md:flex md:items-center md:justify-between mb-8">
      <div class="flex-1 min-w-0">
        <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:text-3xl sm:truncate">
          Gestión de Usuarios
        </h2>
        <p class="mt-1 text-sm text-gray-500">
          Administra usuarios, roles y permisos del sistema
        </p>
      </div>
    </div>

    <UserManagement />
  </div>
</template>

<script>
import UserManagement from '@/components/admin/UserManagement.vue'

export default {
  name: 'AdminUsersView',
  components: {
    UserManagement
  }
}
</script>