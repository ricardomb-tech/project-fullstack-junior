<template>
  <div class="min-h-screen bg-gray-50">
    <!-- Header -->
    <div class="bg-white shadow-sm border-b border-gray-200">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
          <div class="flex items-center">
            <button @click="$router.go(-1)" class="mr-4 text-gray-600 hover:text-gray-800">
              <i class="bi bi-arrow-left text-xl"></i>
            </button>
            <i class="bi bi-credit-card text-2xl text-green-600 mr-3"></i>
            <h1 class="text-xl font-semibold text-gray-900">Mis Pagos</h1>
          </div>
        </div>
      </div>
    </div>

    <!-- Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <!-- Stats Cards -->
      <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow p-6">
          <div class="flex items-center">
            <div class="p-2 bg-green-100 rounded-lg">
              <i class="bi bi-check-circle text-green-600 text-xl"></i>
            </div>
            <div class="ml-4">
              <p class="text-sm text-gray-600">Pagos Realizados</p>
              <p class="text-2xl font-semibold text-gray-900">{{ stats.totalPayments }}</p>
            </div>
          </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
          <div class="flex items-center">
            <div class="p-2 bg-blue-100 rounded-lg">
              <i class="bi bi-currency-dollar text-blue-600 text-xl"></i>
            </div>
            <div class="ml-4">
              <p class="text-sm text-gray-600">Total Pagado</p>
              <p class="text-2xl font-semibold text-gray-900">${{ stats.totalPaid?.toLocaleString() }}</p>
            </div>
          </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
          <div class="flex items-center">
            <div class="p-2 bg-yellow-100 rounded-lg">
              <i class="bi bi-clock text-yellow-600 text-xl"></i>
            </div>
            <div class="ml-4">
              <p class="text-sm text-gray-600">Pagos Pendientes</p>
              <p class="text-2xl font-semibold text-gray-900">${{ stats.pendingPayments?.toLocaleString() }}</p>
            </div>
          </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
          <div class="flex items-center">
            <div class="p-2 bg-purple-100 rounded-lg">
              <i class="bi bi-calendar text-purple-600 text-xl"></i>
            </div>
            <div class="ml-4">
              <p class="text-sm text-gray-600">Este Mes</p>
              <p class="text-2xl font-semibold text-gray-900">${{ stats.thisMonth?.toLocaleString() }}</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Filters -->
      <div class="bg-white rounded-lg shadow mb-6 p-4">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Buscar</label>
            <input 
              v-model="searchTerm"
              type="text" 
              placeholder="Factura, referencia..."
              class="w-full border rounded-md px-3 py-2"
            >
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Método</label>
            <select v-model="filterMethod" class="w-full border rounded-md px-3 py-2">
              <option value="">Todos los métodos</option>
              <option value="bank_transfer">Transferencia</option>
              <option value="credit_card">Tarjeta</option>
              <option value="cash">Efectivo</option>
              <option value="check">Cheque</option>
            </select>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Fecha Desde</label>
            <input 
              v-model="dateFrom" 
              type="date" 
              class="w-full border rounded-md px-3 py-2"
            >
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Fecha Hasta</label>
            <input 
              v-model="dateTo" 
              type="date" 
              class="w-full border rounded-md px-3 py-2"
            >
          </div>
        </div>
      </div>

      <!-- Payments Table -->
      <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="overflow-x-auto">
          <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
              <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Pago
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Factura
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Método
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Monto
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Fecha
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Estado
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Acciones
                </th>
              </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
              <tr v-for="payment in filteredPayments" :key="payment.id" class="hover:bg-gray-50">
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="text-sm font-medium text-gray-900">#{{ payment.payment_id }}</div>
                  <div class="text-sm text-gray-500">{{ payment.reference }}</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="text-sm font-medium text-gray-900">#{{ payment.invoice?.invoice_number }}</div>
                  <div class="text-sm text-gray-500">{{ payment.invoice?.description }}</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="flex items-center">
                    <i :class="getMethodIcon(payment.method)" class="mr-2"></i>
                    <span class="text-sm text-gray-900">{{ getMethodLabel(payment.method) }}</span>
                  </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                  ${{ payment.amount?.toLocaleString() }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                  {{ formatDate(payment.payment_date) }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <span :class="getStatusBadgeClass(payment.status)" class="px-2 py-1 text-xs font-semibold rounded-full">
                    {{ getStatusLabel(payment.status) }}
                  </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-2">
                  <button 
                    @click="viewPayment(payment)"
                    class="text-blue-600 hover:text-blue-900"
                    title="Ver detalles"
                  >
                    <i class="bi bi-eye"></i>
                  </button>
                  <button 
                    v-if="payment.status === 'confirmed'"
                    @click="downloadReceipt(payment)"
                    class="text-green-600 hover:text-green-900"
                    title="Descargar comprobante"
                  >
                    <i class="bi bi-download"></i>
                  </button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
        
        <!-- Empty State -->
        <div v-if="filteredPayments.length === 0" class="text-center py-12">
          <i class="bi bi-credit-card text-4xl text-gray-400 mb-4"></i>
          <p class="text-gray-500">No se encontraron pagos</p>
        </div>
      </div>
    </div>

    <!-- Payment Detail Modal -->
    <div v-if="detailModal.show" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
      <div class="bg-white rounded-lg p-6 w-full max-w-lg">
        <div class="flex justify-between items-center mb-4">
          <h3 class="text-lg font-semibold">Detalles del Pago</h3>
          <button @click="closeDetailModal" class="text-gray-500 hover:text-gray-700">
            <i class="bi bi-x-lg"></i>
          </button>
        </div>
        
        <div v-if="detailModal.payment" class="space-y-4">
          <div class="grid grid-cols-2 gap-4">
            <div>
              <label class="block text-sm font-medium text-gray-700">ID de Pago</label>
              <p class="text-sm text-gray-900">#{{ detailModal.payment.payment_id }}</p>
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700">Factura</label>
              <p class="text-sm text-gray-900">#{{ detailModal.payment.invoice?.invoice_number }}</p>
            </div>
          </div>
          
          <div class="grid grid-cols-2 gap-4">
            <div>
              <label class="block text-sm font-medium text-gray-700">Método de Pago</label>
              <p class="text-sm text-gray-900">{{ getMethodLabel(detailModal.payment.method) }}</p>
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700">Monto</label>
              <p class="text-sm font-semibold text-gray-900">${{ detailModal.payment.amount?.toLocaleString() }}</p>
            </div>
          </div>
          
          <div class="grid grid-cols-2 gap-4">
            <div>
              <label class="block text-sm font-medium text-gray-700">Fecha de Pago</label>
              <p class="text-sm text-gray-900">{{ formatDate(detailModal.payment.payment_date) }}</p>
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700">Estado</label>
              <span :class="getStatusBadgeClass(detailModal.payment.status)" class="px-2 py-1 text-xs font-semibold rounded-full">
                {{ getStatusLabel(detailModal.payment.status) }}
              </span>
            </div>
          </div>
          
          <div v-if="detailModal.payment.reference">
            <label class="block text-sm font-medium text-gray-700">Referencia</label>
            <p class="text-sm text-gray-900">{{ detailModal.payment.reference }}</p>
          </div>
          
          <div v-if="detailModal.payment.notes">
            <label class="block text-sm font-medium text-gray-700">Notas</label>
            <p class="text-sm text-gray-900">{{ detailModal.payment.notes }}</p>
          </div>
          
          <div class="pt-4 border-t">
            <div class="flex justify-end space-x-2">
              <button 
                @click="closeDetailModal"
                class="px-4 py-2 text-gray-600 border rounded-md hover:bg-gray-50"
              >
                Cerrar
              </button>
              <button 
                v-if="detailModal.payment.status === 'confirmed'"
                @click="downloadReceipt(detailModal.payment)"
                class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700"
              >
                Descargar Comprobante
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import { ref, computed, onMounted } from 'vue'
import api from '@/services/api'

export default {
  name: 'CustomerPayments',
  setup() {
    const payments = ref([])
    const searchTerm = ref('')
    const filterMethod = ref('')
    const dateFrom = ref('')
    const dateTo = ref('')
    
    const stats = ref({
      totalPayments: 0,
      totalPaid: 0,
      pendingPayments: 0,
      thisMonth: 0
    })
    
    const detailModal = ref({
      show: false,
      payment: null
    })
    
    const filteredPayments = computed(() => {
      return payments.value.filter(payment => {
        const matchesSearch = !searchTerm.value || 
          payment.payment_id.toLowerCase().includes(searchTerm.value.toLowerCase()) ||
          payment.reference?.toLowerCase().includes(searchTerm.value.toLowerCase()) ||
          payment.invoice?.invoice_number.toLowerCase().includes(searchTerm.value.toLowerCase())
        
        const matchesMethod = !filterMethod.value || payment.method === filterMethod.value
        
        const matchesDateFrom = !dateFrom.value || 
          new Date(payment.payment_date) >= new Date(dateFrom.value)
        
        const matchesDateTo = !dateTo.value || 
          new Date(payment.payment_date) <= new Date(dateTo.value)
        
        return matchesSearch && matchesMethod && matchesDateFrom && matchesDateTo
      })
    })
    
    const loadPayments = async () => {
      try {
        const response = await api.get('/customer/payments')
        payments.value = response.data.data || []
        calculateStats()
      } catch (error) {
        console.error('Error loading payments:', error)
        // Mock data for demo
        payments.value = [
          {
            id: 1,
            payment_id: 'PAY-001',
            invoice: {
              invoice_number: 'INV-001',
              description: 'Servicios de consultoría'
            },
            method: 'bank_transfer',
            amount: 1500000,
            payment_date: '2024-01-16',
            reference: 'TRF-123456789',
            status: 'confirmed',
            notes: 'Pago realizado el día 16'
          },
          {
            id: 2,
            payment_id: 'PAY-002',
            invoice: {
              invoice_number: 'INV-002',
              description: 'Desarrollo de software'
            },
            method: 'credit_card',
            amount: 2500000,
            payment_date: '2024-01-21',
            reference: 'CC-987654321',
            status: 'confirmed'
          }
        ]
        calculateStats()
      }
    }
    
    const calculateStats = () => {
      const now = new Date()
      const thisMonthStart = new Date(now.getFullYear(), now.getMonth(), 1)
      
      stats.value = {
        totalPayments: payments.value.length,
        totalPaid: payments.value
          .filter(p => p.status === 'confirmed')
          .reduce((sum, p) => sum + (p.amount || 0), 0),
        pendingPayments: payments.value
          .filter(p => p.status === 'pending')
          .reduce((sum, p) => sum + (p.amount || 0), 0),
        thisMonth: payments.value
          .filter(p => p.status === 'confirmed' && new Date(p.payment_date) >= thisMonthStart)
          .reduce((sum, p) => sum + (p.amount || 0), 0)
      }
    }
    
    const getMethodLabel = (method) => {
      const labels = {
        bank_transfer: 'Transferencia',
        credit_card: 'Tarjeta',
        cash: 'Efectivo',
        check: 'Cheque'
      }
      return labels[method] || method
    }
    
    const getMethodIcon = (method) => {
      const icons = {
        bank_transfer: 'bi bi-bank',
        credit_card: 'bi bi-credit-card',
        cash: 'bi bi-cash',
        check: 'bi bi-receipt'
      }
      return icons[method] || 'bi bi-cash'
    }
    
    const getStatusLabel = (status) => {
      const labels = {
        pending: 'Pendiente',
        confirmed: 'Confirmado',
        rejected: 'Rechazado'
      }
      return labels[status] || status
    }
    
    const getStatusBadgeClass = (status) => {
      const classes = {
        pending: 'bg-yellow-100 text-yellow-800',
        confirmed: 'bg-green-100 text-green-800',
        rejected: 'bg-red-100 text-red-800'
      }
      return classes[status] || 'bg-gray-100 text-gray-800'
    }
    
    const formatDate = (date) => {
      return new Date(date).toLocaleDateString('es-ES')
    }
    
    const viewPayment = (payment) => {
      detailModal.value = {
        show: true,
        payment: payment
      }
    }
    
    const closeDetailModal = () => {
      detailModal.value = {
        show: false,
        payment: null
      }
    }
    
    const downloadReceipt = (payment) => {
      // Mock download
      const link = document.createElement('a')
      link.href = '#'
      link.download = `comprobante-${payment.payment_id}.pdf`
      link.click()
    }
    
    onMounted(() => {
      loadPayments()
    })
    
    return {
      payments,
      filteredPayments,
      searchTerm,
      filterMethod,
      dateFrom,
      dateTo,
      stats,
      detailModal,
      getMethodLabel,
      getMethodIcon,
      getStatusLabel,
      getStatusBadgeClass,
      formatDate,
      viewPayment,
      closeDetailModal,
      downloadReceipt
    }
  }
}
</script>