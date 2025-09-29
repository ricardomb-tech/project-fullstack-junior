import { ref, computed } from 'vue'

export const useLoading = (initialState = false) => {
  const isLoading = ref(initialState)
  
  const startLoading = () => {
    isLoading.value = true
  }
  
  const stopLoading = () => {
    isLoading.value = false
  }
  
  const withLoading = async (asyncFunction) => {
    try {
      startLoading()
      const result = await asyncFunction()
      return result
    } finally {
      stopLoading()
    }
  }
  
  return {
    isLoading: computed(() => isLoading.value),
    startLoading,
    stopLoading,
    withLoading
  }
}