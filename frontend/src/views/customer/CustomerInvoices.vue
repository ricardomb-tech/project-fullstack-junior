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
            <i class="bi bi-receipt text-2xl text-green-600 mr-3"></i>
            <h1 class="text-xl font-semibold text-gray-900">Mis Facturas</h1>
          </div>
        </div>
      </div>
    </div>

    <!-- Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <!-- Stats Cards -->
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow p-6">
          <div class="flex items-center">
            <div class="p-2 bg-blue-100 rounded-lg">
              <i class="bi bi-receipt text-blue-600 text-xl"></i>
            </div>
            <div class="ml-4">
              <p class="text-sm text-gray-600">Total de Facturas</p>
              <p class="text-2xl font-semibold text-gray-900">{{ stats.totalInvoices }}</p>
            </div>
          </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
          <div class="flex items-center">
            <div class="p-2 bg-yellow-100 rounded-lg">
              <i class="bi bi-clock text-yellow-600 text-xl"></i>
            </div>
            <div class="ml-4">
              <p class="text-sm text-gray-600">Pendientes de Pago</p>
              <p class="text-2xl font-semibold text-gray-900">${{ stats.pendingAmount?.toLocaleString() }}</p>
            </div>
          </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
          <div class="flex items-center">
            <div class="p-2 bg-green-100 rounded-lg">
              <i class="bi bi-check-circle text-green-600 text-xl"></i>
            </div>
            <div class="ml-4">
              <p class="text-sm text-gray-600">Facturas Pagadas</p>
              <p class="text-2xl font-semibold text-gray-900">{{ stats.paidInvoices }}</p>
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
              placeholder="Número de factura..."
              class="w-full border rounded-md px-3 py-2"
            >
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Estado</label>
            <select v-model="filterStatus" class="w-full border rounded-md px-3 py-2">
              <option value="">Todos los estados</option>
              <option value="draft">Borrador</option>
              <option value="sent">Enviada</option>
              <option value="paid">Pagada</option>
              <option value="overdue">Vencida</option>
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

      <!-- Invoices Table -->
      <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="overflow-x-auto">
          <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
              <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Factura
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Fecha
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Vencimiento
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Monto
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
              <tr v-for="invoice in filteredInvoices" :key="invoice.id" class="hover:bg-gray-50">
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="text-sm font-medium text-gray-900">#{{ invoice.invoice_number }}</div>
                  <div class="text-sm text-gray-500">{{ invoice.description }}</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                  {{ formatDate(invoice.issue_date) }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                  <span :class="getDueDateClass(invoice.due_date, invoice.status)">
                    {{ formatDate(invoice.due_date) }}
                  </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                  ${{ invoice.total?.toLocaleString() }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <span :class="getStatusBadgeClass(invoice.status)" class="px-2 py-1 text-xs font-semibold rounded-full">
                    {{ getStatusLabel(invoice.status) }}
                  </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-2">
                  <button 
                    @click="viewInvoice(invoice)"
                    class="text-blue-600 hover:text-blue-900"
                    title="Ver factura"
                  >
                    <i class="bi bi-eye"></i>
                  </button>
                  <button 
                    @click="downloadInvoice(invoice)"
                    class="text-green-600 hover:text-green-900"
                    title="Descargar PDF"
                  >
                    <i class="bi bi-download"></i>
                  </button>
                  <button 
                    v-if="invoice.status === 'sent' || invoice.status === 'overdue'"
                    @click="showPaymentModal(invoice)"
                    class="text-purple-600 hover:text-purple-900"
                    title="Registrar pago"
                  >
                    <i class="bi bi-credit-card"></i>
                  </button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
        
        <!-- Empty State -->
        <div v-if="filteredInvoices.length === 0" class="text-center py-12">
          <i class="bi bi-receipt text-4xl text-gray-400 mb-4"></i>
          <p class="text-gray-500">No se encontraron facturas</p>
        </div>
      </div>
    </div>

    <!-- Payment Modal -->
    <div v-if="paymentModal.show" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
      <div class="bg-white rounded-lg p-6 w-full max-w-md">
        <h3 class="text-lg font-semibold mb-4">Confirmar Pago</h3>
        
        <div class="mb-4">
          <p class="text-gray-600">Factura: <span class="font-medium">#{{ paymentModal.invoice?.invoice_number }}</span></p>
          <p class="text-gray-600">Monto: <span class="font-medium">${{ paymentModal.invoice?.total?.toLocaleString() }}</span></p>
        </div>
        
        <form @submit.prevent="confirmPayment" class="space-y-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Método de Pago</label>
            <select v-model="paymentModal.method" required class="w-full border rounded-md px-3 py-2">
              <option value="">Seleccionar método</option>
              <option value="bank_transfer">Transferencia Bancaria</option>
              <option value="credit_card">Tarjeta de Crédito</option>
              <option value="cash">Efectivo</option>
              <option value="check">Cheque</option>
            </select>
          </div>
          
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Referencia de Pago</label>
            <input 
              v-model="paymentModal.reference" 
              type="text" 
              placeholder="Número de referencia, transacción, etc."
              class="w-full border rounded-md px-3 py-2"
            >
          </div>
          
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Fecha de Pago</label>
            <input 
              v-model="paymentModal.date" 
              type="date" 
              required 
              class="w-full border rounded-md px-3 py-2"
            >
          </div>
          
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Notas</label>
            <textarea 
              v-model="paymentModal.notes" 
              rows="3" 
              placeholder="Notas adicionales sobre el pago..."
              class="w-full border rounded-md px-3 py-2"
            ></textarea>
          </div>
          
          <div class="flex justify-end space-x-2 pt-4">
            <button 
              type="button" 
              @click="closePaymentModal"
              class="px-4 py-2 text-gray-600 border rounded-md hover:bg-gray-50"
            >
              Cancelar
            </button>
            <button 
              type="submit" 
              class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700"
            >
              Confirmar Pago
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<script>
import { ref, computed, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import api from '@/services/api'

export default {
  name: 'CustomerInvoices',
  setup() {
    const router = useRouter()
    const invoices = ref([])
    const searchTerm = ref('')
    const filterStatus = ref('')
    const dateFrom = ref('')
    const dateTo = ref('')
    
    const stats = ref({
      totalInvoices: 0,
      pendingAmount: 0,
      paidInvoices: 0
    })
    
    const paymentModal = ref({
      show: false,
      invoice: null,
      method: '',
      reference: '',
      date: new Date().toISOString().split('T')[0],
      notes: ''
    })
    
    const filteredInvoices = computed(() => {
      return invoices.value.filter(invoice => {
        const matchesSearch = !searchTerm.value || 
          invoice.invoice_number.toLowerCase().includes(searchTerm.value.toLowerCase())
        
        const matchesStatus = !filterStatus.value || invoice.status === filterStatus.value
        
        const matchesDateFrom = !dateFrom.value || 
          new Date(invoice.issue_date) >= new Date(dateFrom.value)
        
        const matchesDateTo = !dateTo.value || 
          new Date(invoice.issue_date) <= new Date(dateTo.value)
        
        return matchesSearch && matchesStatus && matchesDateFrom && matchesDateTo
      })
    })
    
    const loadInvoices = async () => {
      try {
        const response = await api.get('/customer/invoices')
        invoices.value = response.data.data || []
        calculateStats()
      } catch (error) {
        console.error('Error loading invoices:', error)
        // Mock data for demo
        invoices.value = [
          {
            id: 1,
            invoice_number: 'INV-001',
            description: 'Servicios de consultoría',
            issue_date: '2024-01-15',
            due_date: '2024-02-15',
            total: 1500000,
            status: 'sent'
          },
          {
            id: 2,
            invoice_number: 'INV-002',
            description: 'Desarrollo de software',
            issue_date: '2024-01-20',
            due_date: '2024-02-20',
            total: 2500000,
            status: 'paid'
          }
        ]
        calculateStats()
      }
    }
    
    const calculateStats = () => {
      stats.value = {
        totalInvoices: invoices.value.length,
        pendingAmount: invoices.value
          .filter(inv => inv.status === 'sent' || inv.status === 'overdue')
          .reduce((sum, inv) => sum + (inv.total || 0), 0),
        paidInvoices: invoices.value.filter(inv => inv.status === 'paid').length
      }
    }
    
    const getStatusLabel = (status) => {
      const labels = {
        draft: 'Borrador',
        sent: 'Enviada',
        paid: 'Pagada',
        overdue: 'Vencida'
      }
      return labels[status] || status
    }
    
    const getStatusBadgeClass = (status) => {
      const classes = {
        draft: 'bg-gray-100 text-gray-800',
        sent: 'bg-blue-100 text-blue-800',
        paid: 'bg-green-100 text-green-800',
        overdue: 'bg-red-100 text-red-800'
      }
      return classes[status] || 'bg-gray-100 text-gray-800'
    }
    
    const getDueDateClass = (dueDate, status) => {
      if (status === 'paid') return 'text-gray-500'
      
      const today = new Date()
      const due = new Date(dueDate)
      
      if (due < today) return 'text-red-600 font-semibold'
      if (due.getTime() - today.getTime() <= 7 * 24 * 60 * 60 * 1000) return 'text-yellow-600'
      
      return 'text-gray-900'
    }
    
    const formatDate = (date) => {
      return new Date(date).toLocaleDateString('es-ES')
    }
    
    const viewInvoice = (invoice) => {
      router.push(`/customer/invoices/${invoice.id}`)
    }
    
    const downloadInvoice = (invoice) => {
      // Mock download
      const link = document.createElement('a')
      link.href = '#'
      link.download = `factura-${invoice.invoice_number}.pdf`
      link.click()
    }
    
    const showPaymentModal = (invoice) => {
      paymentModal.value = {
        show: true,
        invoice: invoice,
        method: '',
        reference: '',
        date: new Date().toISOString().split('T')[0],
        notes: ''
      }
    }
    
    const closePaymentModal = () => {
      paymentModal.value = {
        show: false,
        invoice: null,
        method: '',
        reference: '',
        date: new Date().toISOString().split('T')[0],
        notes: ''
      }
    }
    
    const confirmPayment = async () => {
      try {
        await api.post(`/customer/invoices/${paymentModal.value.invoice.id}/payment`, {
          method: paymentModal.value.method,
          reference: paymentModal.value.reference,
          date: paymentModal.value.date,
          notes: paymentModal.value.notes
        })
        
        await loadInvoices()
        closePaymentModal()
      } catch (error) {
        console.error('Error confirming payment:', error)
      }
    }
    
    onMounted(() => {
      loadInvoices()
    })
    
    return {
      invoices,
      filteredInvoices,
      searchTerm,
      filterStatus,
      dateFrom,
      dateTo,
      stats,
      paymentModal,
      getStatusLabel,
      getStatusBadgeClass,
      getDueDateClass,
      formatDate,
      viewInvoice,
      downloadInvoice,
      showPaymentModal,
      closePaymentModal,
      confirmPayment
    }
  }
}
</script>