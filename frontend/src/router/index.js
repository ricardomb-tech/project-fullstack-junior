import { createRouter, createWebHistory } from 'vue-router'
import { useAuthStore } from '../stores/auth'

// Import views
import Login from '../views/auth/Login.vue'
import Register from '../views/auth/Register.vue'

// Layout
import AppLayout from '../components/layout/AppLayout.vue'

// Dashboard Components (Role-based)
import AdminDashboard from '../views/dashboards/AdminDashboard.vue'
import EmployeeDashboard from '../views/dashboards/EmployeeDashboard.vue'
import CustomerDashboard from '../views/dashboards/CustomerDashboard.vue'
import AccountantDashboard from '../views/dashboards/AccountantDashboard.vue'

// Fallback Dashboard
import Dashboard from '../views/dashboard/Dashboard.vue'

// Clients
import ClientsList from '../views/clients/ClientsList.vue'
import ClientForm from '../views/clients/ClientForm.vue'

// Invoices
import InvoicesList from '../views/invoices/InvoicesList.vue'
import InvoiceForm from '../views/invoices/InvoiceForm.vue'
import InvoiceDetail from '../views/invoices/InvoiceDetail.vue'

const routes = [
  {
    path: '/',
    redirect: '/dashboard'
  },
  {
    path: '/login',
    name: 'Login',
    component: Login,
    meta: { requiresGuest: true }
  },
  {
    path: '/register',
    name: 'Register',
    component: Register,
    meta: { requiresGuest: true }
  },
  // Protected routes with layout
  {
    path: '/',
    component: AppLayout,
    meta: { requiresAuth: true },
    children: [
      // Role-based dashboards
      {
        path: 'dashboard',
        name: 'Dashboard',
        component: Dashboard, // This will route based on user role
        beforeEnter: (to, from, next) => {
          const authStore = useAuthStore()
          const user = authStore.user
          
          if (!user) {
            next('/login')
            return
          }
          
          // Redirect to role-specific dashboard
          switch (user.role) {
            case 'admin':
              next('/admin/dashboard')
              break
            case 'employee':
              next('/employee/dashboard')
              break
            case 'customer':
              next('/customer/dashboard')
              break
            case 'accountant':
              next('/accountant/dashboard')
              break
            default:
              next() // Stay on general dashboard
          }
        }
      },
      
      // Admin Routes
      {
        path: 'admin',
        meta: { requiresRole: 'admin' },
        children: [
          {
            path: 'dashboard',
            name: 'AdminDashboard',
            component: AdminDashboard
          },
          {
            path: 'users',
            name: 'AdminUsers',
            component: () => import('../views/admin/UsersView.vue')
          },
          {
            path: 'role-requests',
            name: 'AdminRoleRequests',
            component: () => import('../views/admin/RoleRequestsView.vue')
          },
          {
            path: 'user-requests',
            name: 'AdminUserRequests',
            component: () => import('../views/admin/UserRequestsView.vue')
          },
          {
            path: 'reports',
            name: 'AdminReports',
            component: () => import('../views/admin/ReportsView.vue')
          },
          {
            path: 'invoices',
            name: 'AdminInvoices',
            component: () => import('../views/admin/InvoicesView.vue')
          },
          {
            path: 'invoices/:id',
            name: 'AdminInvoiceDetail',
            component: InvoiceDetail
          },
          {
            path: 'clients',
            name: 'AdminClients',
            component: ClientsList
          },
          {
            path: 'clients/create',
            name: 'AdminCreateClient',
            component: ClientForm
          },
          {
            path: 'clients/:id',
            name: 'AdminClientDetail',
            component: () => import('../views/clients/ClientDetail.vue')
          },
          {
            path: 'clients/:id/edit',
            name: 'AdminEditClient',
            component: ClientForm
          },
          {
            path: 'settings',
            name: 'AdminSettings',
            component: () => import('../views/admin/SettingsView.vue')
          }
        ]
      },
      
      // Employee Routes
      {
        path: 'employee',
        meta: { requiresRole: 'employee' },
        children: [
          {
            path: 'dashboard',
            name: 'EmployeeDashboard',
            component: EmployeeDashboard
          },
          {
            path: 'invoices',
            name: 'EmployeeInvoices',
            component: InvoicesList
          },
          {
            path: 'invoices/create',
            name: 'EmployeeCreateInvoice',
            component: InvoiceForm
          },
          {
            path: 'invoices/:id',
            name: 'EmployeeInvoiceDetail',
            component: InvoiceDetail
          },
          {
            path: 'invoices/:id/edit',
            name: 'EmployeeEditInvoice',
            component: InvoiceForm
          },
          {
            path: 'clients',
            name: 'EmployeeClients',
            component: ClientsList
          },
          {
            path: 'clients/create',
            name: 'EmployeeCreateClient',
            component: ClientForm
          },
          {
            path: 'clients/:id',
            name: 'EmployeeClientDetail',
            component: () => import('../views/clients/ClientDetail.vue')
          },
          {
            path: 'clients/:id/edit',
            name: 'EmployeeEditClient',
            component: ClientForm
          }
        ]
      },
      
      // Customer Routes
      {
        path: 'customer',
        meta: { requiresRole: 'customer' },
        children: [
          {
            path: 'dashboard',
            name: 'CustomerDashboard',
            component: CustomerDashboard
          },
          {
            path: 'invoices',
            name: 'CustomerInvoices',
            component: () => import('../views/customer/CustomerInvoices.vue')
          },
          {
            path: 'payments',
            name: 'CustomerPayments',
            component: () => import('../views/customer/CustomerPayments.vue')
          }
        ]
      },
      
      // Accountant Routes
      {
        path: 'accountant',
        meta: { requiresRole: 'accountant' },
        children: [
          {
            path: 'dashboard',
            name: 'AccountantDashboard',
            component: AccountantDashboard
          },
          {
            path: 'reports',
            name: 'AccountantReports',
            component: () => import('../views/accountant/AccountantReports.vue')
          },
          {
            path: 'reports/monthly',
            name: 'MonthlyReports',
            component: () => import('../views/accountant/MonthlyReports.vue')
          },
          {
            path: 'reports/yearly',
            name: 'YearlyReports',
            component: () => import('../views/accountant/YearlyReports.vue')
          },
          {
            path: 'reports/clients',
            name: 'ClientReports',
            component: () => import('../views/accountant/ClientReports.vue')
          }
        ]
      },
      
      // General routes (accessible by all authenticated users)
      {
        path: 'clients',
        name: 'Clients',
        component: ClientsList
      },
      {
        path: 'clients/create',
        name: 'CreateClient',
        component: ClientForm
      },
      {
        path: 'clients/:id',
        name: 'ClientDetail',
        component: () => import('../views/clients/ClientDetail.vue')
      },
      {
        path: 'clients/:id/edit',
        name: 'EditClient',
        component: ClientForm
      },
      {
        path: 'invoices',
        name: 'Invoices',
        component: InvoicesList
      },
      {
        path: 'invoices/create',
        name: 'CreateInvoice',
        component: InvoiceForm
      },
      {
        path: 'invoices/:id',
        name: 'InvoiceDetail',
        component: InvoiceDetail
      },
      {
        path: 'invoices/:id/edit',
        name: 'EditInvoice',
        component: InvoiceForm
      },
      {
        path: 'profile',
        name: 'UserProfile',
        component: () => import('../views/auth/UserProfile.vue')
      }
    ]
  }
]

const router = createRouter({
  history: createWebHistory(),
  routes
})

// Role-based access control helper
const hasRole = (user, requiredRole) => {
  if (!user || !requiredRole) return false
  
  // Admin has access to everything
  if (user.role === 'admin') return true
  
  // Exact role match
  if (user.role === requiredRole) return true
  
  // Special cases: employees can access some customer views for support
  if (requiredRole === 'customer' && user.role === 'employee') return true
  
  return false
}

// Navigation guards
router.beforeEach((to, from, next) => {
  const authStore = useAuthStore()
  
  // Check authentication
  if (to.meta.requiresAuth && !authStore.isAuthenticated) {
    next('/login')
    return
  }
  
  // Check guest-only routes
  if (to.meta.requiresGuest && authStore.isAuthenticated) {
    next('/dashboard')
    return
  }
  
  // Check role-based access
  if (to.meta.requiresRole && authStore.isAuthenticated) {
    const user = authStore.user
    const requiredRole = to.meta.requiresRole
    
    if (!hasRole(user, requiredRole)) {
      // Redirect to appropriate dashboard based on user role
      switch (user.role) {
        case 'admin':
          next('/admin/dashboard')
          break
        case 'employee':
          next('/employee/dashboard')
          break
        case 'customer':
          next('/customer/dashboard')
          break
        case 'accountant':
          next('/accountant/dashboard')
          break
        default:
          next('/dashboard')
      }
      return
    }
  }
  
  // Allow navigation
  next()
})

export default router