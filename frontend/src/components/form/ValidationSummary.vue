<template>
  <div v-if="hasErrors" class="validation-summary" :class="containerClass">
    <div class="validation-header" v-if="title">
      <i class="bi bi-exclamation-triangle me-2"></i>
      <span class="validation-title">{{ title }}</span>
    </div>
    
    <ul class="validation-list" :class="listClass">
      <li 
        v-for="(messages, field) in errors" 
        :key="field"
        class="validation-item"
      >
        <strong v-if="showFieldNames">{{ getFieldLabel(field) }}:</strong>
        <span v-if="Array.isArray(messages)">{{ messages[0] }}</span>
        <span v-else>{{ messages }}</span>
      </li>
    </ul>
  </div>
</template>

<script>
import { computed } from 'vue'

export default {
  name: 'ValidationSummary',
  props: {
    errors: {
      type: Object,
      default: () => ({})
    },
    title: {
      type: String,
      default: 'Por favor, corrige los siguientes errores:'
    },
    showFieldNames: {
      type: Boolean,
      default: true
    },
    variant: {
      type: String,
      default: 'danger',
      validator: (value) => ['danger', 'warning', 'info'].includes(value)
    },
    fieldLabels: {
      type: Object,
      default: () => ({})
    },
    containerClass: {
      type: String,
      default: ''
    },
    listClass: {
      type: String,
      default: ''
    }
  },
  setup(props) {
    const hasErrors = computed(() => {
      return Object.keys(props.errors).length > 0
    })
    
    const getFieldLabel = (field) => {
      // Check custom field labels first
      if (props.fieldLabels[field]) {
        return props.fieldLabels[field]
      }
      
      // Default field labels in Spanish
      const defaultLabels = {
        name: 'Nombre',
        email: 'Email',
        password: 'Contraseña',
        password_confirmation: 'Confirmación de contraseña',
        phone: 'Teléfono',
        address: 'Dirección',
        nit: 'NIT',
        company: 'Empresa',
        client_id: 'Cliente',
        amount: 'Monto',
        description: 'Descripción',
        due_date: 'Fecha de vencimiento',
        issue_date: 'Fecha de emisión',
        items: 'Artículos',
        quantity: 'Cantidad',
        unit_price: 'Precio unitario',
        total: 'Total'
      }
      
      return defaultLabels[field] || field.replace('_', ' ').replace(/\b\w/g, l => l.toUpperCase())
    }
    
    return {
      hasErrors,
      getFieldLabel
    }
  }
}
</script>

<style scoped>
.validation-summary {
  padding: 1rem;
  border-radius: 0.375rem;
  border: 1px solid;
  margin-bottom: 1rem;
}

.validation-summary.danger {
  background-color: #fef2f2;
  border-color: #fecaca;
  color: #991b1b;
}

.validation-summary.warning {
  background-color: #fffbeb;
  border-color: #fed7aa;
  color: #92400e;
}

.validation-summary.info {
  background-color: #eff6ff;
  border-color: #bfdbfe;
  color: #1e40af;
}

.validation-header {
  display: flex;
  align-items: center;
  margin-bottom: 0.5rem;
}

.validation-title {
  font-weight: 600;
  font-size: 0.875rem;
}

.validation-list {
  list-style: none;
  padding: 0;
  margin: 0;
}

.validation-item {
  font-size: 0.875rem;
  margin-bottom: 0.25rem;
}

.validation-item:last-child {
  margin-bottom: 0;
}

.validation-item strong {
  margin-right: 0.25rem;
}

/* Bootstrap Alert Styles */
.alert {
  padding: 0.75rem 1.25rem;
  margin-bottom: 1rem;
  border: 1px solid transparent;
  border-radius: 0.375rem;
}

.alert-danger {
  color: #721c24;
  background-color: #f8d7da;
  border-color: #f5c6cb;
}

.alert-warning {
  color: #856404;
  background-color: #fff3cd;
  border-color: #fde68a;
}

.alert-info {
  color: #0c5460;
  background-color: #d1ecf1;
  border-color: #bee5eb;
}
</style>