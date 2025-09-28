<template>
  <Teleport to="body">
    <Transition
      enter-active-class="transition duration-300 ease-out"
      enter-from-class="opacity-0"
      enter-to-class="opacity-100"
      leave-active-class="transition duration-200 ease-in"
      leave-from-class="opacity-100"
      leave-to-class="opacity-0"
    >
      <div
        v-if="isOpen"
        class="fixed inset-0 z-50 overflow-y-auto"
        @click="handleBackdropClick"
      >
        <!-- Backdrop -->
        <div class="fixed inset-0 bg-black bg-opacity-50 transition-opacity"></div>
        
        <!-- Modal Container -->
        <div class="flex min-h-full items-center justify-center p-4">
          <Transition
            enter-active-class="transition duration-300 ease-out"
            enter-from-class="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
            enter-to-class="opacity-100 translate-y-0 sm:scale-100"
            leave-active-class="transition duration-200 ease-in"
            leave-from-class="opacity-100 translate-y-0 sm:scale-100"
            leave-to-class="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
          >
            <div
              v-if="isOpen"
              :class="[
                'relative transform overflow-hidden rounded-lg bg-white shadow-xl transition-all',
                sizeClasses
              ]"
              @click.stop
            >
              <!-- Header -->
              <div v-if="title || $slots.header" class="px-4 py-5 sm:px-6 border-b border-gray-200">
                <div class="flex items-center justify-between">
                  <div>
                    <slot name="header">
                      <h3 class="text-lg leading-6 font-medium text-gray-900">
                        {{ title }}
                      </h3>
                      <p v-if="subtitle" class="mt-1 text-sm text-gray-500">
                        {{ subtitle }}
                      </p>
                    </slot>
                  </div>
                  <button
                    v-if="closable"
                    @click="close"
                    class="text-gray-400 hover:text-gray-600 focus:outline-none focus:text-gray-600 transition-colors duration-200"
                  >
                    <i class="bi bi-x-lg text-xl"></i>
                  </button>
                </div>
              </div>

              <!-- Body -->
              <div :class="bodyClass">
                <slot></slot>
              </div>

              <!-- Footer -->
              <div v-if="$slots.footer" class="px-4 py-3 sm:px-6 border-t border-gray-200 bg-gray-50">
                <slot name="footer"></slot>
              </div>

              <!-- Default Actions -->
              <div
                v-else-if="showDefaultActions"
                class="px-4 py-3 sm:px-6 border-t border-gray-200 bg-gray-50 flex justify-end space-x-3"
              >
                <button
                  v-if="showCancelButton"
                  @click="cancel"
                  :disabled="loading"
                  class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 disabled:opacity-50 disabled:cursor-not-allowed"
                >
                  {{ cancelText }}
                </button>
                <button
                  v-if="showConfirmButton"
                  @click="confirm"
                  :disabled="loading"
                  :class="[
                    'px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white focus:outline-none focus:ring-2 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed',
                    confirmButtonClass
                  ]"
                >
                  <span v-if="loading" class="inline-block w-4 h-4 border-2 border-white border-t-transparent rounded-full animate-spin mr-2"></span>
                  {{ confirmText }}
                </button>
              </div>
            </div>
          </Transition>
        </div>
      </div>
    </Transition>
  </Teleport>
</template>

<script>
import { computed, watch, nextTick } from 'vue'

export default {
  name: 'BaseModal',
  props: {
    modelValue: {
      type: Boolean,
      default: false
    },
    title: String,
    subtitle: String,
    size: {
      type: String,
      default: 'md',
      validator: (value) => ['xs', 'sm', 'md', 'lg', 'xl', '2xl', 'full'].includes(value)
    },
    closable: {
      type: Boolean,
      default: true
    },
    closeOnBackdrop: {
      type: Boolean,
      default: true
    },
    bodyClass: {
      type: String,
      default: 'px-4 py-5 sm:p-6'
    },
    
    // Default actions
    showDefaultActions: {
      type: Boolean,
      default: false
    },
    showCancelButton: {
      type: Boolean,
      default: true
    },
    showConfirmButton: {
      type: Boolean,
      default: true
    },
    cancelText: {
      type: String,
      default: 'Cancelar'
    },
    confirmText: {
      type: String,
      default: 'Confirmar'
    },
    confirmType: {
      type: String,
      default: 'primary',
      validator: (value) => ['primary', 'danger', 'success', 'warning'].includes(value)
    },
    loading: {
      type: Boolean,
      default: false
    }
  },
  
  emits: ['update:modelValue', 'close', 'cancel', 'confirm', 'backdrop-click'],
  
  setup(props, { emit }) {
    const isOpen = computed({
      get: () => props.modelValue,
      set: (value) => emit('update:modelValue', value)
    })
    
    const sizeClasses = computed(() => {
      const sizes = {
        xs: 'w-full max-w-xs',
        sm: 'w-full max-w-sm',
        md: 'w-full max-w-md',
        lg: 'w-full max-w-lg',
        xl: 'w-full max-w-xl',
        '2xl': 'w-full max-w-2xl',
        full: 'w-full max-w-7xl'
      }
      return sizes[props.size] || sizes.md
    })
    
    const confirmButtonClass = computed(() => {
      const classes = {
        primary: 'bg-blue-600 hover:bg-blue-700 focus:ring-blue-500',
        danger: 'bg-red-600 hover:bg-red-700 focus:ring-red-500',
        success: 'bg-green-600 hover:bg-green-700 focus:ring-green-500',
        warning: 'bg-yellow-600 hover:bg-yellow-700 focus:ring-yellow-500'
      }
      return classes[props.confirmType] || classes.primary
    })
    
    const close = () => {
      isOpen.value = false
      emit('close')
    }
    
    const cancel = () => {
      emit('cancel')
      if (!props.loading) {
        close()
      }
    }
    
    const confirm = () => {
      emit('confirm')
      // Don't auto-close on confirm, let parent handle it
    }
    
    const handleBackdropClick = () => {
      emit('backdrop-click')
      if (props.closeOnBackdrop && props.closable && !props.loading) {
        close()
      }
    }
    
    // Handle escape key
    const handleEscape = (event) => {
      if (event.key === 'Escape' && isOpen.value && props.closable && !props.loading) {
        close()
      }
    }
    
    watch(isOpen, (newVal) => {
      if (newVal) {
        nextTick(() => {
          document.addEventListener('keydown', handleEscape)
          document.body.style.overflow = 'hidden'
        })
      } else {
        document.removeEventListener('keydown', handleEscape)
        document.body.style.overflow = ''
      }
    }, { immediate: true })
    
    return {
      isOpen,
      sizeClasses,
      confirmButtonClass,
      close,
      cancel,
      confirm,
      handleBackdropClick
    }
  }
}
</script>