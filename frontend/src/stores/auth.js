import { defineStore } from 'pinia'
import { authService } from '../services/authService'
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
    isAdmin: (state) => state.user?.role === 'admin',
    userName: (state) => state.user?.name || '',
    userEmail: (state) => state.user?.email || '',
    userRole: (state) => state.user?.role || 'user'
  },

  actions: {
    async login(credentials) {
      try {
        this.loading = true
        this.error = null
        
        const response = await authService.login(credentials)
        
        this.token = response.data.token
        this.user = response.data.user
        
        router.push('/dashboard')
        
        return response
      } catch (error) {
        this.error = error.message || 'Error al iniciar sesión'
        throw error
      } finally {
        this.loading = false
      }
    },

    async register(userData) {
      try {
        this.loading = true
        this.error = null
        
        const response = await authService.register(userData)
        
        this.token = response.data.token
        this.user = response.data.user
        
        router.push('/dashboard')
        
        return response
      } catch (error) {
        this.error = error.message || 'Error al registrar usuario'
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
    }
  }
})