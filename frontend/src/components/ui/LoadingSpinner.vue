<template>
  <div v-if="show" :class="containerClass">
    <div :class="spinnerClass">
      <div class="spinner-border" :class="sizeClass" role="status">
        <span class="visually-hidden">{{ text }}</span>
      </div>
    </div>
    <div v-if="text && showText" :class="textClass">
      {{ text }}
    </div>
  </div>
</template>

<script>
export default {
  name: 'LoadingSpinner',
  props: {
    show: {
      type: Boolean,
      default: true
    },
    text: {
      type: String,
      default: 'Cargando...'
    },
    showText: {
      type: Boolean,
      default: true
    },
    size: {
      type: String,
      default: 'md',
      validator: (value) => ['xs', 'sm', 'md', 'lg', 'xl'].includes(value)
    },
    variant: {
      type: String,
      default: 'primary',
      validator: (value) => ['primary', 'secondary', 'success', 'danger', 'warning', 'info', 'light', 'dark'].includes(value)
    },
    overlay: {
      type: Boolean,
      default: false
    },
    center: {
      type: Boolean,
      default: true
    }
  },
  computed: {
    containerClass() {
      return [
        'loading-spinner',
        {
          'loading-overlay': this.overlay,
          'loading-center': this.center
        }
      ]
    },
    spinnerClass() {
      return [
        'spinner-container',
        `text-${this.variant}`
      ]
    },
    sizeClass() {
      const sizes = {
        xs: 'spinner-border-sm',
        sm: 'spinner-border-sm',
        md: '',
        lg: 'spinner-border-lg',
        xl: 'spinner-border-xl'
      }
      return sizes[this.size]
    },
    textClass() {
      return [
        'loading-text',
        `text-${this.variant}`
      ]
    }
  }
}
</script>

<style scoped>
.loading-spinner {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  gap: 0.75rem;
}

.loading-overlay {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: rgba(255, 255, 255, 0.8);
  backdrop-filter: blur(2px);
  z-index: 9998;
}

.loading-center {
  min-height: 200px;
}

.spinner-container {
  display: flex;
  align-items: center;
  justify-content: center;
}

.spinner-border {
  width: 2rem;
  height: 2rem;
  border: 0.25em solid currentColor;
  border-right-color: transparent;
  border-radius: 50%;
  animation: spinner-border 0.75s linear infinite;
}

.spinner-border-sm {
  width: 1rem;
  height: 1rem;
  border-width: 0.2em;
}

.spinner-border-lg {
  width: 3rem;
  height: 3rem;
  border-width: 0.3em;
}

.spinner-border-xl {
  width: 4rem;
  height: 4rem;
  border-width: 0.35em;
}

.loading-text {
  font-size: 0.875rem;
  font-weight: 500;
  text-align: center;
}

.visually-hidden {
  position: absolute !important;
  width: 1px !important;
  height: 1px !important;
  padding: 0 !important;
  margin: -1px !important;
  overflow: hidden !important;
  clip: rect(0, 0, 0, 0) !important;
  white-space: nowrap !important;
  border: 0 !important;
}

/* Color variants */
.text-primary { color: #0d6efd; }
.text-secondary { color: #6c757d; }
.text-success { color: #198754; }
.text-danger { color: #dc3545; }
.text-warning { color: #ffc107; }
.text-info { color: #0dcaf0; }
.text-light { color: #f8f9fa; }
.text-dark { color: #212529; }

@keyframes spinner-border {
  to {
    transform: rotate(360deg);
  }
}

/* Responsive adjustments */
@media (max-width: 640px) {
  .loading-text {
    font-size: 0.8rem;
  }
  
  .spinner-border {
    width: 1.5rem;
    height: 1.5rem;
  }
  
  .spinner-border-lg {
    width: 2.5rem;
    height: 2.5rem;
  }
}
</style>