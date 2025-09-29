<template>
  <div class="p-6">
    <div class="flex items-center justify-between mb-6">
      <h3 class="text-lg font-medium text-gray-900">Configuración del Sistema</h3>
      <button
        @click="loadSystemConfig"
        :disabled="loading"
        class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 disabled:opacity-50"
      >
        <i class="bi bi-arrow-clockwise mr-2" :class="{ 'animate-spin': loading }"></i>
        Actualizar
      </button>
    </div>

    <!-- Loading State -->
    <div v-if="loading" class="flex justify-center py-8">
      <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-500"></div>
    </div>

    <!-- Configuration Form -->
    <div v-else class="space-y-8">
      <!-- System Information -->
      <div class="bg-white shadow rounded-lg">
        <div class="px-6 py-4 border-b border-gray-200">
          <h4 class="text-lg font-medium text-gray-900">Información del Sistema</h4>
          <p class="text-sm text-gray-600">Detalles generales del sistema de facturación</p>
        </div>
        <div class="p-6">
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Nombre de la Aplicación</label>
              <input
                v-model="config.app_name"
                type="text"
                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                readonly
              />
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Versión</label>
              <input
                v-model="config.app_version"
                type="text"
                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm bg-gray-50"
                readonly
              />
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Zona Horaria</label>
              <input
                v-model="config.timezone"
                type="text"
                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm bg-gray-50"
                readonly
              />
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Estado del Sistema</label>
              <div class="flex items-center">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                  <i class="bi bi-check-circle mr-2"></i>
                  Operativo
                </span>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- System Settings -->
      <div class="bg-white shadow rounded-lg">
        <div class="px-6 py-4 border-b border-gray-200">
          <h4 class="text-lg font-medium text-gray-900">Configuraciones Generales</h4>
          <p class="text-sm text-gray-600">Ajusta el comportamiento del sistema</p>
        </div>
        <div class="p-6">
          <div class="space-y-6">
            <!-- Maintenance Mode -->
            <div class="flex items-center justify-between py-4 border-b border-gray-200">
              <div>
                <h5 class="text-sm font-medium text-gray-900">Modo de Mantenimiento</h5>
                <p class="text-sm text-gray-500">Desactiva temporalmente el acceso al sistema para todos los usuarios</p>
              </div>
              <div class="flex items-center">
                <button
                  @click="toggleSetting('maintenance_mode')"
                  :class="[
                    config.maintenance_mode ? 'bg-red-600' : 'bg-gray-200',
                    'relative inline-flex flex-shrink-0 h-6 w-11 border-2 border-transparent rounded-full cursor-pointer transition-colors ease-in-out duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500'
                  ]"
                >
                  <span
                    :class="[
                      config.maintenance_mode ? 'translate-x-5' : 'translate-x-0',
                      'pointer-events-none inline-block h-5 w-5 rounded-full bg-white shadow transform ring-0 transition ease-in-out duration-200'
                    ]"
                  ></span>
                </button>
                <span class="ml-3 text-sm">
                  <span :class="config.maintenance_mode ? 'text-red-600 font-medium' : 'text-gray-500'">
                    {{ config.maintenance_mode ? 'Activado' : 'Desactivado' }}
                  </span>
                </span>
              </div>
            </div>

            <!-- Registration Enabled -->
            <div class="flex items-center justify-between py-4 border-b border-gray-200">
              <div>
                <h5 class="text-sm font-medium text-gray-900">Registro de Usuarios</h5>
                <p class="text-sm text-gray-500">Permite que nuevos usuarios se registren en el sistema</p>
              </div>
              <div class="flex items-center">
                <button
                  @click="toggleSetting('registration_enabled')"
                  :class="[
                    config.registration_enabled ? 'bg-blue-600' : 'bg-gray-200',
                    'relative inline-flex flex-shrink-0 h-6 w-11 border-2 border-transparent rounded-full cursor-pointer transition-colors ease-in-out duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500'
                  ]"
                >
                  <span
                    :class="[
                      config.registration_enabled ? 'translate-x-5' : 'translate-x-0',
                      'pointer-events-none inline-block h-5 w-5 rounded-full bg-white shadow transform ring-0 transition ease-in-out duration-200'
                    ]"
                  ></span>
                </button>
                <span class="ml-3 text-sm">
                  <span :class="config.registration_enabled ? 'text-blue-600 font-medium' : 'text-gray-500'">
                    {{ config.registration_enabled ? 'Habilitado' : 'Deshabilitado' }}
                  </span>
                </span>
              </div>
            </div>

            <!-- Email Notifications -->
            <div class="flex items-center justify-between py-4">
              <div>
                <h5 class="text-sm font-medium text-gray-900">Notificaciones por Email</h5>
                <p class="text-sm text-gray-500">Envía notificaciones automáticas por correo electrónico</p>
              </div>
              <div class="flex items-center">
                <button
                  @click="toggleSetting('email_notifications')"
                  :class="[
                    config.email_notifications ? 'bg-green-600' : 'bg-gray-200',
                    'relative inline-flex flex-shrink-0 h-6 w-11 border-2 border-transparent rounded-full cursor-pointer transition-colors ease-in-out duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500'
                  ]"
                >
                  <span
                    :class="[
                      config.email_notifications ? 'translate-x-5' : 'translate-x-0',
                      'pointer-events-none inline-block h-5 w-5 rounded-full bg-white shadow transform ring-0 transition ease-in-out duration-200'
                    ]"
                  ></span>
                </button>
                <span class="ml-3 text-sm">
                  <span :class="config.email_notifications ? 'text-green-600 font-medium' : 'text-gray-500'">
                    {{ config.email_notifications ? 'Habilitado' : 'Deshabilitado' }}
                  </span>
                </span>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- System Statistics -->
      <div class="bg-white shadow rounded-lg">
        <div class="px-6 py-4 border-b border-gray-200">
          <h4 class="text-lg font-medium text-gray-900">Estadísticas del Sistema</h4>
          <p class="text-sm text-gray-600">Información sobre el uso del sistema</p>
        </div>
        <div class="p-6">
          <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            <div class="text-center">
              <div class="text-2xl font-bold text-blue-600">{{ systemStats.uptime || '99.9%' }}</div>
              <div class="text-sm text-gray-500">Tiempo de Actividad</div>
            </div>
            <div class="text-center">
              <div class="text-2xl font-bold text-green-600">{{ systemStats.database_size || '150MB' }}</div>
              <div class="text-sm text-gray-500">Tamaño de Base de Datos</div>
            </div>
            <div class="text-center">
              <div class="text-2xl font-bold text-purple-600">{{ systemStats.storage_used || '2.1GB' }}</div>
              <div class="text-sm text-gray-500">Almacenamiento Usado</div>
            </div>
            <div class="text-center">
              <div class="text-2xl font-bold text-orange-600">{{ systemStats.backups || '7' }}</div>
              <div class="text-sm text-gray-500">Respaldos Disponibles</div>
            </div>
          </div>
        </div>
      </div>

      <!-- Security Settings -->
      <div class="bg-white shadow rounded-lg">
        <div class="px-6 py-4 border-b border-gray-200">
          <h4 class="text-lg font-medium text-gray-900">Configuración de Seguridad</h4>
          <p class="text-sm text-gray-600">Ajustes relacionados con la seguridad del sistema</p>
        </div>
        <div class="p-6">
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">
                Tiempo de Sesión (minutos)
              </label>
              <input
                v-model="securityConfig.session_timeout"
                type="number"
                min="15"
                max="1440"
                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
              />
              <p class="text-xs text-gray-500 mt-1">Tiempo antes de cerrar sesión automáticamente</p>
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">
                Intentos de Login Máximos
              </label>
              <input
                v-model="securityConfig.max_login_attempts"
                type="number"
                min="3"
                max="10"
                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
              />
              <p class="text-xs text-gray-500 mt-1">Intentos antes de bloquear temporalmente</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Save Button -->
      <div class="flex justify-end">
        <button
          @click="saveConfiguration"
          :disabled="saving"
          class="inline-flex items-center px-6 py-3 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 disabled:opacity-50"
        >
          <i class="bi bi-check-circle mr-2" :class="{ 'animate-spin': saving }"></i>
          {{ saving ? 'Guardando...' : 'Guardar Configuración' }}
        </button>
      </div>
    </div>
  </div>
</template>

<script>
import { ref, onMounted } from 'vue'
import api from '@/services/api'

export default {
  name: 'SystemSettings',
  setup() {
    const loading = ref(false)
    const saving = ref(false)
    
    const config = ref({
      app_name: 'Sistema de Facturación',
      app_version: '1.0.0',
      timezone: 'America/Bogota',
      maintenance_mode: false,
      registration_enabled: true,
      email_notifications: true
    })
    
    const systemStats = ref({
      uptime: '99.9%',
      database_size: '150MB',
      storage_used: '2.1GB',
      backups: '7'
    })
    
    const securityConfig = ref({
      session_timeout: 120,
      max_login_attempts: 5
    })
    
    const loadSystemConfig = async () => {
      loading.value = true
      try {
        const response = await api.get('/admin/system-config')
        if (response.data.success) {
          Object.assign(config.value, response.data.data)
        }
      } catch (error) {
        console.error('Error loading system config:', error)
      } finally {
        loading.value = false
      }
    }
    
    const toggleSetting = async (setting) => {
      const oldValue = config.value[setting]
      config.value[setting] = !config.value[setting]
      
      try {
        const response = await api.put('/admin/system-config', {
          [setting]: config.value[setting]
        })
        
        if (!response.data.success) {
          // Revert on error
          config.value[setting] = oldValue
          showNotification('Error al actualizar configuración', 'error')
        } else {
          showNotification('Configuración actualizada', 'success')
        }
      } catch (error) {
        // Revert on error
        config.value[setting] = oldValue
        console.error('Error updating setting:', error)
        showNotification('Error al actualizar configuración', 'error')
      }
    }
    
    const saveConfiguration = async () => {
      saving.value = true
      try {
        const configToSave = {
          ...config.value,
          ...securityConfig.value
        }
        
        const response = await api.put('/admin/system-config', configToSave)
        
        if (response.data.success) {
          showNotification('Configuración guardada exitosamente', 'success')
        } else {
          showNotification('Error al guardar configuración', 'error')
        }
      } catch (error) {
        console.error('Error saving configuration:', error)
        showNotification('Error al guardar configuración', 'error')
      } finally {
        saving.value = false
      }
    }
    
    const showNotification = (message, type) => {
      // TODO: Implement notification system
      console.log(`${type}: ${message}`)
    }
    
    onMounted(() => {
      loadSystemConfig()
    })
    
    return {
      loading,
      saving,
      config,
      systemStats,
      securityConfig,
      loadSystemConfig,
      toggleSetting,
      saveConfiguration
    }
  }
}
</script>

<style scoped>
/* Estilos adicionales si son necesarios */
</style>