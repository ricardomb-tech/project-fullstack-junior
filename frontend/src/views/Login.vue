<template>
  <div class="login-container">
    <div class="row justify-content-center">
      <div class="col-md-6 col-lg-4">
        <div class="card shadow">
          <div class="card-body p-4">
            <div class="text-center mb-4">
              <i class="bi bi-receipt-cutoff display-4 text-primary"></i>
              <h2 class="mt-2">Billing System</h2>
              <p class="text-muted">Sign in to your account</p>
            </div>
            
            <form @submit.prevent="handleLogin">
              <div class="mb-3">
                <label for="email" class="form-label">Email address</label>
                <input
                  type="email"
                  class="form-control"
                  :class="{ 'is-invalid': errors.email }"
                  id="email"
                  v-model="form.email"
                  required
                  autocomplete="email"
                >
                <div class="invalid-feedback" v-if="errors.email">
                  {{ errors.email }}
                </div>
              </div>
              
              <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input
                  type="password"
                  class="form-control"
                  :class="{ 'is-invalid': errors.password }"
                  id="password"
                  v-model="form.password"
                  required
                  autocomplete="current-password"
                >
                <div class="invalid-feedback" v-if="errors.password">
                  {{ errors.password }}
                </div>
              </div>
              
              <div class="alert alert-danger" v-if="authError" role="alert">
                <i class="bi bi-exclamation-triangle me-2"></i>
                {{ authError }}
              </div>
              
              <button
                type="submit"
                class="btn btn-primary w-100"
                :disabled="loading"
              >
                <span v-if="loading" class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                Sign In
              </button>
            </form>
            
            <div class="text-center mt-3">
              <p class="mb-0">
                Don't have an account?
                <router-link to="/register" class="text-decoration-none">
                  Create one
                </router-link>
              </p>
            </div>
          </div>
        </div>
        
        <!-- Demo credentials -->
        <div class="card mt-3">
          <div class="card-body">
            <h6 class="card-title">Demo Credentials</h6>
            <div class="row">
              <div class="col-6">
                <small class="text-muted">Admin:</small><br>
                <small>admin@example.com</small><br>
                <small>password</small>
              </div>
              <div class="col-6">
                <small class="text-muted">User:</small><br>
                <small>user@example.com</small><br>
                <small>password</small>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import { ref, computed } from 'vue'
import { useAuthStore } from '../stores/auth'

export default {
  name: 'Login',
  setup() {
    const authStore = useAuthStore()
    
    const form = ref({
      email: '',
      password: ''
    })
    
    const errors = ref({})
    
    const loading = computed(() => authStore.loading)
    const authError = computed(() => authStore.error)
    
    const validateForm = () => {
      errors.value = {}
      
      if (!form.value.email) {
        errors.value.email = 'Email is required'
      } else if (!/\S+@\S+\.\S+/.test(form.value.email)) {
        errors.value.email = 'Email is invalid'
      }
      
      if (!form.value.password) {
        errors.value.password = 'Password is required'
      } else if (form.value.password.length < 6) {
        errors.value.password = 'Password must be at least 6 characters'
      }
      
      return Object.keys(errors.value).length === 0
    }
    
    const handleLogin = async () => {
      if (!validateForm()) return
      
      try {
        await authStore.login(form.value)
      } catch (error) {
        // Error is handled by the store
        console.error('Login failed:', error)
      }
    }
    
    return {
      form,
      errors,
      loading,
      authError,
      handleLogin
    }
  }
}
</script>

<style scoped>
.login-container {
  min-height: 100vh;
  display: flex;
  align-items: center;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  padding: 2rem 0;
}

.card {
  border: none;
  border-radius: 1rem;
}

.display-4 {
  font-size: 3rem;
}

@media (max-width: 576px) {
  .login-container {
    padding: 1rem;
  }
}
</style>