<template>
  <div class="register-container">
    <div class="row justify-content-center">
      <div class="col-md-8 col-lg-6">
        <div class="card shadow">
          <div class="card-body p-4">
            <div class="text-center mb-4">
              <i class="bi bi-person-plus-fill display-4 text-primary"></i>
              <h2 class="mt-2">Create Account</h2>
              <p class="text-muted">Join our billing system</p>
            </div>
            
            <form @submit.prevent="handleRegister">
              <div class="row">
                <div class="col-md-6 mb-3">
                  <label for="name" class="form-label">Full Name</label>
                  <input
                    type="text"
                    class="form-control"
                    :class="{ 'is-invalid': errors.name }"
                    id="name"
                    v-model="form.name"
                    required
                  >
                  <div class="invalid-feedback" v-if="errors.name">
                    {{ errors.name }}
                  </div>
                </div>
                
                <div class="col-md-6 mb-3">
                  <label for="email" class="form-label">Email address</label>
                  <input
                    type="email"
                    class="form-control"
                    :class="{ 'is-invalid': errors.email }"
                    id="email"
                    v-model="form.email"
                    required
                  >
                  <div class="invalid-feedback" v-if="errors.email">
                    {{ errors.email }}
                  </div>
                </div>
              </div>
              
              <div class="row">
                <div class="col-md-6 mb-3">
                  <label for="password" class="form-label">Password</label>
                  <input
                    type="password"
                    class="form-control"
                    :class="{ 'is-invalid': errors.password }"
                    id="password"
                    v-model="form.password"
                    required
                  >
                  <div class="invalid-feedback" v-if="errors.password">
                    {{ errors.password }}
                  </div>
                </div>
                
                <div class="col-md-6 mb-3">
                  <label for="password_confirmation" class="form-label">Confirm Password</label>
                  <input
                    type="password"
                    class="form-control"
                    :class="{ 'is-invalid': errors.password_confirmation }"
                    id="password_confirmation"
                    v-model="form.password_confirmation"
                    required
                  >
                  <div class="invalid-feedback" v-if="errors.password_confirmation">
                    {{ errors.password_confirmation }}
                  </div>
                </div>
              </div>
              
              <div class="alert alert-danger" v-if="authError" role="alert">
                <i class="bi bi-exclamation-triangle me-2"></i>
                {{ authError }}
              </div>
              
              <button
                type="submit"
                class="btn btn-primary w-100 mb-3"
                :disabled="loading"
              >
                <span v-if="loading" class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                Create Account
              </button>
            </form>
            
            <div class="text-center">
              <p class="mb-0">
                Already have an account?
                <router-link to="/login" class="text-decoration-none">
                  Sign in
                </router-link>
              </p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import { ref, computed } from 'vue'
import { useAuthStore } from '../../stores/auth'

export default {
  name: 'Register',
  setup() {
    const authStore = useAuthStore()
    
    const form = ref({
      name: '',
      email: '',
      password: '',
      password_confirmation: ''
    })
    
    const errors = ref({})
    
    const loading = computed(() => authStore.loading)
    const authError = computed(() => authStore.error)
    
    const validateForm = () => {
      errors.value = {}
      
      if (!form.value.name) {
        errors.value.name = 'Name is required'
      }
      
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
      
      if (!form.value.password_confirmation) {
        errors.value.password_confirmation = 'Password confirmation is required'
      } else if (form.value.password !== form.value.password_confirmation) {
        errors.value.password_confirmation = 'Passwords do not match'
      }
      
      return Object.keys(errors.value).length === 0
    }
    
    const handleRegister = async () => {
      if (!validateForm()) return
      
      try {
        await authStore.register(form.value)
      } catch (error) {
        console.error('Registration failed:', error)
      }
    }
    
    return {
      form,
      errors,
      loading,
      authError,
      handleRegister
    }
  }
}
</script>

<style scoped>
.register-container {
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
  .register-container {
    padding: 1rem;
  }
}
</style>