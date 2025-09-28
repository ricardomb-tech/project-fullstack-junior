import { createApp } from 'vue'
import { createPinia } from 'pinia'
import router from './router'
import App from './App.vue'

// API configuration
import './services/api'

// Tailwind CSS
import './assets/css/tailwind.css'

// Bootstrap Icons (keeping for icons)
import 'bootstrap-icons/font/bootstrap-icons.css'

// Custom styles
import './assets/css/main.css'

const app = createApp(App)

app.use(createPinia())
app.use(router)

app.mount('#app')