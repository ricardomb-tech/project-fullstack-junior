import api from './api'

export const dashboardService = {
  async getDashboardData() {
    try {
      const response = await api.get('/dashboard')
      return response.data
    } catch (error) {
      console.error('Dashboard service error:', error)
      throw error
    }
  },
  
  async getStats() {
    try {
      const response = await api.get('/dashboard/stats')
      return response.data
    } catch (error) {
      console.error('Stats service error:', error)
      throw error
    }
  },
  
  async getRecentInvoices(limit = 5) {
    try {
      const response = await api.get(`/dashboard/recent-invoices?limit=${limit}`)
      return response.data
    } catch (error) {
      console.error('Recent invoices service error:', error)
      throw error
    }
  },
  
  async getRecentActivity(limit = 10) {
    try {
      const response = await api.get(`/dashboard/recent-activity?limit=${limit}`)
      return response.data
    } catch (error) {
      console.error('Recent activity service error:', error)
      throw error
    }
  }
}