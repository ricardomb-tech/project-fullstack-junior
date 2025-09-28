<template>
  <div class="min-h-screen bg-gray-100">
    <!-- Navigation -->
    <nav class="bg-white shadow-sm border-b">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
          <div class="flex">
            <div class="flex-shrink-0 flex items-center">
              <h1 class="text-xl font-bold text-gray-900">IGM Billing</h1>
            </div>
            <div class="hidden sm:ml-6 sm:flex sm:space-x-8">
              <router-link
                to="/dashboard"
                class="nav-link"
                :class="{ 'nav-link-active': $route.path === '/dashboard' }"
              >
                <i class="bi bi-grid-fill mr-2"></i>
                Dashboard
              </router-link>
              <router-link
                to="/clients"
                class="nav-link"
                :class="{ 'nav-link-active': $route.path.startsWith('/clients') }"
              >
                <i class="bi bi-people-fill mr-2"></i>
                Clientes
              </router-link>
              <router-link
                to="/invoices"
                class="nav-link"
                :class="{ 'nav-link-active': $route.path.startsWith('/invoices') }"
              >
                <i class="bi bi-receipt mr-2"></i>
                Facturas
              </router-link>
            </div>
          </div>
          
          <div class="flex items-center space-x-4">
            <!-- User Menu -->
            <div class="relative" ref="userMenuRef">
              <button
                @click="showUserMenu = !showUserMenu"
                class="flex items-center text-sm rounded-full focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
              >
                <div class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center">
                  <span class="text-white text-sm font-medium">
                    {{ userInitials }}
                  </span>
                </div>
                <i class="bi bi-chevron-down ml-2 text-gray-400"></i>
              </button>
              
              <!-- Dropdown Menu -->
              <div
                v-show="showUserMenu"
                class="origin-top-right absolute right-0 mt-2 w-48 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5 z-50"
              >
                <div class="py-1">
                  <div class="px-4 py-2 text-sm text-gray-700 border-b">
                    <div class="font-medium">{{ user.name }}</div>
                    <div class="text-gray-500">{{ user.email }}</div>
                  </div>
                  <router-link
                    to="/profile"
                    class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100"
                    @click="showUserMenu = false"
                  >
                    <i class="bi bi-person-circle mr-2"></i>
                    Perfil
                  </router-link>
                  <a
                    href="#"
                    class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100"
                  >
                    <i class="bi bi-gear mr-2"></i>
                    Configuración
                  </a>
                  <button
                    @click="handleLogout"
                    class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100"
                  >
                    <i class="bi bi-box-arrow-right mr-2"></i>
                    Cerrar Sesión
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      
      <!-- Mobile menu -->
      <div class="sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
          <router-link
            to="/dashboard"
            class="mobile-nav-link"
            :class="{ 'mobile-nav-link-active': $route.path === '/dashboard' }"
          >
            <i class="bi bi-grid-fill mr-2"></i>
            Dashboard
          </router-link>
          <router-link
            to="/clients"
            class="mobile-nav-link"
            :class="{ 'mobile-nav-link-active': $route.path.startsWith('/clients') }"
          >
            <i class="bi bi-people-fill mr-2"></i>
            Clientes
          </router-link>
          <router-link
            to="/invoices"
            class="mobile-nav-link"
            :class="{ 'mobile-nav-link-active': $route.path.startsWith('/invoices') }"
          >
            <i class="bi bi-receipt mr-2"></i>
            Facturas
          </router-link>
        </div>
      </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
      <router-view />
    </main>
  </div>
</template>

<script>
import { ref, computed, onMounted, onUnmounted } from 'vue'
import { useAuthStore } from '../../stores/auth'

export default {
  name: 'AppLayout',
  setup() {
    const authStore = useAuthStore()
    const showUserMenu = ref(false)
    const userMenuRef = ref(null)
    
    const user = computed(() => authStore.user)
    
    const userInitials = computed(() => {
      if (!user.value?.name) return 'U'
      return user.value.name
        .split(' ')
        .map(n => n[0])
        .join('')
        .toUpperCase()
        .slice(0, 2)
    })
    
    const handleLogout = async () => {
      await authStore.logout()
      showUserMenu.value = false
    }
    
    const handleClickOutside = (event) => {
      if (userMenuRef.value && !userMenuRef.value.contains(event.target)) {
        showUserMenu.value = false
      }
    }
    
    onMounted(() => {
      document.addEventListener('click', handleClickOutside)
    })
    
    onUnmounted(() => {
      document.removeEventListener('click', handleClickOutside)
    })
    
    return {
      user,
      userInitials,
      showUserMenu,
      userMenuRef,
      handleLogout
    }
  }
}
</script>

<style scoped>
.nav-link {
  display: inline-flex;
  align-items: center;
  padding: 0.25rem;
  padding-top: 0.25rem;
  border-bottom: 2px solid transparent;
  font-size: 0.875rem;
  font-weight: 500;
  color: #6b7280;
  transition: colors 0.2s;
}

.nav-link:hover {
  color: #374151;
  border-bottom-color: #d1d5db;
}

.nav-link-active {
  border-bottom-color: #3b82f6;
  color: #111827;
}

.mobile-nav-link {
  display: block;
  padding-left: 0.75rem;
  padding-right: 1rem;
  padding-top: 0.5rem;
  padding-bottom: 0.5rem;
  border-left: 4px solid transparent;
  font-size: 1rem;
  font-weight: 500;
  color: #4b5563;
}

.mobile-nav-link:hover {
  color: #1f2937;
  background-color: #f9fafb;
  border-left-color: #d1d5db;
}

.mobile-nav-link-active {
  background-color: #eff6ff;
  border-left-color: #3b82f6;
  color: #1d4ed8;
}
</style>