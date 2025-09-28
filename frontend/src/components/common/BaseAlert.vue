<template>
  <Transition
    enter-active-class="transition duration-300 ease-out"
    enter-from-class="opacity-0 translate-y-2 sm:translate-y-0 sm:translate-x-2"
    enter-to-class="opacity-100 translate-y-0 sm:translate-x-0"
    leave-active-class="transition duration-200 ease-in"
    leave-from-class="opacity-100 translate-y-0 sm:translate-x-0"
    leave-to-class="opacity-0 translate-y-2 sm:translate-y-0 sm:translate-x-2"
  >
    <div
      v-if="visible"
      :class="[
        'rounded-lg p-4 shadow-lg border',
        alertClasses,
        containerClass
      ]"
      role="alert"
    >
      <div class="flex">
        <!-- Icon -->
        <div class="flex-shrink-0">
          <i :class="[iconClasses, iconSize]"></i>
        </div>

        <!-- Content -->
        <div class="ml-3 flex-1">
          <!-- Title -->
          <h3 v-if="title" :class="titleClasses">
            {{ title }}
          </h3>

          <!-- Message -->
          <div :class="messageClasses">
            <p v-if="typeof message === 'string'">{{ message }}</p>
            <div v-else v-html="message"></div>
          </div>

          <!-- Actions -->
          <div v-if="$slots.actions || showDefaultActions" class="mt-4">
            <slot name="actions">
              <div v-if="showDefaultActions" class="flex space-x-3">
                <button
                  v-if="confirmText"
                  @click="handleConfirm"
                  :class="confirmButtonClasses"
                >
                  {{ confirmText }}
                </button>
                <button
                  v-if="dismissText"
                  @click="handleDismiss"
                  :class="dismissButtonClasses"
                >
                  {{ dismissText }}
                </button>
              </div>
            </slot>
          </div>
        </div>

        <!-- Close Button -->
        <div v-if="dismissible" class="ml-auto pl-3">
          <button
            @click="handleClose"
            :class="closeButtonClasses"
            type="button"
          >
            <span class="sr-only">Cerrar</span>
            <i class="bi bi-x-lg"></i>
          </button>
        </div>
      </div>
    </div>
  </Transition>
</template>

<script>
import { ref, computed, onMounted, onUnmounted } from 'vue'

export default {
  name: 'BaseAlert',
  props: {
    type: {
      type: String,
      default: 'info',
      validator: (value) => ['success', 'error', 'warning', 'info'].includes(value)
    },
    title: String,
    message: [String, Object],
    icon: String,
    dismissible: {
      type: Boolean,
      default: true
    },
    autoClose: {
      type: Boolean,
      default: false
    },
    duration: {
      type: Number,
      default: 5000
    },
    persistent: {
      type: Boolean,
      default: false
    },
    
    // Actions
    confirmText: String,
    dismissText: String,
    
    // Styling
    containerClass: String,
    iconSize: {
      type: String,
      default: 'text-lg'
    }
  },
  
  emits: ['close', 'confirm', 'dismiss'],
  
  setup(props, { emit }) {
    const visible = ref(true)
    let autoCloseTimer = null
    
    const alertClasses = computed(() => {
      const classes = {
        success: 'bg-green-50 border-green-200 text-green-800',
        error: 'bg-red-50 border-red-200 text-red-800',
        warning: 'bg-yellow-50 border-yellow-200 text-yellow-800',
        info: 'bg-blue-50 border-blue-200 text-blue-800'
      }
      return classes[props.type] || classes.info
    })
    
    const iconClasses = computed(() => {
      if (props.icon) return props.icon
      
      const icons = {
        success: 'bi bi-check-circle-fill text-green-400',
        error: 'bi bi-exclamation-triangle-fill text-red-400',
        warning: 'bi bi-exclamation-triangle-fill text-yellow-400',
        info: 'bi bi-info-circle-fill text-blue-400'
      }
      return icons[props.type] || icons.info
    })
    
    const titleClasses = computed(() => {
      const classes = {
        success: 'text-green-800 font-medium text-sm',
        error: 'text-red-800 font-medium text-sm',
        warning: 'text-yellow-800 font-medium text-sm',
        info: 'text-blue-800 font-medium text-sm'
      }
      return classes[props.type] || classes.info
    })
    
    const messageClasses = computed(() => {
      const baseClass = 'text-sm'
      const titleSpacing = props.title ? 'mt-1' : ''
      
      const classes = {
        success: `${baseClass} text-green-700 ${titleSpacing}`,
        error: `${baseClass} text-red-700 ${titleSpacing}`,
        warning: `${baseClass} text-yellow-700 ${titleSpacing}`,
        info: `${baseClass} text-blue-700 ${titleSpacing}`
      }
      return classes[props.type] || classes.info
    })
    
    const closeButtonClasses = computed(() => {
      const classes = {
        success: 'text-green-400 hover:text-green-600 focus:text-green-600',
        error: 'text-red-400 hover:text-red-600 focus:text-red-600',
        warning: 'text-yellow-400 hover:text-yellow-600 focus:text-yellow-600',
        info: 'text-blue-400 hover:text-blue-600 focus:text-blue-600'
      }
      return `${classes[props.type] || classes.info} focus:outline-none transition-colors duration-200`
    })
    
    const confirmButtonClasses = computed(() => {
      const classes = {
        success: 'text-green-800 bg-green-100 hover:bg-green-200 focus:ring-green-600',
        error: 'text-red-800 bg-red-100 hover:bg-red-200 focus:ring-red-600',
        warning: 'text-yellow-800 bg-yellow-100 hover:bg-yellow-200 focus:ring-yellow-600',
        info: 'text-blue-800 bg-blue-100 hover:bg-blue-200 focus:ring-blue-600'
      }
      return `${classes[props.type] || classes.info} px-3 py-2 rounded-md text-sm font-medium focus:outline-none focus:ring-2 focus:ring-offset-2 transition-colors duration-200`
    })
    
    const dismissButtonClasses = computed(() => {
      return 'text-gray-600 bg-white hover:bg-gray-50 focus:ring-gray-600 border border-gray-300 px-3 py-2 rounded-md text-sm font-medium focus:outline-none focus:ring-2 focus:ring-offset-2 transition-colors duration-200'
    })
    
    const showDefaultActions = computed(() => {
      return props.confirmText || props.dismissText
    })
    
    const handleClose = () => {
      visible.value = false
      emit('close')
    }
    
    const handleConfirm = () => {
      emit('confirm')
      if (!props.persistent) {
        handleClose()
      }
    }
    
    const handleDismiss = () => {
      emit('dismiss')
      if (!props.persistent) {
        handleClose()
      }
    }
    
    const startAutoClose = () => {
      if (props.autoClose && props.duration > 0) {
        autoCloseTimer = setTimeout(() => {
          handleClose()
        }, props.duration)
      }
    }
    
    const stopAutoClose = () => {
      if (autoCloseTimer) {
        clearTimeout(autoCloseTimer)
        autoCloseTimer = null
      }
    }
    
    onMounted(() => {
      startAutoClose()
    })
    
    onUnmounted(() => {
      stopAutoClose()
    })
    
    return {
      visible,
      alertClasses,
      iconClasses,
      titleClasses,
      messageClasses,
      closeButtonClasses,
      confirmButtonClasses,
      dismissButtonClasses,
      showDefaultActions,
      handleClose,
      handleConfirm,
      handleDismiss
    }
  }
}
</script>