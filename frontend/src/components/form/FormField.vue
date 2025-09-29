<template>
  <div class="form-field">
    <label 
      v-if="label" 
      :for="name" 
      class="form-label"
      :class="labelClass"
    >
      {{ label }}
      <span v-if="required" class="text-danger">*</span>
    </label>
    
    <div class="input-container" :class="containerClass">
      <!-- Input Field -->
      <Field
        v-if="type !== 'select' && type !== 'textarea'"
        :name="name"
        :type="type"
        :id="name"
        v-model="inputValue"
        :class="inputClasses"
        :placeholder="placeholder"
        :rules="rules"
        :disabled="disabled"
        :autocomplete="autocomplete"
        v-bind="$attrs"
      />
      
      <!-- Textarea -->
      <Field
        v-else-if="type === 'textarea'"
        :name="name"
        as="textarea"
        :id="name"
        v-model="inputValue"
        :class="inputClasses"
        :placeholder="placeholder"
        :rules="rules"
        :disabled="disabled"
        :rows="rows || 3"
        v-bind="$attrs"
      />
      
      <!-- Select -->
      <Field
        v-else-if="type === 'select'"
        :name="name"
        as="select"
        :id="name"
        v-model="inputValue"
        :class="inputClasses"
        :rules="rules"
        :disabled="disabled"
        v-bind="$attrs"
      >
        <option value="" v-if="placeholder">{{ placeholder }}</option>
        <option 
          v-for="option in options" 
          :key="option.value" 
          :value="option.value"
        >
          {{ option.label }}
        </option>
      </Field>
      
      <!-- Append slot for icons, buttons, etc. -->
      <div v-if="$slots.append" class="input-append">
        <slot name="append"></slot>
      </div>
    </div>
    
    <!-- Error Message -->
    <ErrorMessage :name="name" class="form-error" />
    
    <!-- Help Text -->
    <div v-if="helpText" class="form-help" :class="helpClass">
      {{ helpText }}
    </div>
  </div>
</template>

<script>
import { computed } from 'vue'
import { Field, ErrorMessage, useField } from 'vee-validate'

export default {
  name: 'FormField',
  components: {
    Field,
    ErrorMessage
  },
  inheritAttrs: false,
  props: {
    name: {
      type: String,
      required: true
    },
    label: {
      type: String,
      default: ''
    },
    type: {
      type: String,
      default: 'text'
    },
    placeholder: {
      type: String,
      default: ''
    },
    rules: {
      type: String,
      default: ''
    },
    modelValue: {
      type: [String, Number, Boolean],
      default: ''
    },
    required: {
      type: Boolean,
      default: false
    },
    disabled: {
      type: Boolean,
      default: false
    },
    autocomplete: {
      type: String,
      default: ''
    },
    helpText: {
      type: String,
      default: ''
    },
    options: {
      type: Array,
      default: () => []
    },
    rows: {
      type: Number,
      default: 3
    },
    variant: {
      type: String,
      default: 'default', // default, bootstrap, tailwind
      validator: (value) => ['default', 'bootstrap', 'tailwind'].includes(value)
    },
    size: {
      type: String,
      default: 'md',
      validator: (value) => ['sm', 'md', 'lg'].includes(value)
    },
    labelClass: {
      type: String,
      default: ''
    },
    containerClass: {
      type: String,
      default: ''
    },
    helpClass: {
      type: String,
      default: ''
    }
  },
  emits: ['update:modelValue'],
  setup(props, { emit }) {
    const { errorMessage } = useField(props.name)
    
    const inputValue = computed({
      get: () => props.modelValue,
      set: (value) => emit('update:modelValue', value)
    })
    
    const baseInputClasses = computed(() => {
      const classes = []
      
      // Variant-specific classes
      if (props.variant === 'bootstrap') {
        classes.push('form-control')
        if (errorMessage.value) {
          classes.push('is-invalid')
        }
      } else if (props.variant === 'tailwind') {
        classes.push(
          'w-full px-3 py-2 border border-gray-300 rounded-lg',
          'focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent',
          'transition-colors duration-200'
        )
        if (errorMessage.value) {
          classes.push('border-red-300 focus:ring-red-500')
        }
      } else {
        // Default classes
        classes.push('form-control')
        if (errorMessage.value) {
          classes.push('error')
        }
      }
      
      // Size classes
      if (props.variant === 'bootstrap') {
        if (props.size === 'sm') classes.push('form-control-sm')
        if (props.size === 'lg') classes.push('form-control-lg')
      }
      
      // Disabled state
      if (props.disabled) {
        classes.push('disabled')
      }
      
      return classes.join(' ')
    })
    
    const inputClasses = computed(() => {
      return baseInputClasses.value
    })
    
    return {
      inputValue,
      inputClasses,
      errorMessage
    }
  }
}
</script>

<style scoped>
.form-field {
  margin-bottom: 1rem;
}

.form-label {
  display: block;
  margin-bottom: 0.5rem;
  font-weight: 500;
  color: #374151;
}

.input-container {
  position: relative;
}

.input-append {
  position: absolute;
  right: 0;
  top: 0;
  height: 100%;
  display: flex;
  align-items: center;
  padding-right: 0.75rem;
}

.form-control {
  width: 100%;
  padding: 0.5rem 0.75rem;
  border: 1px solid #d1d5db;
  border-radius: 0.375rem;
  background-color: #ffffff;
  color: #374151;
  transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
}

.form-control:focus {
  outline: none;
  border-color: #3b82f6;
  box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

.form-control.error {
  border-color: #ef4444;
}

.form-control.error:focus {
  border-color: #ef4444;
  box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.1);
}

.form-control:disabled {
  background-color: #f9fafb;
  color: #6b7280;
  cursor: not-allowed;
}

.form-error {
  display: block;
  margin-top: 0.25rem;
  font-size: 0.875rem;
  color: #ef4444;
}

.form-help {
  margin-top: 0.25rem;
  font-size: 0.875rem;
  color: #6b7280;
}

.text-danger {
  color: #ef4444;
}

/* Bootstrap variant specific styles */
.form-field :deep(.form-control) {
  display: block;
  width: 100%;
  padding: 0.375rem 0.75rem;
  font-size: 1rem;
  font-weight: 400;
  line-height: 1.5;
  color: #212529;
  background-color: #fff;
  background-image: none;
  border: 1px solid #ced4da;
  border-radius: 0.375rem;
  transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
}

.form-field :deep(.form-control:focus) {
  color: #212529;
  background-color: #fff;
  border-color: #86b7fe;
  outline: 0;
  box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
}

.form-field :deep(.is-invalid) {
  border-color: #dc3545;
}

.form-field :deep(.is-invalid:focus) {
  border-color: #dc3545;
  box-shadow: 0 0 0 0.25rem rgba(220, 53, 69, 0.25);
}
</style>