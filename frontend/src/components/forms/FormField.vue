<template>
  <div :class="wrapperClass">
    <!-- Label -->
    <label
      v-if="label"
      :for="inputId"
      :class="labelClass"
    >
      {{ label }}
      <span v-if="required" class="text-red-500 ml-1">*</span>
    </label>

    <!-- Input Field -->
    <div :class="inputWrapperClass">
      <!-- Text Input -->
      <input
        v-if="type === 'text' || type === 'email' || type === 'password' || type === 'number' || type === 'date' || type === 'tel'"
        :id="inputId"
        :type="type"
        :value="modelValue"
        @input="handleInput"
        @blur="handleBlur"
        :class="inputClass"
        :placeholder="placeholder"
        :disabled="disabled"
        :readonly="readonly"
        :required="required"
        :min="min"
        :max="max"
        :step="step"
        :autocomplete="autocomplete"
      >

      <!-- Textarea -->
      <textarea
        v-else-if="type === 'textarea'"
        :id="inputId"
        :value="modelValue"
        @input="handleInput"
        @blur="handleBlur"
        :class="inputClass"
        :placeholder="placeholder"
        :disabled="disabled"
        :readonly="readonly"
        :required="required"
        :rows="rows"
      ></textarea>

      <!-- Select -->
      <select
        v-else-if="type === 'select'"
        :id="inputId"
        :value="modelValue"
        @change="handleInput"
        @blur="handleBlur"
        :class="inputClass"
        :disabled="disabled"
        :required="required"
      >
        <option v-if="placeholder" value="" disabled>{{ placeholder }}</option>
        <option
          v-for="option in options"
          :key="getOptionValue(option)"
          :value="getOptionValue(option)"
        >
          {{ getOptionLabel(option) }}
        </option>
      </select>

      <!-- Checkbox -->
      <div v-else-if="type === 'checkbox'" class="flex items-center">
        <input
          :id="inputId"
          type="checkbox"
          :checked="modelValue"
          @change="handleInput"
          @blur="handleBlur"
          :class="checkboxClass"
          :disabled="disabled"
          :required="required"
        >
        <label v-if="checkboxLabel" :for="inputId" class="ml-2 text-sm text-gray-900">
          {{ checkboxLabel }}
        </label>
      </div>

      <!-- Radio Group -->
      <div v-else-if="type === 'radio'" class="space-y-2">
        <div
          v-for="option in options"
          :key="getOptionValue(option)"
          class="flex items-center"
        >
          <input
            :id="`${inputId}-${getOptionValue(option)}`"
            type="radio"
            :name="name || inputId"
            :value="getOptionValue(option)"
            :checked="modelValue === getOptionValue(option)"
            @change="handleInput"
            @blur="handleBlur"
            :class="radioClass"
            :disabled="disabled"
            :required="required"
          >
          <label
            :for="`${inputId}-${getOptionValue(option)}`"
            class="ml-2 text-sm text-gray-900"
          >
            {{ getOptionLabel(option) }}
          </label>
        </div>
      </div>

      <!-- Input Icons/Addons -->
      <div v-if="$slots.prepend || $slots.append || prependIcon || appendIcon" class="absolute inset-y-0 flex items-center">
        <!-- Prepend -->
        <div v-if="$slots.prepend || prependIcon" class="left-0 pl-3">
          <slot name="prepend">
            <i v-if="prependIcon" :class="prependIcon" class="text-gray-400"></i>
          </slot>
        </div>
        
        <!-- Append -->
        <div v-if="$slots.append || appendIcon" class="right-0 pr-3">
          <slot name="append">
            <i v-if="appendIcon" :class="appendIcon" class="text-gray-400"></i>
          </slot>
        </div>
      </div>
    </div>

    <!-- Help Text -->
    <p v-if="helpText && !error" :class="helpClass">
      {{ helpText }}
    </p>

    <!-- Error Message -->
    <p v-if="error" :class="errorClass">
      {{ error }}
    </p>
  </div>
</template>

<script>
import { computed, ref } from 'vue'

export default {
  name: 'FormField',
  props: {
    modelValue: [String, Number, Boolean, Array],
    type: {
      type: String,
      default: 'text',
      validator: (value) => [
        'text', 'email', 'password', 'number', 'date', 'tel',
        'textarea', 'select', 'checkbox', 'radio'
      ].includes(value)
    },
    
    // Field configuration
    label: String,
    placeholder: String,
    helpText: String,
    error: String,
    
    // Input attributes
    disabled: Boolean,
    readonly: Boolean,
    required: Boolean,
    name: String,
    autocomplete: String,
    
    // Numeric inputs
    min: [String, Number],
    max: [String, Number],
    step: [String, Number],
    
    // Textarea
    rows: {
      type: Number,
      default: 3
    },
    
    // Select/Radio options
    options: Array,
    optionValue: {
      type: String,
      default: 'value'
    },
    optionLabel: {
      type: String,
      default: 'label'
    },
    
    // Checkbox
    checkboxLabel: String,
    
    // Icons
    prependIcon: String,
    appendIcon: String,
    
    // Styling
    wrapperClass: {
      type: String,
      default: ''
    },
    labelClass: {
      type: String,
      default: 'block text-sm font-medium text-gray-700 mb-2'
    },
    inputWrapperClass: {
      type: String,
      default: 'relative'
    },
    inputClass: {
      type: String,
      default: ''
    },
    helpClass: {
      type: String,
      default: 'mt-1 text-sm text-gray-500'
    },
    errorClass: {
      type: String,
      default: 'mt-1 text-sm text-red-600'
    },
    checkboxClass: {
      type: String,
      default: 'h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded'
    },
    radioClass: {
      type: String,
      default: 'h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300'
    }
  },
  
  emits: ['update:modelValue', 'blur', 'focus'],
  
  setup(props, { emit }) {
    const inputId = ref(`field-${Math.random().toString(36).substring(2, 9)}`)
    
    const computedInputClass = computed(() => {
      if (props.inputClass) return props.inputClass
      
      const baseClass = 'block w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500'
      const errorClass = props.error ? 'border-red-300 focus:ring-red-500 focus:border-red-500' : 'border-gray-300'
      const disabledClass = props.disabled ? 'bg-gray-50 text-gray-500' : ''
      const iconPadding = props.prependIcon || props.$slots.prepend ? 'pl-10' : props.appendIcon || props.$slots.append ? 'pr-10' : ''
      
      return `${baseClass} ${errorClass} ${disabledClass} ${iconPadding}`.trim()
    })
    
    const getOptionValue = (option) => {
      if (typeof option === 'string' || typeof option === 'number') {
        return option
      }
      return option[props.optionValue]
    }
    
    const getOptionLabel = (option) => {
      if (typeof option === 'string' || typeof option === 'number') {
        return option
      }
      return option[props.optionLabel] || option[props.optionValue]
    }
    
    const handleInput = (event) => {
      let value = event.target.value
      
      if (props.type === 'checkbox') {
        value = event.target.checked
      } else if (props.type === 'number') {
        value = value === '' ? null : Number(value)
      }
      
      emit('update:modelValue', value)
    }
    
    const handleBlur = (event) => {
      emit('blur', event)
    }
    
    return {
      inputId,
      inputClass: computedInputClass,
      getOptionValue,
      getOptionLabel,
      handleInput,
      handleBlur
    }
  }
}
</script>