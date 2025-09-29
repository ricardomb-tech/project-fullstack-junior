import api from './api'

export const clientService = {
  // Get all clients with filters
  async getClients(params = {}) {
    try {
      const response = await api.get('/clients', { params })
      return response.data
    } catch (error) {
      console.error('Get clients error:', error)
      throw error
    }
  },

  async getAll(filters = {}, page = 1, perPage = 15) {
    try {
      const params = new URLSearchParams({
        page,
        per_page: perPage,
        ...filters
      })
      
      const response = await api.get(`/clients?${params}`)
      return response.data
    } catch (error) {
      throw error.response?.data || { message: 'Error al obtener clientes' }
    }
  },

  // Get single client
  async getById(id) {
    try {
      const response = await api.get(`/clients/${id}`)
      return response.data.data || response.data
    } catch (error) {
      throw error.response?.data || { message: 'Error al obtener cliente' }
    }
  },

  // Create new client
  async create(clientData) {
    try {
      const response = await api.post('/clients', clientData)
      return response.data
    } catch (error) {
      throw error.response?.data || { message: 'Error al crear cliente' }
    }
  },

  // Update client
  async update(id, clientData) {
    try {
      const response = await api.put(`/clients/${id}`, clientData)
      return response.data
    } catch (error) {
      throw error.response?.data || { message: 'Error al actualizar cliente' }
    }
  },

  // Delete client
  async delete(id) {
    try {
      const response = await api.delete(`/clients/${id}`)
      return response.data
    } catch (error) {
      throw error.response?.data || { message: 'Error al eliminar cliente' }
    }
  },

  // Toggle client status
  async toggleStatus(id) {
    try {
      const response = await api.post(`/clients/${id}/toggle-status`)
      return response.data
    } catch (error) {
      throw error.response?.data || { message: 'Error al cambiar estado del cliente' }
    }
  },

  // Update client status
  async updateClientStatus(id, isActive) {
    try {
      const response = await api.patch(`/clients/${id}/status`, {
        is_active: isActive
      })
      return response.data
    } catch (error) {
      throw error.response?.data || { message: 'Error al actualizar estado del cliente' }
    }
  },

  // Get active clients for dropdown
  async getActiveClients() {
    try {
      const response = await api.get('/clients-active')
      return response.data
    } catch (error) {
      throw error.response?.data || { message: 'Error al obtener clientes activos' }
    }
  },

  // Document type options
  getDocumentTypes() {
    return [
      { value: 'cedula', label: 'Cédula de Ciudadanía' },
      { value: 'cedula_extranjeria', label: 'Cédula de Extranjería' },
      { value: 'nit', label: 'NIT' },
      { value: 'pasaporte', label: 'Pasaporte' },
      { value: 'registro_civil', label: 'Registro Civil' }
    ]
  },

  // Get document type label
  getDocumentTypeLabel(type) {
    const types = this.getDocumentTypes()
    const docType = types.find(t => t.value === type)
    return docType ? docType.label : type
  },

  // Validate client data
  validateClient(clientData) {
    const errors = {}

    if (!clientData.name || clientData.name.trim().length < 2) {
      errors.name = 'El nombre es requerido y debe tener al menos 2 caracteres'
    }

    if (!clientData.document_type) {
      errors.document_type = 'El tipo de documento es requerido'
    }

    if (!clientData.document_number || clientData.document_number.trim().length < 3) {
      errors.document_number = 'El número de documento es requerido'
    }

    if (clientData.email && !this.isValidEmail(clientData.email)) {
      errors.email = 'El formato del email no es válido'
    }

    return {
      isValid: Object.keys(errors).length === 0,
      errors
    }
  },

  // Email validation helper
  isValidEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/
    return emailRegex.test(email)
  },

  // Get client invoices
  async getClientInvoices(clientId, params = {}) {
    try {
      const response = await api.get(`/clients/${clientId}/invoices`, { params })
      return response.data.data || response.data || []
    } catch (error) {
      throw error.response?.data || { message: 'Error al obtener facturas del cliente' }
    }
  },

  // Get client statistics
  async getClientStats(clientId) {
    try {
      const response = await api.get(`/clients/${clientId}/stats`)
      return response.data
    } catch (error) {
      throw error.response?.data || { message: 'Error al obtener estadísticas del cliente' }
    }
  }
}