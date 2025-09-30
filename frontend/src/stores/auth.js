import { defineStore } from 'pinia'
import { authService } from '../services/authService'
import { showToast } from '../utils/toast'
import router from '../router'

export const useAuthStore = defineStore('auth', {
  state: () => ({
    user: authService.getStoredUser(),
    token: authService.getStoredToken(),
    loading: false,
    error: null
  }),

  getters: {
    isAuthenticated: (state) => !!state.token,
    isAdmin: (state) => state.user?.role === 'admin' || state.user?.roles?.includes('admin') || state.user?.roles?.includes('super-admin'),
    userName: (state) => state.user?.name || '',
    userEmail: (state) => state.user?.email || '',
    userRole: (state) => state.user?.role || 'user',
    userRoles: (state) => state.user?.roles || [],
    userPermissions: (state) => state.user?.permissions || [],
    hasPermission: (state) => (permission) => {
      return state.user?.permissions?.includes(permission) || state.user?.role === 'admin'
    },
    hasRole: (state) => (role) => {
      return state.user?.roles?.includes(role) || state.user?.role === role
    }
  },

  actions: {
    async login(credentials) {
      try {
        this.loading = true;
        this.error = null;

        const response = await authService.login(credentials);

        if (response && response.data && response.data.token && response.data.user) {
          this.token = response.data.token;
          this.user = response.data.user;
          showToast.success(`¡Bienvenido, ${this.user.name}!`);
          // Redirección según rol principal o roles asignados
          const roles = this.user.roles || [];
          let route = '/dashboard';
          if (this.user.role === 'admin' || roles.includes('admin')) {
            route = '/admin/dashboard';
          } else if (this.user.role === 'employee' || roles.includes('employee')) {
            route = '/employee/dashboard';
          } else if (this.user.role === 'accountant' || roles.includes('accountant')) {
            route = '/accountant/dashboard';
          } else if (this.user.role === 'customer' || roles.includes('customer')) {
            route = '/customer/dashboard';
          }
          router.push(route);
          return response;
        } else {
          const inactiveMsg = response?.message || 'Error al iniciar sesión';
          this.error = inactiveMsg;
          showToast.error(inactiveMsg);
          throw new Error(inactiveMsg);
        }
      } catch (error) {
        if (error.response && error.response.status === 403) {
          const inactiveMsg = error.response.data?.message || 'Su cuenta está inactiva. Contacte al administrador.';
          this.error = inactiveMsg;
          showToast.error(inactiveMsg);
        } else if (error.response && error.response.data && error.response.data.message) {
          this.error = error.response.data.message;
          showToast.error(this.error);
        } else {
          this.error = error.message || 'Error al iniciar sesión';
          showToast.error(this.error);
        }
        throw error;
      } finally {
        this.loading = false;
      }
    },

    async register(userData) {
      try {
        this.loading = true
        this.error = null

        const response = await authService.register(userData)

        // No guardar token ni usuario, solo mostrar mensaje y redirigir al login
        showToast.success('¡Registro exitoso! Debe esperar la aprobación del administrador para poder ingresar.')
        router.push('/login')

        return response
      } catch (error) {
        this.error = error.message || 'Error al registrar usuario'
        showToast.error(this.error)
        throw error
      } finally {
        this.loading = false
      }
    },

    async logout() {
      try {
        this.loading = true
        await authService.logout()
      } catch (error) {
        console.error('Logout error:', error)
      } finally {
        this.token = null
        this.user = null
        this.loading = false
        
        showToast.info('Sesión cerrada correctamente')
        router.push('/login')
      }
    },

    async fetchUser() {
      try {
        if (!this.token) return
        
        const response = await authService.getCurrentUser()
        this.user = response.data
        
        return response.data
      } catch (error) {
        console.error('Fetch user error:', error)
        this.logout()
      }
    },

    async refreshToken() {
      try {
        const response = await authService.refreshToken()
        this.token = response.data.token
        return response
      } catch (error) {
        console.error('Refresh token error:', error)
        this.logout()
        throw error
      }
    },

    initializeAuth() {
      if (this.token && !this.user) {
        this.fetchUser()
      }
    },

    clearError() {
      this.error = null
    },

    // Role-based access methods
    hasRole(role) {
      return this.user?.role === role
    },

    canAccess(requiredRole) {
      if (!this.user || !requiredRole) return false
      
      // Admin has access to everything
      if (this.user.role === 'admin') return true
      
      // Exact role match
      if (this.user.role === requiredRole) return true
      
      // Special cases: employees can access some customer views for support
      if (requiredRole === 'customer' && this.user.role === 'employee') return true
      
      return false
    },

    getUserDashboardRoute() {
      if (!this.user) return '/login'
      
      switch (this.user.role) {
        case 'admin':
          return '/admin/dashboard'
        case 'employee':
          return '/employee/dashboard'
        case 'customer':
          return '/customer/dashboard'
        case 'accountant':
          return '/accountant/dashboard'
        default:
          return '/dashboard'
      }
    }
  }
})