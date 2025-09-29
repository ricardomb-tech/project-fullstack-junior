<template>
  <div class="min-h-screen bg-gray-50">
    <!-- Role-based Navigation -->
    <RoleBasedNavigation />

    <!-- Main Content -->
    <main class="main-content">
      <router-view />
    </main>
  </div>
</template>

<script>
import RoleBasedNavigation from './RoleBasedNavigation.vue'

export default {
  name: 'AppLayout',
  components: {
    RoleBasedNavigation
  }
}
</script>

<style scoped>
.main-content {
  padding-top: 2rem;
  padding-bottom: 2rem;
}

@media (min-width: 640px) {
  .main-content {
    padding-left: 1.5rem;
    padding-right: 1.5rem;
  }
}

@media (min-width: 1024px) {
  .main-content {
    padding-left: 2rem;
    padding-right: 2rem;
  }
}
</style>