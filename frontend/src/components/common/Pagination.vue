<template>
  <div v-if="totalPages > 1" class="bg-white px-4 py-3 flex items-center justify-between border-t border-gray-200 sm:px-6 rounded-lg shadow">
    <!-- Mobile Pagination -->
    <div class="flex-1 flex justify-between sm:hidden">
      <button
        @click="goToPage(currentPage - 1)"
        :disabled="currentPage <= 1"
        class="relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed"
      >
        Anterior
      </button>
      <button
        @click="goToPage(currentPage + 1)"
        :disabled="currentPage >= totalPages"
        class="ml-3 relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed"
      >
        Siguiente
      </button>
    </div>

    <!-- Desktop Pagination -->
    <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
      <!-- Results Info -->
      <div>
        <p class="text-sm text-gray-700">
          Mostrando
          <span class="font-medium">{{ from }}</span>
          a
          <span class="font-medium">{{ to }}</span>
          de
          <span class="font-medium">{{ total }}</span>
          {{ itemName }}
        </p>
      </div>

      <!-- Pagination Controls -->
      <div>
        <nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px">
          <!-- Previous Button -->
          <button
            @click="goToPage(currentPage - 1)"
            :disabled="currentPage <= 1"
            class="relative inline-flex items-center px-2 py-2 rounded-l-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed"
          >
            <span class="sr-only">Anterior</span>
            <i class="bi bi-chevron-left h-5 w-5"></i>
          </button>

          <!-- Page Numbers -->
          <template v-for="page in visiblePages" :key="page">
            <!-- Page Number -->
            <button
              v-if="typeof page === 'number'"
              @click="goToPage(page)"
              :class="[
                'relative inline-flex items-center px-4 py-2 border text-sm font-medium',
                page === currentPage
                  ? 'z-10 bg-blue-50 border-blue-500 text-blue-600'
                  : 'bg-white border-gray-300 text-gray-500 hover:bg-gray-50'
              ]"
            >
              {{ page }}
            </button>
            
            <!-- Ellipsis -->
            <span
              v-else
              class="relative inline-flex items-center px-4 py-2 border border-gray-300 bg-white text-sm font-medium text-gray-700"
            >
              ...
            </span>
          </template>

          <!-- Next Button -->
          <button
            @click="goToPage(currentPage + 1)"
            :disabled="currentPage >= totalPages"
            class="relative inline-flex items-center px-2 py-2 rounded-r-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed"
          >
            <span class="sr-only">Siguiente</span>
            <i class="bi bi-chevron-right h-5 w-5"></i>
          </button>
        </nav>
      </div>
    </div>

    <!-- Page Size Selector -->
    <div v-if="showPageSizeSelector" class="hidden sm:block ml-4">
      <select
        :value="pageSize"
        @change="changePageSize($event.target.value)"
        class="block px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
      >
        <option
          v-for="size in pageSizeOptions"
          :key="size"
          :value="size"
        >
          {{ size }} por página
        </option>
      </select>
    </div>
  </div>
</template>

<script>
import { computed } from 'vue'

export default {
  name: 'Pagination',
  props: {
    currentPage: {
      type: Number,
      required: true
    },
    totalPages: {
      type: Number,
      required: true
    },
    total: {
      type: Number,
      required: true
    },
    pageSize: {
      type: Number,
      default: 15
    },
    itemName: {
      type: String,
      default: 'elementos'
    },
    maxVisiblePages: {
      type: Number,
      default: 7
    },
    showPageSizeSelector: {
      type: Boolean,
      default: false
    },
    pageSizeOptions: {
      type: Array,
      default: () => [10, 15, 25, 50, 100]
    }
  },
  
  emits: ['page-change', 'page-size-change'],
  
  setup(props, { emit }) {
    const from = computed(() => {
      if (props.total === 0) return 0
      return (props.currentPage - 1) * props.pageSize + 1
    })
    
    const to = computed(() => {
      const calculatedTo = props.currentPage * props.pageSize
      return calculatedTo > props.total ? props.total : calculatedTo
    })
    
    const visiblePages = computed(() => {
      const pages = []
      const current = props.currentPage
      const total = props.totalPages
      const max = props.maxVisiblePages
      
      if (total <= max) {
        // Show all pages if total is less than or equal to max
        for (let i = 1; i <= total; i++) {
          pages.push(i)
        }
      } else {
        // Calculate visible pages with ellipsis
        const half = Math.floor(max / 2)
        let start = Math.max(1, current - half)
        let end = Math.min(total, current + half)
        
        // Adjust start and end to maintain max visible pages
        if (end - start + 1 < max) {
          if (start === 1) {
            end = Math.min(total, start + max - 1)
          } else if (end === total) {
            start = Math.max(1, end - max + 1)
          }
        }
        
        // Add first page and ellipsis if needed
        if (start > 1) {
          pages.push(1)
          if (start > 2) {
            pages.push('...')
          }
        }
        
        // Add visible pages
        for (let i = start; i <= end; i++) {
          pages.push(i)
        }
        
        // Add ellipsis and last page if needed
        if (end < total) {
          if (end < total - 1) {
            pages.push('...')
          }
          pages.push(total)
        }
      }
      
      return pages
    })
    
    const goToPage = (page) => {
      if (page >= 1 && page <= props.totalPages && page !== props.currentPage) {
        emit('page-change', page)
      }
    }
    
    const changePageSize = (newSize) => {
      const size = parseInt(newSize)
      if (size !== props.pageSize) {
        emit('page-size-change', size)
      }
    }
    
    return {
      from,
      to,
      visiblePages,
      goToPage,
      changePageSize
    }
  }
}
</script>