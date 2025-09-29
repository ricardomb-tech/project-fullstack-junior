<template>
  <nav class="bg-white shadow-sm border-b border-gray-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex justify-between h-16">
        <!-- Left side navigation -->
        <div class="flex items-center space-x-8">
          <div class="flex items-center">
            <i class="bi bi-house-door text-2xl text-indigo-600 mr-3"></i>
            <h1 class="text-xl font-semibold text-gray-900">
              {{ getDashboardTitle() }}
            </h1>
          </div>
          
          <!-- Navigation Menu -->
          <div class="hidden md:flex items-center space-x-6">
            <template v-for="item in getNavigationItems()" :key="item.path">
              <router-link
                :to="item.path"
                class="flex items-center px-3 py-2 rounded-md text-sm font-medium transition-colors"
                :class="[
                  $route.path === item.path || $route.path.startsWith(item.path + '/')
                    ? 'bg-indigo-100 text-indigo-700'
                    : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50'
                ]"
              >
                <i :class="item.icon" class="mr-2"></i>
                {{ item.name }}
              </router-link>
            </template>
          </div>
        </div>

        <!-- Right side actions -->
        <div class="flex items-center space-x-4">
          <!-- User info -->
          <div class="flex items-center space-x-2">
            <div class="hidden sm:block text-right">
              <p class="text-sm font-medium text-gray-900">{{ user?.name }}</p>
              <p class="text-xs text-gray-500">{{ getRoleDisplayName() }}</p>
            </div>
            <div class="w-8 h-8 bg-indigo-100 rounded-full flex items-center justify-center">
              <i class="bi bi-person text-indigo-600"></i>
            </div>
          </div>

          <!-- Actions dropdown -->
          <div class="relative" ref="dropdown">
            <button
              @click="showDropdown = !showDropdown"
              class="flex items-center p-2 rounded-md text-gray-600 hover:text-gray-900 hover:bg-gray-50"
            >
              <i class="bi bi-three-dots-vertical"></i>
            </button>

            <!-- Dropdown menu -->
            <div
              v-if="showDropdown"
              class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-50 border border-gray-200"
            >
              <router-link
                to="/profile"
                @click="showDropdown = false"
                class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100"
              >
                <i class="bi bi-person-gear mr-2"></i>
                Mi Perfil
              </router-link>
              
              <div class="border-t border-gray-100"></div>
              
              <button
                @click="handleLogout"
                class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50"
              >
                <i class="bi bi-box-arrow-right mr-2"></i>
                Cerrar Sesión
              </button>
            </div>
          </div>

          <!-- Mobile menu button -->
          <div class="md:hidden">
            <button
              @click="showMobileMenu = !showMobileMenu"
              class="p-2 rounded-md text-gray-600 hover:text-gray-900 hover:bg-gray-50"
            >
              <i class="bi bi-list text-xl"></i>
            </button>
          </div>
        </div>
      </div>

      <!-- Mobile menu -->
      <div v-if="showMobileMenu" class="md:hidden border-t border-gray-200 pt-4 pb-3">
        <div class="space-y-1">
          <template v-for="item in getNavigationItems()" :key="item.path">
            <router-link
              :to="item.path"
              @click="showMobileMenu = false"
              class="flex items-center px-3 py-2 rounded-md text-base font-medium transition-colors"
              :class="[
                $route.path === item.path || $route.path.startsWith(item.path + '/')
                  ? 'bg-indigo-100 text-indigo-700'
                  : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50'
              ]"
            >
              <i :class="item.icon" class="mr-3"></i>
              {{ item.name }}
            </router-link>
          </template>
        </div>
      </div>
    </div>
  </nav>
</template>

<script>
import { ref, computed, onMounted, onUnmounted } from 'vue'
import { useAuthStore } from '@/stores/auth'
import { useRouter } from 'vue-router'

export default {
  name: 'RoleBasedNavigation',
  setup() {
    const authStore = useAuthStore()
    const router = useRouter()
    const dropdown = ref(null)
    const showDropdown = ref(false)
    const showMobileMenu = ref(false)
    
    const user = computed(() => authStore.user)
    
    const getDashboardTitle = () => {
      const role = user.value?.role
      switch (role) {
        case 'admin':
          return 'Panel de Administración'
        case 'employee':
          return 'Panel de Empleado'
        case 'customer':
          return 'Portal del Cliente'
        case 'accountant':
          return 'Panel de Contador'
        default:
          return 'Dashboard'
      }
    }
    
    const getRoleDisplayName = () => {
      const role = user.value?.role
      switch (role) {
        case 'admin':
          return 'Administrador'
        case 'employee':
          return 'Empleado'
        case 'customer':
          return 'Cliente'
        case 'accountant':
          return 'Contador'
        default:
          return 'Usuario'
      }
    }
    
    const getNavigationItems = () => {
      const role = user.value?.role
      const baseItems = []
      
      switch (role) {
        case 'admin':
          return [
            { name: 'Dashboard', path: '/admin/dashboard', icon: 'bi bi-speedometer2' },
            { name: 'Usuarios', path: '/admin/users', icon: 'bi bi-people' },
            { name: 'Solicitudes', path: '/admin/role-requests', icon: 'bi bi-clock-history' },
            { name: 'Facturas', path: '/admin/invoices', icon: 'bi bi-receipt' },
            { name: 'Clientes', path: '/admin/clients', icon: 'bi bi-person-rolodex' },
            { name: 'Reportes', path: '/admin/reports', icon: 'bi bi-file-earmark-bar-graph' },
            { name: 'Configuración', path: '/admin/settings', icon: 'bi bi-gear' }
          ]
          
        case 'employee':
          return [
            { name: 'Dashboard', path: '/employee/dashboard', icon: 'bi bi-speedometer2' },
            { name: 'Facturas', path: '/employee/invoices', icon: 'bi bi-receipt' },
            { name: 'Clientes', path: '/employee/clients', icon: 'bi bi-people' },
            { name: 'Crear Factura', path: '/employee/invoices/create', icon: 'bi bi-plus-circle' }
          ]
          
        case 'customer':
          return [
            { name: 'Dashboard', path: '/customer/dashboard', icon: 'bi bi-speedometer2' },
            { name: 'Mis Facturas', path: '/customer/invoices', icon: 'bi bi-receipt' },
            { name: 'Pagos', path: '/customer/payments', icon: 'bi bi-credit-card' },
            { name: 'Historial', path: '/customer/history', icon: 'bi bi-clock-history' }
          ]
          
        case 'accountant':
          return [
            { name: 'Dashboard', path: '/accountant/dashboard', icon: 'bi bi-speedometer2' },
            { name: 'Reportes', path: '/accountant/reports', icon: 'bi bi-graph-up' },
            { name: 'Análisis', path: '/accountant/analysis', icon: 'bi bi-bar-chart' },
            { name: 'Exportar', path: '/accountant/export', icon: 'bi bi-download' }
          ]
          
        default:
          return [
            { name: 'Dashboard', path: '/dashboard', icon: 'bi bi-speedometer2' }
          ]
      }
    }
    
    const handleLogout = async () => {
      showDropdown.value = false
      await authStore.logout()
    }
    
    // Close dropdown when clicking outside
    const handleClickOutside = (event) => {
      if (dropdown.value && !dropdown.value.contains(event.target)) {
        showDropdown.value = false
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
      dropdown,
      showDropdown,
      showMobileMenu,
      getDashboardTitle,
      getRoleDisplayName,
      getNavigationItems,
      handleLogout
    }
  }
}
</script>