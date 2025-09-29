import { useToast } from '../composables/useToast'

// Helper function to safely show toasts
export const showToast = {
  success: (message, duration = 4000) => {
    try {
      const { success } = useToast()
      return success(message, duration)
    } catch (error) {
      // Fallback to console if toast system isn't available
      console.log('SUCCESS:', message)
    }
  },
  
  error: (message, duration = 6000) => {
    try {
      const { error } = useToast()
      return error(message, duration)
    } catch (err) {
      // Fallback to console if toast system isn't available
      console.error('ERROR:', message)
    }
  },
  
  warning: (message, duration = 5000) => {
    try {
      const { warning } = useToast()
      return warning(message, duration)
    } catch (error) {
      // Fallback to console if toast system isn't available
      console.warn('WARNING:', message)
    }
  },
  
  info: (message, duration = 4000) => {
    try {
      const { info } = useToast()
      return info(message, duration)
    } catch (error) {
      // Fallback to console if toast system isn't available
      console.info('INFO:', message)
    }
  }
}