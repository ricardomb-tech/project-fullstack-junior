import { defineStore } from 'pinia'
import { ref, watch } from 'vue'

export const useThemeStore = defineStore('theme', () => {
  // Estado reactivo del tema
  const isDark = ref(false)
  
  // Inicializar el tema desde localStorage o preferencia del sistema
  const initTheme = () => {
    const savedTheme = localStorage.getItem('theme')
    if (savedTheme) {
      isDark.value = savedTheme === 'dark'
    } else {
      // Si no hay tema guardado, usar la preferencia del sistema
      isDark.value = window.matchMedia('(prefers-color-scheme: dark)').matches
    }
    applyTheme()
  }
  
  // Aplicar el tema al DOM
  const applyTheme = () => {
    if (isDark.value) {
      document.documentElement.classList.add('dark')
    } else {
      document.documentElement.classList.remove('dark')
    }
  }
  
  // Cambiar el tema
  const toggleTheme = () => {
    isDark.value = !isDark.value
  }
  
  // Establecer un tema específico
  const setTheme = (theme) => {
    isDark.value = theme === 'dark'
  }
  
  // Getter para obtener el tema actual como string
  const currentTheme = () => {
    return isDark.value ? 'dark' : 'light'
  }
  
  // Watcher para guardar en localStorage y aplicar cambios
  watch(isDark, (newValue) => {
    localStorage.setItem('theme', newValue ? 'dark' : 'light')
    applyTheme()
  })
  
  // Escuchar cambios en la preferencia del sistema
  const setupSystemThemeListener = () => {
    const mediaQuery = window.matchMedia('(prefers-color-scheme: dark)')
    mediaQuery.addEventListener('change', (e) => {
      // Solo cambiar si no hay tema guardado por el usuario
      if (!localStorage.getItem('theme')) {
        isDark.value = e.matches
      }
    })
  }
  
  return {
    isDark,
    initTheme,
    toggleTheme,
    setTheme,
    currentTheme,
    setupSystemThemeListener
  }
})