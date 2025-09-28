<template>
  <div class="user-form">
    <h1 class="h3 mb-4">{{ isEdit ? 'Edit' : 'Create' }} User</h1>
    
    <div class="card">
      <div class="card-body">
        <div class="text-center py-5">
          <i class="bi bi-person-plus-fill display-1 text-muted"></i>
          <h3 class="mt-3">User Form</h3>
          <p class="text-muted">This view will contain the form for creating and editing users.</p>
          <p class="text-info">Implementation in progress...</p>
          
          <router-link to="/users" class="btn btn-secondary mt-3">
            <i class="bi bi-arrow-left me-2"></i>
            Back to Users
          </router-link>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import { computed } from 'vue'
import { useRoute } from 'vue-router'

export default {
  name: 'UserForm',
  setup() {
    const route = useRoute()
    const isEdit = computed(() => !!route.params.id)
    
    return {
      isEdit
    }
  }
}
</script>