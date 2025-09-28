<template>
  <form @submit.prevent="handleSubmit" :class="formClass">
    <!-- Form Header -->
    <div v-if="title || $slots.header" class="mb-6">
      <slot name="header">
        <h2 class="text-lg font-medium text-gray-900">{{ title }}</h2>
        <p v-if="subtitle" class="mt-1 text-sm text-gray-600">{{ subtitle }}</p>
      </slot>
    </div>

    <!-- Global Error -->
    <div v-if="globalError" class="mb-6 bg-red-50 border border-red-200 rounded-lg p-3">
      <div class="flex">
        <i class="bi bi-exclamation-triangle text-red-400 mr-2"></i>
        <span class="text-sm text-red-800">{{ globalError }}</span>
      </div>
    </div>

    <!-- Form Fields -->
    <div :class="fieldsClass">
      <slot :errors="errors" :loading="loading"></slot>
    </div>

    <!-- Form Actions -->
    <div v-if="showActions" :class="actionsClass">
      <slot name="actions" :loading="loading" :submit="handleSubmit" :reset="handleReset">
        <div class="flex justify-end space-x-3">
          <button
            v-if="showCancelButton"
            type="button"
            @click="handleCancel"
            :disabled="loading"
            class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 disabled:opacity-50 disabled:cursor-not-allowed"
          >
            {{ cancelText }}
          </button>
          <button
            v-if="showResetButton"
            type="button"
            @click="handleReset"
            :disabled="loading"
            class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 disabled:opacity-50 disabled:cursor-not-allowed"
          >
            {{ resetText }}
          </button>
          <button
            type="submit"
            :disabled="loading || !isValid"
            :class="[
              'px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white focus:outline-none focus:ring-2 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed',
              submitButtonClass
            ]"
          >
            <span v-if="loading" class="inline-block w-4 h-4 border-2 border-white border-t-transparent rounded-full animate-spin mr-2"></span>
            {{ submitText }}
          </button>
        </div>
      </slot>
    </div>
  </form>
</template>

<script>
import { computed } from 'vue'

export default {
  name: 'BaseForm',
  props: {
    // Form configuration
    title: String,
    subtitle: String,
    
    // Form state
    loading: {
      type: Boolean,
      default: false
    },
    errors: {
      type: Object,
      default: () => ({})
    },
    globalError: String,
    
    // Validation
    isValid: {
      type: Boolean,
      default: true
    },
    
    // Styling
    formClass: {
      type: String,
      default: 'bg-white shadow rounded-lg px-4 py-5 sm:p-6'
    },
    fieldsClass: {
      type: String,
      default: 'grid grid-cols-1 gap-6'
    },
    actionsClass: {
      type: String,
      default: 'mt-6 pt-6 border-t border-gray-200'
    },
    
    // Actions
    showActions: {
      type: Boolean,
      default: true
    },
    showCancelButton: {
      type: Boolean,
      default: false
    },
    showResetButton: {
      type: Boolean,
      default: false
    },
    
    // Button texts
    submitText: {
      type: String,
      default: 'Guardar'
    },
    cancelText: {
      type: String,
      default: 'Cancelar'
    },
    resetText: {
      type: String,
      default: 'Restablecer'
    },
    
    // Button styling
    submitButtonType: {
      type: String,
      default: 'primary',
      validator: (value) => ['primary', 'danger', 'success', 'warning'].includes(value)
    }
  },
  
  emits: ['submit', 'cancel', 'reset'],
  
  setup(props, { emit }) {
    const submitButtonClass = computed(() => {
      const classes = {
        primary: 'bg-blue-600 hover:bg-blue-700 focus:ring-blue-500',
        danger: 'bg-red-600 hover:bg-red-700 focus:ring-red-500',
        success: 'bg-green-600 hover:bg-green-700 focus:ring-green-500',
        warning: 'bg-yellow-600 hover:bg-yellow-700 focus:ring-yellow-500'
      }
      return classes[props.submitButtonType] || classes.primary
    })
    
    const handleSubmit = () => {
      if (!props.loading && props.isValid) {
        emit('submit')
      }
    }
    
    const handleCancel = () => {
      emit('cancel')
    }
    
    const handleReset = () => {
      emit('reset')
    }
    
    return {
      submitButtonClass,
      handleSubmit,
      handleCancel,
      handleReset
    }
  }
}
</script>