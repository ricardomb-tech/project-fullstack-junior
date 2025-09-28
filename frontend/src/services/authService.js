import api from './api'

export const authService = {
  // Register new user
  async register(userData) {
    try {
      const response = await api.post('/auth/register', userData)
      return response.data
    } catch (error) {
      throw error.response?.data || { message: 'Error al registrar usuario' }
    }
  },

  // Login user
  async login(credentials) {
    try {
      const response = await api.post('/auth/login', credentials)
      
      if (response.data.data?.token) {
        localStorage.setItem('auth_token', response.data.data.token)
        localStorage.setItem('user', JSON.stringify(response.data.data.user))
      }
      
      return response.data
    } catch (error) {
      throw error.response?.data || { message: 'Error al iniciar sesión' }
    }
  },

  // Logout user
  async logout() {
    try {
      const response = await api.post('/auth/logout')
      localStorage.removeItem('auth_token')
      localStorage.removeItem('user')
      return response.data
    } catch (error) {
      // Clear local storage even if API call fails
      localStorage.removeItem('auth_token')
      localStorage.removeItem('user')
      throw error.response?.data || { message: 'Error al cerrar sesión' }
    }
  },

  // Get current user
  async getCurrentUser() {
    try {
      const response = await api.get('/auth/user')
      return response.data
    } catch (error) {
      throw error.response?.data || { message: 'Error al obtener usuario actual' }
    }
  },

  // Refresh token
  async refreshToken() {
    try {
      const response = await api.post('/auth/refresh')
      
      if (response.data.data?.token) {
        localStorage.setItem('auth_token', response.data.data.token)
      }
      
      return response.data
    } catch (error) {
      throw error.response?.data || { message: 'Error al renovar token' }
    }
  },

  // Check if user is authenticated
  isAuthenticated() {
    return !!localStorage.getItem('auth_token')
  },

  // Get stored user data
  getStoredUser() {
    const userStr = localStorage.getItem('user')
    return userStr ? JSON.parse(userStr) : null
  },

  // Get stored token
  getStoredToken() {
    return localStorage.getItem('auth_token')
  },

  // Update user profile
  async updateProfile(profileData) {
    try {
      const response = await api.put('/profile', profileData)
      
      // Update stored user data
      if (response.data.data?.user) {
        localStorage.setItem('user', JSON.stringify(response.data.data.user))
      }
      
      return response.data
    } catch (error) {
      throw error.response?.data || { message: 'Error al actualizar perfil' }
    }
  },

  // Change password
  async changePassword(passwordData) {
    try {
      const response = await api.put('/profile/password', passwordData)
      return response.data
    } catch (error) {
      throw error.response?.data || { message: 'Error al cambiar contraseña' }
    }
  },

  // Get current user
  getCurrentUser() {
    return this.getStoredUser()
  }
}