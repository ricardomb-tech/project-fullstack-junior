import { createApp } from 'vue'
import { createPinia } from 'pinia'
import router from './router'
import App from './App.vue'
import { useThemeStore } from './stores/theme'

// VeeValidate configuration
import { defineRule, configure } from 'vee-validate'
import { required, email, min, confirmed, alpha_spaces, numeric, min_value, max_value } from '@vee-validate/rules'
import { localize, setLocale } from '@vee-validate/i18n'

// API configuration
import './services/api'

// Tailwind CSS
import './assets/css/tailwind.css'

// Bootstrap Icons (keeping for icons)
import 'bootstrap-icons/font/bootstrap-icons.css'

// Custom styles
import './assets/css/main.css'

// Configure VeeValidate rules
defineRule('required', required)
defineRule('email', email)
defineRule('min', min)
defineRule('confirmed', confirmed)
defineRule('alpha_spaces', alpha_spaces)
defineRule('numeric', numeric)
defineRule('min_value', min_value)
defineRule('max_value', max_value)

// Custom rules
defineRule('strong_password', (value) => {
  if (!value || !value.length) {
    return true // Let required rule handle empty values
  }

  // At least 8 characters, one uppercase, one lowercase, one number
  const strongRegex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/
  if (!strongRegex.test(value)) {
    return 'La contraseña debe tener al menos 8 caracteres, una mayúscula, una minúscula y un número'
  }
  return true
})

defineRule('phone', (value) => {
  if (!value || !value.length) {
    return true
  }
  
  // Colombian phone format: +57 3XX XXX XXXX or 3XX XXX XXXX
  const phoneRegex = /^(\+57\s?)?[3][0-9]{2}\s?[0-9]{3}\s?[0-9]{4}$/
  if (!phoneRegex.test(value.replace(/\s/g, ''))) {
    return 'Ingrese un número de teléfono válido (ej: 300 123 4567)'
  }
  return true
})

defineRule('nit', (value) => {
  if (!value || !value.length) {
    return true
  }
  
  // Colombian NIT format: XXXXXXXXX-X
  const nitRegex = /^[0-9]{8,10}-[0-9kK]$/
  if (!nitRegex.test(value)) {
    return 'Ingrese un NIT válido (ej: 123456789-1)'
  }
  return true
})

// Configure VeeValidate
configure({
  generateMessage: localize({
    es: {
      messages: {
        required: 'Este campo es obligatorio',
        email: 'Debe ser un email válido',
        min: 'Debe tener al menos {length} caracteres',
        confirmed: 'Las contraseñas no coinciden',
        alpha_spaces: 'Solo se permiten letras y espacios',
        numeric: 'Solo se permiten números',
        min_value: 'El valor mínimo es {min}',
        max_value: 'El valor máximo es {max}',
      },
    },
  }),
  validateOnBlur: true,
  validateOnChange: true,
  validateOnInput: false,
  validateOnModelUpdate: true,
})

// Set Spanish as default locale
setLocale('es')

const app = createApp(App)
const pinia = createPinia()

app.use(pinia)
app.use(router)

app.mount('#app')

// Inicializar el tema después de montar la app
const themeStore = useThemeStore()
themeStore.initTheme()
themeStore.setupSystemThemeListener()