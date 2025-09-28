<template>
  <div class="dashboard">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <div>
        <h1 class="h3 mb-0">Dashboard</h1>
        <p class="text-muted mb-0">Welcome back, {{ userName }}!</p>
      </div>
      <div class="text-muted">
        <i class="bi bi-calendar-event me-1"></i>
        {{ currentDate }}
      </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
      <div class="col-xl-3 col-md-6 mb-4">
        <div class="card dashboard-card h-100">
          <div class="card-body">
            <div class="d-flex justify-content-between">
              <div>
                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                  Total Clients
                </div>
                <div class="h5 mb-0 font-weight-bold text-gray-800">
                  {{ stats.totalClients }}
                </div>
              </div>
              <div class="col-auto">
                <i class="bi bi-people fa-2x text-gray-300"></i>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="col-xl-3 col-md-6 mb-4">
        <div class="card dashboard-card success h-100">
          <div class="card-body">
            <div class="d-flex justify-content-between">
              <div>
                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                  Total Invoices
                </div>
                <div class="h5 mb-0 font-weight-bold text-gray-800">
                  {{ stats.totalInvoices }}
                </div>
              </div>
              <div class="col-auto">
                <i class="bi bi-receipt fa-2x text-gray-300"></i>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="col-xl-3 col-md-6 mb-4">
        <div class="card dashboard-card info h-100">
          <div class="card-body">
            <div class="d-flex justify-content-between">
              <div>
                <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                  Paid Invoices
                </div>
                <div class="h5 mb-0 font-weight-bold text-gray-800">
                  {{ stats.paidInvoices }}
                </div>
              </div>
              <div class="col-auto">
                <i class="bi bi-check-circle fa-2x text-gray-300"></i>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="col-xl-3 col-md-6 mb-4">
        <div class="card dashboard-card danger h-100">
          <div class="card-body">
            <div class="d-flex justify-content-between">
              <div>
                <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                  Overdue Invoices
                </div>
                <div class="h5 mb-0 font-weight-bold text-gray-800">
                  {{ stats.overdueInvoices }}
                </div>
              </div>
              <div class="col-auto">
                <i class="bi bi-exclamation-triangle fa-2x text-gray-300"></i>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Quick Actions -->
    <div class="row">
      <div class="col-md-6 mb-4">
        <div class="card">
          <div class="card-header">
            <h5 class="mb-0">Quick Actions</h5>
          </div>
          <div class="card-body">
            <div class="d-grid gap-2">
              <router-link to="/invoices/create" class="btn btn-primary">
                <i class="bi bi-plus-circle me-2"></i>
                Create New Invoice
              </router-link>
              <router-link to="/clients/create" class="btn btn-outline-primary">
                <i class="bi bi-person-plus me-2"></i>
                Add New Client
              </router-link>
              <router-link to="/invoices" class="btn btn-outline-secondary">
                <i class="bi bi-list-ul me-2"></i>
                View All Invoices
              </router-link>
            </div>
          </div>
        </div>
      </div>

      <div class="col-md-6 mb-4">
        <div class="card">
          <div class="card-header">
            <h5 class="mb-0">System Information</h5>
          </div>
          <div class="card-body">
            <div class="row">
              <div class="col-6">
                <small class="text-muted">Total Revenue:</small><br>
                <strong>${{ formatCurrency(stats.totalAmount) }}</strong>
              </div>
              <div class="col-6">
                <small class="text-muted">Paid Revenue:</small><br>
                <strong class="text-success">${{ formatCurrency(stats.paidAmount) }}</strong>
              </div>
            </div>
            <hr>
            <div class="row">
              <div class="col-6">
                <small class="text-muted">Your Role:</small><br>
                <span class="badge bg-primary">{{ userRole }}</span>
              </div>
              <div class="col-6">
                <small class="text-muted">Status:</small><br>
                <span class="badge bg-success">Active</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import { ref, computed, onMounted } from 'vue'
import { useAuthStore } from '../stores/auth'
import axios from 'axios'

export default {
  name: 'Dashboard',
  setup() {
    const authStore = useAuthStore()
    const stats = ref({
      totalClients: 0,
      totalInvoices: 0,
      paidInvoices: 0,
      overdueInvoices: 0,
      totalAmount: 0,
      paidAmount: 0
    })

    const userName = computed(() => authStore.userName)
    const userRole = computed(() => authStore.user?.role || 'user')
    
    const currentDate = computed(() => {
      return new Date().toLocaleDateString('en-US', {
        weekday: 'long',
        year: 'numeric',
        month: 'long',
        day: 'numeric'
      })
    })

    const formatCurrency = (amount) => {
      return new Intl.NumberFormat('en-US', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
      }).format(amount || 0)
    }

    const fetchStats = async () => {
      try {
        const response = await axios.get('/api/invoices-statistics')
        stats.value = response.data
      } catch (error) {
        console.error('Failed to fetch statistics:', error)
      }
    }

    onMounted(() => {
      fetchStats()
    })

    return {
      stats,
      userName,
      userRole,
      currentDate,
      formatCurrency
    }
  }
}
</script>

<style scoped>
.text-xs {
  font-size: 0.75rem;
}

.font-weight-bold {
  font-weight: 700;
}

.text-gray-800 {
  color: #5a5c69;
}

.text-gray-300 {
  color: #dddfeb;
}

.fa-2x {
  font-size: 2em;
}

.bi {
  font-size: 2rem;
  color: #dddfeb;
}
</style>