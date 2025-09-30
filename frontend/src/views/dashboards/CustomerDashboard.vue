<template>
  <div>
    <!-- Aviso de desarrollo -->
    <div class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-4 mb-4">
      <strong>¡Aviso!</strong> Este sistema está en desarrollo. Algunas funciones pueden no estar disponibles o cambiar.
    </div>
    <!-- Header -->
    <div class="md:flex md:items-center md:justify-between mb-8">
      <div class="flex-1 min-w-0">
        <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:text-3xl sm:truncate">
          Portal del Cliente
        </h2>
        <p class="mt-1 text-sm text-gray-500">
          Bienvenido {{ user?.name }}, consulta tus facturas y pagos
        </p>
      </div>
      <div class="mt-4 flex md:mt-0 md:ml-4">
        <router-link
          to="/customer/invoices"
          class="ml-3 inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
        >
          <i class="bi bi-receipt mr-2"></i>
          Ver Facturas
        </router-link>
      </div>
    </div>

    <div>
    <!-- Stats Cards -->
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4 mb-8">
      <div class="bg-white overflow-hidden shadow rounded-lg">
        <div class="p-5">
          <div class="flex items-center">
            <div class="flex-shrink-0">
              <i class="bi bi-receipt text-2xl text-blue-600"></i>
            </div>
            <div class="ml-5 w-0 flex-1">
              <dl>
                <dt class="text-sm font-medium text-gray-500 truncate">
                  Total Facturas
                </dt>
                <dd class="text-lg font-medium text-gray-900">
                  {{ stats.totalInvoices || 0 }}
                </dd>
              </dl>
            </div>
          </div>
        </div>
      </div>

        <div class="bg-white rounded-lg shadow p-6">
          <div class="flex items-center">
            <div class="p-2 bg-green-100 rounded-lg">
              <i class="bi bi-check-circle text-green-600 text-xl"></i>
            </div>
            <div class="ml-4">
              <p class="text-sm text-gray-600">Pagadas</p>
              <p class="text-2xl font-semibold text-gray-900">{{ stats.paidInvoices }}</p>
            </div>
          </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
          <div class="flex items-center">
            <div class="p-2 bg-yellow-100 rounded-lg">
              <i class="bi bi-clock text-yellow-600 text-xl"></i>
            </div>
            <div class="ml-4">
              <p class="text-sm text-gray-600">Pendientes</p>
              <p class="text-2xl font-semibold text-gray-900">{{ stats.pendingInvoices }}</p>
            </div>
          </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
          <div class="flex items-center">
            <div class="p-2 bg-red-100 rounded-lg">
              <i class="bi bi-exclamation-triangle text-red-600 text-xl"></i>
            </div>
            <div class="ml-4">
              <p class="text-sm text-gray-600">Vencidas</p>
              <p class="text-2xl font-semibold text-gray-900">{{ stats.overdueInvoices }}</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Alerts -->
      <div v-if="stats.overdueInvoices > 0" class="mb-8 bg-red-50 border border-red-200 rounded-lg p-4">
        <div class="flex items-center">
          <i class="bi bi-exclamation-triangle text-red-400 mr-3"></i>
          <div>
            <h3 class="text-sm font-medium text-red-800">Facturas Vencidas</h3>
            <p class="text-sm text-red-700">
              Tienes {{ stats.overdueInvoices }} factura(s) vencida(s). Te recomendamos revisarlas.
            </p>
          </div>
        </div>
      </div>

      <!-- Action Cards -->
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
        <!-- Ver Facturas -->
        <div class="bg-white rounded-lg shadow">
          <div class="p-6 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-900 flex items-center">
              <i class="bi bi-file-earmark-text-fill text-blue-600 mr-2"></i>
              Mis Facturas
            </h2>
          </div>
          <div class="p-6">
            <div class="space-y-4">
              <button 
                @click="navigateTo('/customer/my-invoices')"
                class="w-full text-left p-4 rounded-lg border hover:bg-gray-50 transition-colors"
              >
                <div class="flex items-center justify-between">
                  <div>
                    <h3 class="font-medium text-gray-900">Todas las Facturas</h3>
                    <p class="text-sm text-gray-600">Ver historial completo de facturas</p>
                  </div>
                  <i class="bi bi-arrow-right text-gray-400"></i>
                </div>
              </button>

              <button 
                @click="navigateTo('/customer/my-invoices?status=pending')"
                class="w-full text-left p-4 rounded-lg border hover:bg-gray-50 transition-colors"
              >
                <div class="flex items-center justify-between">
                  <div>
                    <h3 class="font-medium text-gray-900">Facturas Pendientes</h3>
                    <p class="text-sm text-gray-600">Facturas que requieren pago</p>
                  </div>
                  <span class="bg-yellow-100 text-yellow-800 text-xs px-2 py-1 rounded-full">
                    {{ stats.pendingInvoices }}
                  </span>
                </div>
              </button>

              <button 
                @click="navigateTo('/customer/my-invoices?status=overdue')"
                class="w-full text-left p-4 rounded-lg border hover:bg-gray-50 transition-colors"
              >
                <div class="flex items-center justify-between">
                  <div>
                    <h3 class="font-medium text-gray-900">Facturas Vencidas</h3>
                    <p class="text-sm text-gray-600">Facturas que necesitan atención inmediata</p>
                  </div>
                  <span v-if="stats.overdueInvoices > 0" class="bg-red-100 text-red-800 text-xs px-2 py-1 rounded-full">
                    {{ stats.overdueInvoices }}
                  </span>
                </div>
              </button>
            </div>
          </div>
        </div>

        <!-- Información de Cuenta -->
        <div class="bg-white rounded-lg shadow">
          <div class="p-6 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-900 flex items-center">
              <i class="bi bi-person-circle text-purple-600 mr-2"></i>
              Mi Cuenta
            </h2>
          </div>
          <div class="p-6">
            <div class="space-y-4">
              <button 
                @click="navigateTo('/user/profile')"
                class="w-full text-left p-4 rounded-lg border hover:bg-gray-50 transition-colors"
              >
                <div class="flex items-center justify-between">
                  <div>
                    <h3 class="font-medium text-gray-900">Mi Perfil</h3>
                    <p class="text-sm text-gray-600">Actualizar información personal</p>
                  </div>
                  <i class="bi bi-arrow-right text-gray-400"></i>
                </div>
              </button>

              <div class="p-4 bg-gray-50 rounded-lg">
                <h3 class="font-medium text-gray-900 mb-2">Resumen de Cuenta</h3>
                <div class="space-y-2 text-sm">
                  <div class="flex justify-between">
                    <span class="text-gray-600">Total Facturado:</span>
                    <span class="font-medium">${{ stats.totalAmount?.toLocaleString() }}</span>
                  </div>
                  <div class="flex justify-between">
                    <span class="text-gray-600">Último Pago:</span>
                    <span class="font-medium">{{ stats.lastPayment || 'N/A' }}</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Recent Invoices -->
      <div class="bg-white rounded-lg shadow">
        <div class="p-6 border-b border-gray-200">
          <h2 class="text-lg font-semibold text-gray-900">Facturas Recientes</h2>
        </div>
        <div class="overflow-x-auto">
          <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
              <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Número
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Fecha
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Vencimiento
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Total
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
              <tr v-for="invoice in recentInvoices" :key="invoice.id">
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                  {{ invoice.invoice_number }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                  {{ formatDate(invoice.created_at) }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                  {{ formatDate(invoice.due_date) }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                  ${{ invoice.total?.toLocaleString() }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <span :class="getStatusBadgeClass(invoice.status)" class="px-2 py-1 text-xs rounded-full">
                    {{ getStatusText(invoice.status) }}
                  </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                  <button 
                    @click="viewInvoice(invoice.id)"
                    class="text-blue-600 hover:text-blue-900 mr-3"
                  >
                    Ver
                  </button>
                    <button 
                      @click="downloadInvoice(invoice.id)"
                      class="text-gray-600 hover:text-gray-900"
                    >
                      Descargar
                    </button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'CustomerDashboard',
  setup() {
    const authStore = useAuthStore()
    const router = useRouter()

    const stats = ref({
      totalInvoices: 0,
      paidInvoices: 0,
      pendingInvoices: 0,
      overdueInvoices: 0,
      totalAmount: 0,
      lastPayment: null
    })

    const recentInvoices = ref([])

    const user = computed(() => authStore.user)

        // Descargar factura PDF
        const downloadInvoice = async (id) => {
          try {
            const response = await api.get(`/customer/invoices/${id}/download`, { responseType: 'blob' });
            const url = window.URL.createObjectURL(new Blob([response.data]));
            const link = document.createElement('a');
            link.href = url;
            link.setAttribute('download', `Factura_${id}.pdf`);
            document.body.appendChild(link);
            link.click();
            link.remove();
          } catch (error) {
            console.error('Error descargando la factura:', error);
          }
        };

        const loadData = async () => {
          try {
            const [statsResponse, invoicesResponse] = await Promise.all([
              api.get('/customer/dashboard'),
              api.get('/customer/my-invoices?limit=10')
            ])

            stats.value = statsResponse.data.stats
            recentInvoices.value = invoicesResponse.data.data
          } catch (error) {
            console.error('Error loading customer dashboard:', error)
          }
        }

        const navigateTo = (path) => {
          router.push(path)
        }

        const viewInvoice = (id) => {
          router.push(`/invoices/${id}`)
        }

        const markAsReceived = async (id) => {
          try {
            await api.post(`/customer/invoices/${id}/mark-as-received`)
            await loadData() // Reload data
          } catch (error) {
            console.error('Error marking invoice as received:', error)
          }
        }

        const logout = async () => {
          await authStore.logout()
          router.push('/login')
        }

        const formatDate = (date) => {
          return new Date(date).toLocaleDateString('es-ES')
        }

        const getStatusText = (status) => {
          const statusMap = {
            draft: 'Borrador',
            sent: 'Enviada',
            paid: 'Pagada',
            overdue: 'Vencida',
            cancelled: 'Cancelada'
          }
          return statusMap[status] || status
        }

        const getStatusBadgeClass = (status) => {
          const classMap = {
            draft: 'bg-gray-100 text-gray-800',
            sent: 'bg-blue-100 text-blue-800',
            paid: 'bg-green-100 text-green-800',
            overdue: 'bg-red-100 text-red-800',
            cancelled: 'bg-red-100 text-red-800'
          }
          return classMap[status] || 'bg-gray-100 text-gray-800'
        }

        onMounted(() => {
          loadData()
        })

        return {
          stats,
          recentInvoices,
          user,
          navigateTo,
          viewInvoice,
          markAsReceived,
          logout,
          formatDate,
          getStatusText,
          getStatusBadgeClass,
          downloadInvoice
        }
      }
    }
</script>