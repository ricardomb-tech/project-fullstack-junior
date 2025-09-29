<template>
  <div class="min-h-screen flex flex-col lg:flex-row bg-gray-50 dark:bg-gray-900 transition-colors duration-200">
    <!-- Logo Section - Left Side -->
    <div class="w-full lg:w-1/2 bg-gradient-to-br from-blue-600 to-indigo-800 dark:from-blue-700 dark:to-indigo-900 flex items-center justify-center p-6 lg:p-12">
      <div class="text-center">
        <div class="flex justify-center">
          <img src="@/assets/img/logo.png" alt="Logo del Sistema" class="w-24 h-24 lg:w-32 lg:h-32 rounded-xl shadow-2xl object-contain bg-white p-3 lg:p-4" />
        </div>
        <h2 class="mt-6 lg:mt-8 text-2xl lg:text-4xl font-bold text-white text-center">
          Sistema de Facturación
        </h2>
        <p class="mt-3 lg:mt-4 text-lg lg:text-xl text-blue-100 text-center">
          Únete y gestiona tus facturas de manera eficiente
        </p>
        <div class="mt-6 lg:mt-8 text-left hidden lg:block">
          <div class="bg-blue-700 bg-opacity-50 rounded-lg p-4">
            <div class="text-blue-100">
              <div class="font-medium mb-3 text-lg">Beneficios del sistema:</div>
              <div class="space-y-2">
                <div class="text-blue-50">• Gestión completa de facturas</div>
                <div class="text-blue-50">• Control de clientes y pagos</div>
                <div class="text-blue-50">• Reportes y estadísticas</div>
                <div class="text-blue-50">• Interfaz intuitiva y moderna</div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Form Section - Right Side -->
    <div class="w-full lg:w-1/2 bg-gradient-to-br from-gray-50 to-gray-100 flex items-center justify-center p-6 lg:p-12">
      <div class="max-w-md w-full space-y-6 lg:space-y-8">
        <!-- Alert Messages -->
        <div v-if="authError" class="bg-red-50 border border-red-200 rounded-md p-4">
          <div class="flex">
            <i class="bi bi-exclamation-circle text-red-400 mr-2"></i>
            <div class="text-sm text-red-800">{{ authError }}</div>
          </div>
        </div>

        <!-- Register Form -->
        <div class="bg-white py-8 px-8 shadow-2xl rounded-2xl border border-gray-200">
          <div class="text-center mb-8">
            <h3 class="text-2xl font-bold text-gray-900">Crear Cuenta</h3>
            <p class="mt-2 text-sm text-gray-600">Completa los datos para registrarte</p>
          </div>

          <Form @submit="handleRegister" v-slot="{ errors: formErrors }">
            <div class="space-y-6">
              <!-- Name and Email Row -->
              <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                  <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="bi bi-person me-2"></i>Nombre Completo
                  </label>
                  <Field
                    name="name"
                    type="text"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-blue-500 focus:border-blue-500 transition duration-300"
                    :class="{ 'border-red-500': formErrors.name }"
                    id="name"
                    placeholder="Ingresa tu nombre completo"
                    rules="required|alpha_spaces"
                    v-model="form.name"
                  />
                  <ErrorMessage name="name" class="mt-1 text-sm text-red-600" />
                </div>

                <div>
                  <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="bi bi-envelope me-2"></i>Correo Electrónico
                  </label>
                  <Field
                    name="email"
                    type="email"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-blue-500 focus:border-blue-500 transition duration-300"
                    :class="{ 'border-red-500': formErrors.email }"
                    id="email"
                    placeholder="ejemplo@correo.com"
                    rules="required|email"
                    v-model="form.email"
                  />
                  <ErrorMessage name="email" class="mt-1 text-sm text-red-600" />
                </div>
              </div>

              <!-- Password and Confirmation Row -->
              <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                  <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="bi bi-lock me-2"></i>Contraseña
                  </label>
                  <Field
                    name="password"
                    type="password"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-blue-500 focus:border-blue-500 transition duration-300"
                    :class="{ 'border-red-500': formErrors.password }"
                    id="password"
                    placeholder="Mínimo 8 caracteres"
                    rules="required|strong_password"
                    v-model="form.password"
                  />
                  <div class="mt-3" v-if="form.password">
                    <div class="password-requirements space-y-1">
                      <div class="text-xs flex items-center">
                        <i :class="passwordChecks.length ? 'bi bi-check-circle-fill text-green-500' : 'bi bi-x-circle-fill text-red-500'" class="me-2"></i>
                        <span :class="passwordChecks.length ? 'text-green-600' : 'text-red-600'">
                          Al menos 8 caracteres
                        </span>
                      </div>
                      <div class="text-xs flex items-center">
                        <i :class="passwordChecks.hasUpper ? 'bi bi-check-circle-fill text-green-500' : 'bi bi-x-circle-fill text-red-500'" class="me-2"></i>
                        <span :class="passwordChecks.hasUpper ? 'text-green-600' : 'text-red-600'">
                          Una letra mayúscula
                        </span>
                      </div>
                      <div class="text-xs flex items-center">
                        <i :class="passwordChecks.hasLower ? 'bi bi-check-circle-fill text-green-500' : 'bi bi-x-circle-fill text-red-500'" class="me-2"></i>
                        <span :class="passwordChecks.hasLower ? 'text-green-600' : 'text-red-600'">
                          Una letra minúscula
                        </span>
                      </div>
                      <div class="text-xs flex items-center">
                        <i :class="passwordChecks.hasNumber ? 'bi bi-check-circle-fill text-green-500' : 'bi bi-x-circle-fill text-red-500'" class="me-2"></i>
                        <span :class="passwordChecks.hasNumber ? 'text-green-600' : 'text-red-600'">
                          Un número
                        </span>
                      </div>
                    </div>
                  </div>
                  <div class="mt-1" v-else>
                    <p class="text-xs text-gray-500">
                      Debe contener: mayúscula, minúscula y número (mínimo 8 caracteres)
                    </p>
                  </div>
                  <ErrorMessage name="password" class="mt-1 text-sm text-red-600" />
                </div>

                <div>
                  <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="bi bi-lock-fill me-2"></i>Confirmar Contraseña
                  </label>
                  <Field
                    name="password_confirmation"
                    type="password"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-blue-500 focus:border-blue-500 transition duration-300"
                    :class="{ 'border-red-500': formErrors.password_confirmation }"
                    id="password_confirmation"
                    placeholder="Repite la contraseña"
                    rules="required|confirmed:@password"
                    v-model="form.password_confirmation"
                  />
                  <ErrorMessage name="password_confirmation" class="mt-1 text-sm text-red-600" />
                </div>
              </div>

              <!-- Additional Information Row -->
              <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                  <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="bi bi-telephone me-2"></i>Teléfono (Opcional)
                  </label>
                  <Field
                    name="phone"
                    type="tel"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-blue-500 focus:border-blue-500 transition duration-300"
                    :class="{ 'border-red-500': formErrors.phone }"
                    id="phone"
                    placeholder="+57 300 123 4567"
                    v-model="form.phone"
                  />
                  <ErrorMessage name="phone" class="mt-1 text-sm text-red-600" />
                </div>

                <div>
                  <label for="role_request" class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="bi bi-person-badge me-2"></i>¿Cuál es tu función en el sistema de facturación?
                  </label>
                  <Field
                    name="role_request"
                    as="select"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 transition duration-300"
                    :class="{ 'border-red-500': formErrors.role_request }"
                    rules="required"
                    v-model="form.role_request"
                  >
                    <option value="">Selecciona tu función principal</option>
                    <option value="customer">🏢 Soy un cliente/empresa (recibo facturas)</option>
                    <option value="employee">👨‍💼 Soy empleado (creo facturas para clientes)</option>
                    <option value="admin">🔑 Soy administrador (requiere aprobación)</option>
                  </Field>
                  <ErrorMessage name="role_request" class="mt-1 text-sm text-red-600" />
                  <p class="mt-1 text-xs text-gray-500">
                    <i class="bi bi-info-circle me-1"></i>
                    Iniciarás como usuario básico. Los roles de empleado y cliente se aprueban automáticamente.
                  </p>
                </div>
              </div>

              <!-- Terms and Conditions -->
              <div class="flex items-start space-x-3">
                <Field
                  name="terms"
                  type="checkbox"
                  class="mt-1 h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
                  :class="{ 'border-red-500': formErrors.terms }"
                  :rules="validateTerms"
                  id="terms"
                  v-model="form.terms"
                  :value="true"
                  :unchecked-value="false"
                />
                <label class="text-sm text-gray-700" for="terms">
                  Acepto los <a href="#" class="text-blue-600 hover:text-blue-500 font-medium">términos y condiciones</a>
                  y la <a href="#" class="text-blue-600 hover:text-blue-500 font-medium">política de privacidad</a>
                </label>
              </div>
              <ErrorMessage name="terms" class="mt-1 text-sm text-red-600" />

              <!-- Error Messages -->
              <div v-if="authError" class="bg-red-50 border border-red-200 rounded-md p-4">
                <div class="flex">
                  <i class="bi bi-exclamation-triangle text-red-400 mr-2"></i>
                  <div class="text-sm text-red-800">{{ authError }}</div>
                </div>
              </div>

              <div v-if="Object.keys(backendErrors).length > 0" class="bg-red-50 border border-red-200 rounded-md p-4">
                <div class="flex">
                  <i class="bi bi-exclamation-triangle text-red-400 mr-2"></i>
                  <div class="text-sm text-red-800">
                    <ul class="list-disc list-inside space-y-1">
                      <li v-for="(messages, field) in backendErrors" :key="field">
                        <strong>{{ getFieldLabel(field) }}:</strong> {{ messages[0] }}
                      </li>
                    </ul>
                  </div>
                </div>
              </div>

              <!-- Submit Button -->
              <div>
                <button
                  type="submit"
                  class="w-full flex justify-center items-center py-3 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 disabled:opacity-50 disabled:cursor-not-allowed transition duration-300"
                  :disabled="loading || !isFormValid"
                >
                  <span v-if="loading" class="animate-spin rounded-full h-4 w-4 border-b-2 border-white mr-2"></span>
                  <i v-else class="bi bi-person-plus me-2"></i>
                  {{ loading ? 'Creando cuenta...' : 'Crear Cuenta' }}
                </button>
              </div>
            </div>
          </Form>

          <!-- Login Link -->
          <div class="mt-6 text-center">
            <p class="text-sm text-gray-600">
              ¿Ya tienes una cuenta?
              <router-link to="/login" class="font-medium text-blue-600 hover:text-blue-500 transition duration-300">
                Inicia sesión aquí
              </router-link>
            </p>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import { ref, computed } from 'vue'
import { Form, Field, ErrorMessage, useForm } from 'vee-validate'
import { useAuthStore } from '@/stores/auth'

export default {
  name: 'Register',
  components: {
    Form,
    Field,
    ErrorMessage
  },
  setup() {
    const authStore = useAuthStore()

    const form = ref({
      name: '',
      email: '',
      password: '',
      password_confirmation: '',
      phone: '',
      role_request: '',
      terms: false
    })

    const backendErrors = ref({})

    const { meta } = useForm()

    const loading = computed(() => authStore.loading)
    const authError = computed(() => authStore.error)
    const isFormValid = computed(() => meta.value.valid)

    const validateTerms = (value) => {
      if (!value || value === false || value === 'false') {
        return 'Debe marcar los términos y condiciones para continuar con el registro'
      }
      return true
    }

    const passwordChecks = computed(() => {
      const password = form.value.password
      return {
        length: password.length >= 8,
        hasUpper: /[A-Z]/.test(password),
        hasLower: /[a-z]/.test(password),
        hasNumber: /\d/.test(password)
      }
    })

    const getFieldLabel = (field) => {
      const labels = {
        name: 'Nombre',
        email: 'Email',
        password: 'Contraseña',
        password_confirmation: 'Confirmación de contraseña',
        phone: 'Teléfono',
        role_request: 'Función en el sistema',
        terms: 'Términos y condiciones'
      }
      return labels[field] || field
    }

    const handleRegister = async (values) => {
      backendErrors.value = {}

      // Ensure terms is properly formatted for backend
      const formData = {
        ...values,
        terms: values.terms === true || values.terms === 'true' ? 1 : 0
      }

      try {
        await authStore.register(formData)
      } catch (error) {
        console.error('Registration failed:', error)

        // Handle backend validation errors
        if (error.errors) {
          backendErrors.value = error.errors
        }
      }
    }

    return {
      form,
      backendErrors,
      loading,
      authError,
      isFormValid,
      passwordChecks,
      getFieldLabel,
      handleRegister,
      validateTerms
    }
  }
}
</script>

<style scoped>
/* Custom transitions for better UX */
.fade-enter-active, .fade-leave-active {
  transition: opacity 0.3s ease;
}

.fade-enter-from, .fade-leave-to {
  opacity: 0;
}

/* Logo hover effect */
img {
  transition: transform 0.3s ease;
}

img:hover {
  transform: scale(1.05);
}

/* Password requirements styling */
.password-requirements {
  transition: all 0.3s ease;
}

/* Responsive adjustments */
@media (max-width: 768px) {
  .grid-cols-1.md\\:grid-cols-2 {
    gap: 1rem;
  }
}
</style>