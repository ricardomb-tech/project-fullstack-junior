<template>
  <div class="bg-white shadow rounded-lg overflow-hidden">
    <!-- Table Header -->
    <div v-if="title || $slots.header" class="px-4 py-5 sm:px-6 border-b border-gray-200">
      <div class="flex items-center justify-between">
        <div>
          <h3 v-if="title" class="text-lg leading-6 font-medium text-gray-900">
            {{ title }}
          </h3>
          <p v-if="subtitle" class="mt-1 text-sm text-gray-500">
            {{ subtitle }}
          </p>
        </div>
        <div v-if="$slots.header">
          <slot name="header"></slot>
        </div>
      </div>
    </div>

    <!-- Loading State -->
    <div v-if="loading" class="px-4 py-8 text-center">
      <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
      <p class="mt-2 text-sm text-gray-500">{{ loadingText }}</p>
    </div>

    <!-- Empty State -->
    <div v-else-if="data.length === 0" class="px-4 py-8 text-center">
      <slot name="empty">
        <i class="bi bi-inbox text-4xl text-gray-400 mb-4"></i>
        <h3 class="text-lg font-medium text-gray-900 mb-2">{{ emptyTitle }}</h3>
        <p class="text-sm text-gray-500">{{ emptyMessage }}</p>
      </slot>
    </div>

    <!-- Table -->
    <div v-else class="overflow-x-auto">
      <table class="min-w-full divide-y divide-gray-200">
        <!-- Table Head -->
        <thead class="bg-gray-50">
          <tr>
            <th
              v-for="column in columns"
              :key="column.key"
              :class="[
                'px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider',
                column.class || ''
              ]"
            >
              <div class="flex items-center space-x-1">
                <span>{{ column.label }}</span>
                <button
                  v-if="column.sortable"
                  @click="handleSort(column.key)"
                  class="text-gray-400 hover:text-gray-600"
                >
                  <i :class="getSortIcon(column.key)"></i>
                </button>
              </div>
            </th>
            <th v-if="hasActions" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
              Acciones
            </th>
          </tr>
        </thead>

        <!-- Table Body -->
        <tbody class="bg-white divide-y divide-gray-200">
          <tr
            v-for="(item, index) in data"
            :key="getItemKey(item, index)"
            :class="[
              'hover:bg-gray-50 transition-colors duration-150',
              rowClass ? rowClass(item, index) : ''
            ]"
            @click="handleRowClick(item, index)"
          >
            <!-- Data Columns -->
            <td
              v-for="column in columns"
              :key="column.key"
              :class="[
                'px-6 py-4 whitespace-nowrap',
                column.cellClass ? column.cellClass(item) : ''
              ]"
            >
              <slot
                :name="`cell-${column.key}`"
                :item="item"
                :value="getValue(item, column.key)"
                :index="index"
              >
                <span :class="column.textClass">
                  {{ formatValue(getValue(item, column.key), column) }}
                </span>
              </slot>
            </td>

            <!-- Actions Column -->
            <td v-if="hasActions" class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
              <slot name="actions" :item="item" :index="index">
                <div class="flex items-center justify-end space-x-2">
                  <button
                    v-for="action in getAvailableActions(item)"
                    :key="action.key"
                    @click.stop="handleAction(action.key, item, index)"
                    :class="[
                      'text-sm',
                      action.class || 'text-blue-600 hover:text-blue-900'
                    ]"
                    :title="action.title"
                    :disabled="action.disabled && action.disabled(item)"
                  >
                    <i v-if="action.icon" :class="action.icon"></i>
                    <span v-else>{{ action.label }}</span>
                  </button>
                </div>
              </slot>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Table Footer -->
    <div v-if="$slots.footer" class="px-4 py-3 border-t border-gray-200">
      <slot name="footer"></slot>
    </div>
  </div>
</template>

<script>
import { ref, computed } from 'vue'

export default {
  name: 'DataTable',
  props: {
    // Data
    data: {
      type: Array,
      default: () => []
    },
    columns: {
      type: Array,
      required: true
    },
    actions: {
      type: Array,
      default: () => []
    },
    
    // Table configuration
    title: String,
    subtitle: String,
    keyField: {
      type: String,
      default: 'id'
    },
    
    // Loading states
    loading: {
      type: Boolean,
      default: false
    },
    loadingText: {
      type: String,
      default: 'Cargando datos...'
    },
    
    // Empty states
    emptyTitle: {
      type: String,
      default: 'No hay datos'
    },
    emptyMessage: {
      type: String,
      default: 'No se encontraron elementos para mostrar'
    },
    
    // Styling
    rowClass: Function,
    
    // Sorting
    sortBy: String,
    sortDirection: {
      type: String,
      default: 'asc',
      validator: (value) => ['asc', 'desc'].includes(value)
    }
  },
  
  emits: ['sort', 'action', 'row-click'],
  
  setup(props, { emit, slots }) {
    const currentSort = ref(props.sortBy)
    const currentDirection = ref(props.sortDirection)
    
    const hasActions = computed(() => {
      return props.actions.length > 0 || !!slots.actions
    })
    
    const getValue = (item, key) => {
      return key.split('.').reduce((obj, k) => obj?.[k], item)
    }
    
    const getItemKey = (item, index) => {
      return getValue(item, props.keyField) || index
    }
    
    const formatValue = (value, column) => {
      if (column.formatter && typeof column.formatter === 'function') {
        return column.formatter(value)
      }
      
      if (value === null || value === undefined) {
        return column.defaultValue || '-'
      }
      
      return value
    }
    
    const getSortIcon = (key) => {
      if (currentSort.value !== key) {
        return 'bi bi-arrow-down-up text-xs'
      }
      
      return currentDirection.value === 'asc' 
        ? 'bi bi-arrow-up text-xs' 
        : 'bi bi-arrow-down text-xs'
    }
    
    const handleSort = (key) => {
      if (currentSort.value === key) {
        currentDirection.value = currentDirection.value === 'asc' ? 'desc' : 'asc'
      } else {
        currentSort.value = key
        currentDirection.value = 'asc'
      }
      
      emit('sort', {
        field: key,
        direction: currentDirection.value
      })
    }
    
    const getAvailableActions = (item) => {
      return props.actions.filter(action => {
        if (action.visible && typeof action.visible === 'function') {
          return action.visible(item)
        }
        return true
      })
    }
    
    const handleAction = (actionKey, item, index) => {
      emit('action', {
        action: actionKey,
        item,
        index
      })
    }
    
    const handleRowClick = (item, index) => {
      emit('row-click', {
        item,
        index
      })
    }
    
    return {
      hasActions,
      getValue,
      getItemKey,
      formatValue,
      getSortIcon,
      handleSort,
      getAvailableActions,
      handleAction,
      handleRowClick
    }
  }
}
</script>

<style scoped>
/* Custom styles for responsive table */
@media (max-width: 640px) {
  .min-w-full {
    min-width: 100%;
  }
}
</style>