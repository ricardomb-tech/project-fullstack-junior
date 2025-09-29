import { ref, reactive } from 'vue'

// Global toast state
const toasts = ref([])
let toastId = 0

export const useToast = () => {
  const addToast = (message, type = 'info', duration = 5000) => {
    const id = ++toastId
    const toast = {
      id,
      message,
      type, // success, error, warning, info
      duration,
      visible: true
    }
    
    toasts.value.push(toast)
    
    // Auto remove toast after duration
    if (duration > 0) {
      setTimeout(() => {
        removeToast(id)
      }, duration)
    }
    
    return id
  }
  
  const removeToast = (id) => {
    const index = toasts.value.findIndex(toast => toast.id === id)
    if (index > -1) {
      toasts.value.splice(index, 1)
    }
  }
  
  const clearToasts = () => {
    toasts.value = []
  }
  
  // Convenience methods
  const success = (message, duration = 4000) => addToast(message, 'success', duration)
  const error = (message, duration = 6000) => addToast(message, 'error', duration)
  const warning = (message, duration = 5000) => addToast(message, 'warning', duration)
  const info = (message, duration = 4000) => addToast(message, 'info', duration)
  
  return {
    toasts,
    addToast,
    removeToast,
    clearToasts,
    success,
    error,
    warning,
    info
  }
}

// Global toast functions for use outside of components
export const toast = {
  success: (message, duration = 4000) => {
    const { success } = useToast()
    return success(message, duration)
  },
  error: (message, duration = 6000) => {
    const { error } = useToast()
    return error(message, duration)
  },
  warning: (message, duration = 5000) => {
    const { warning } = useToast()
    return warning(message, duration)
  },
  info: (message, duration = 4000) => {
    const { info } = useToast()
    return info(message, duration)
  }
}