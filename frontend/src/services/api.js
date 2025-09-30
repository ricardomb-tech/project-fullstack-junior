import axios from 'axios'

// Create axios instance
const api = axios.create({
  baseURL: import.meta.env.VITE_API_URL,
  headers: {
    'Content-Type': 'application/json',
    'Accept': 'application/json'
  }
})

// Request interceptor to add auth token
api.interceptors.request.use(
  (config) => {
    const token = localStorage.getItem('auth_token')
    if (token) {
      config.headers.Authorization = `Bearer ${token}`
    }
    return config
  },
  (error) => {
    return Promise.reject(error)
  }
)

// Response interceptor to handle errors
api.interceptors.response.use(
  (response) => {
    return response
  },
  (error) => {
    // Handle different HTTP status codes
    if (error.response) {
      const { status, data } = error.response
      
      switch (status) {
        case 401:
          // Token expired or invalid
          localStorage.removeItem('auth_token')
          localStorage.removeItem('user')
          // Mostrar mensaje antes de redirigir
          alert('Tu sesión ha expirado. Por favor inicia sesión nuevamente.')
          if (window.location.pathname !== '/login' && window.location.pathname !== '/register') {
            window.location.href = '/login'
          }
          break
          
        case 403:
          // Forbidden - user doesn't have permission
          console.error('Acceso denegado:', data.message)
          break
          
        case 404:
          // Not found
          console.error('Recurso no encontrado:', data.message)
          break
          
        case 422:
          // Validation errors
          console.error('Errores de validación:', data.errors)
          break
          
        case 500:
          // Server error
          console.error('Error del servidor:', data.message)
          break
          
        default:
          console.error('Error HTTP:', status, data.message)
      }
    } else if (error.request) {
      // Network error
      console.error('Error de conexión - Verifica tu conexión a internet')
    }
    
    return Promise.reject(error)
  }
)

export default api