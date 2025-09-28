import { createRouter, createWebHistory } from 'vue-router'
import { useAuthStore } from '../stores/auth'

// Import views
import Login from '../views/auth/Login.vue'
import Register from '../views/auth/Register.vue'

// Layout
import AppLayout from '../components/layout/AppLayout.vue'

// Dashboard
import Dashboard from '../views/dashboard/Dashboard.vue'

// Clients
import ClientsList from '../views/clients/ClientsList.vue'
import ClientForm from '../views/clients/ClientForm.vue'

// Invoices
import InvoicesList from '../views/invoices/InvoicesList.vue'
import InvoiceForm from '../views/invoices/InvoiceForm.vue'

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
      {
        path: 'dashboard',
        name: 'Dashboard',
        component: Dashboard
      },
      // Clients routes
      {
        path: 'clients',
        name: 'ClientsList',
        component: ClientsList
      },
      {
        path: 'clients/create',
        name: 'CreateClient',
        component: ClientForm
      },
      {
        path: 'clients/:id/edit',
        name: 'EditClient',
        component: ClientForm
      },
      {
        path: 'clients/:id',
        name: 'ClientDetail',
        component: () => import('../views/clients/ClientDetail.vue')
      },
      // Invoices routes
      {
        path: 'invoices',
        name: 'InvoicesList',
        component: InvoicesList
      },
      {
        path: 'invoices/create',
        name: 'CreateInvoice',
        component: InvoiceForm
      },
      {
        path: 'invoices/:id/edit',
        name: 'EditInvoice',
        component: InvoiceForm
      },
      {
        path: 'invoices/:id',
        name: 'InvoiceDetail',
        component: () => import('../views/invoices/InvoiceDetail.vue')
      },
      // Profile route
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

// Navigation guards
router.beforeEach((to, from, next) => {
  const authStore = useAuthStore()
  
  if (to.meta.requiresAuth && !authStore.isAuthenticated) {
    next('/login')
  } else if (to.meta.requiresGuest && authStore.isAuthenticated) {
    next('/dashboard')
  } else if (to.meta.requiresAdmin && !authStore.isAdmin) {
    next('/dashboard')
  } else {
    next()
  }
})

export default router