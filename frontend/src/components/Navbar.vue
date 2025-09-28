<template>
  <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container-fluid">
      <router-link class="navbar-brand" to="/dashboard">
        <i class="bi bi-receipt-cutoff me-2"></i>
        Billing System
      </router-link>
      
      <button 
        class="navbar-toggler" 
        type="button" 
        data-bs-toggle="collapse" 
        data-bs-target="#navbarNav"
        aria-controls="navbarNav" 
        aria-expanded="false" 
        aria-label="Toggle navigation"
      >
        <span class="navbar-toggler-icon"></span>
      </button>
      
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav me-auto">
          <li class="nav-item">
            <router-link class="nav-link" to="/dashboard" active-class="active">
              <i class="bi bi-speedometer2 me-1"></i>
              Dashboard
            </router-link>
          </li>
          <li class="nav-item">
            <router-link class="nav-link" to="/clients" active-class="active">
              <i class="bi bi-people me-1"></i>
              Clients
            </router-link>
          </li>
          <li class="nav-item">
            <router-link class="nav-link" to="/invoices" active-class="active">
              <i class="bi bi-receipt me-1"></i>
              Invoices
            </router-link>
          </li>
          <li class="nav-item" v-if="isAdmin">
            <router-link class="nav-link" to="/users" active-class="active">
              <i class="bi bi-person-gear me-1"></i>
              Users
            </router-link>
          </li>
        </ul>
        
        <ul class="navbar-nav">
          <li class="nav-item dropdown">
            <a 
              class="nav-link dropdown-toggle" 
              href="#" 
              role="button" 
              data-bs-toggle="dropdown"
              aria-expanded="false"
            >
              <i class="bi bi-person-circle me-1"></i>
              {{ userName }}
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
              <li>
                <h6 class="dropdown-header">{{ userEmail }}</h6>
              </li>
              <li><hr class="dropdown-divider"></li>
              <li>
                <a class="dropdown-item" href="#" @click.prevent="logout">
                  <i class="bi bi-box-arrow-right me-2"></i>
                  Logout
                </a>
              </li>
            </ul>
          </li>
        </ul>
      </div>
    </div>
  </nav>
</template>

<script>
import { computed } from 'vue'
import { useAuthStore } from '../stores/auth'

export default {
  name: 'Navbar',
  setup() {
    const authStore = useAuthStore()
    
    const isAdmin = computed(() => authStore.isAdmin)
    const userName = computed(() => authStore.userName)
    const userEmail = computed(() => authStore.userEmail)
    
    const logout = () => {
      authStore.logout()
    }
    
    return {
      isAdmin,
      userName,
      userEmail,
      logout
    }
  }
}
</script>

<style scoped>
.navbar-brand {
  font-weight: 600;
}

.nav-link.active {
  background-color: rgba(255, 255, 255, 0.1);
  border-radius: 0.375rem;
}

.dropdown-header {
  font-size: 0.875rem;
  color: #6c757d;
}
</style>