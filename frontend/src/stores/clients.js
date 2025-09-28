import { defineStore } from 'pinia'
import axios from 'axios'

export const useClientsStore = defineStore('clients', {
  state: () => ({
    clients: [],
    activeClients: [],
    currentClient: null,
    pagination: null,
    loading: false,
    error: null,
    filters: {
      search: '',
      is_active: '',
      document_type: ''
    }
  }),

  getters: {
    totalClients: (state) => state.pagination?.total || 0,
    hasClients: (state) => state.clients.length > 0
  },

  actions: {
    async fetchClients(page = 1, perPage = 15) {
      try {
        this.loading = true
        this.error = null
        
        const params = {
          page,
          per_page: perPage,
          ...this.filters
        }
        
        // Remove empty filters
        Object.keys(params).forEach(key => {
          if (params[key] === '' || params[key] === null) {
            delete params[key]
          }
        })
        
        const response = await axios.get('/api/clients', { params })
        
        this.clients = response.data.data
        this.pagination = {
          current_page: response.data.current_page,
          last_page: response.data.last_page,
          per_page: response.data.per_page,
          total: response.data.total,
          from: response.data.from,
          to: response.data.to
        }
        
        return response.data
      } catch (error) {
        this.error = error.response?.data?.message || 'Failed to fetch clients'
        throw error
      } finally {
        this.loading = false
      }
    },

    async fetchActiveClients() {
      try {
        const response = await axios.get('/api/clients-active')
        this.activeClients = response.data
        return response.data
      } catch (error) {
        console.error('Failed to fetch active clients:', error)
        return []
      }
    },

    async fetchClient(id) {
      try {
        this.loading = true
        this.error = null
        
        const response = await axios.get(`/api/clients/${id}`)
        this.currentClient = response.data
        
        return response.data
      } catch (error) {
        this.error = error.response?.data?.message || 'Failed to fetch client'
        throw error
      } finally {
        this.loading = false
      }
    },

    async createClient(clientData) {
      try {
        this.loading = true
        this.error = null
        
        const response = await axios.post('/api/clients', clientData)
        
        // Refresh clients list
        await this.fetchClients()
        
        return response.data
      } catch (error) {
        this.error = error.response?.data?.message || 'Failed to create client'
        throw error
      } finally {
        this.loading = false
      }
    },

    async updateClient(id, clientData) {
      try {
        this.loading = true
        this.error = null
        
        const response = await axios.put(`/api/clients/${id}`, clientData)
        
        // Update client in current list
        const index = this.clients.findIndex(client => client.id === id)
        if (index !== -1) {
          this.clients[index] = response.data.client
        }
        
        return response.data
      } catch (error) {
        this.error = error.response?.data?.message || 'Failed to update client'
        throw error
      } finally {
        this.loading = false
      }
    },

    async deleteClient(id) {
      try {
        this.loading = true
        this.error = null
        
        await axios.delete(`/api/clients/${id}`)
        
        // Remove client from current list
        this.clients = this.clients.filter(client => client.id !== id)
        
        return true
      } catch (error) {
        this.error = error.response?.data?.message || 'Failed to delete client'
        throw error
      } finally {
        this.loading = false
      }
    },

    async toggleClientStatus(id) {
      try {
        this.loading = true
        this.error = null
        
        const response = await axios.post(`/api/clients/${id}/toggle-status`)
        
        // Update client in current list
        const index = this.clients.findIndex(client => client.id === id)
        if (index !== -1) {
          this.clients[index] = response.data.client
        }
        
        return response.data
      } catch (error) {
        this.error = error.response?.data?.message || 'Failed to toggle client status'
        throw error
      } finally {
        this.loading = false
      }
    },

    setFilters(newFilters) {
      this.filters = { ...this.filters, ...newFilters }
    },

    clearFilters() {
      this.filters = {
        search: '',
        is_active: '',
        document_type: ''
      }
    },

    clearError() {
      this.error = null
    }
  }
})