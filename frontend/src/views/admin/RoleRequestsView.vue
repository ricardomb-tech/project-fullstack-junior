<template>
  <div>
    <!-- Header -->
    <div class="md:flex md:items-center md:justify-between mb-8">
      <div class="flex-1 min-w-0">
        <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:text-3xl sm:truncate">
          Solicitudes de Roles
        </h2>
        <p class="mt-1 text-sm text-gray-500">
          Revisa y aprueba las solicitudes de cambio de rol de los usuarios
        </p>
      </div>
    </div>

    <RoleRequests />
  </div>
</template>

<script>
import RoleRequests from '@/components/admin/RoleRequests.vue'

export default {
  name: 'AdminRoleRequestsView',
  components: {
    RoleRequests
  }
}
</script>