import api from './api'

export const invoiceService = {
  // Get all invoices with filters
  async getInvoices(params = {}) {
    try {
      const response = await api.get('/invoices', { params })
      return response.data
    } catch (error) {
      console.error('Get invoices error:', error)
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
      
      const response = await api.get(`/invoices?${params}`)
      return response.data
    } catch (error) {
      throw error.response?.data || { message: 'Error al obtener facturas' }
    }
  },

  // Get single invoice
  async getById(id) {
    try {
      const response = await api.get(`/invoices/${id}`)
      return response.data
    } catch (error) {
      throw error.response?.data || { message: 'Error al obtener factura' }
    }
  },

  // Create new invoice
  async create(invoiceData) {
    try {
      const response = await api.post('/invoices', invoiceData)
      return response.data
    } catch (error) {
      throw error.response?.data || { message: 'Error al crear factura' }
    }
  },

  // Update invoice
  async update(id, invoiceData) {
    try {
      const response = await api.put(`/invoices/${id}`, invoiceData)
      return response.data
    } catch (error) {
      throw error.response?.data || { message: 'Error al actualizar factura' }
    }
  },

  // Delete invoice
  async delete(id) {
    try {
      const response = await api.delete(`/invoices/${id}`)
      return response.data
    } catch (error) {
      throw error.response?.data || { message: 'Error al eliminar factura' }
    }
  },

  // Change invoice status
  async changeStatus(id, status) {
    try {
      const response = await api.post(`/invoices/${id}/change-status`, { status })
      return response.data
    } catch (error) {
      throw error.response?.data || { message: 'Error al cambiar estado de factura' }
    }
  },

  // Mark invoice as paid
  async markAsPaid(id) {
    try {
      const response = await api.post(`/invoices/${id}/mark-as-paid`)
      return response.data
    } catch (error) {
      throw error.response?.data || { message: 'Error al marcar factura como pagada' }
    }
  },

  // Get invoice edit permissions
  async getEditPermissions(id) {
    try {
      const response = await api.get(`/invoices/${id}/edit-permissions`)
      return response.data
    } catch (error) {
      throw error.response?.data || { message: 'Error al obtener permisos de edición' }
    }
  },

  // Download invoice PDF
  async downloadPDF(id) {
    try {
      const response = await api.get(`/invoices/${id}/pdf`, {
        responseType: 'blob'
      })
      // Validar tipo de archivo recibido
      const contentType = response.headers['content-type']
      if (!contentType || !contentType.includes('application/pdf') || !response.data) {
        throw { message: 'No se recibió un PDF válido para descargar.' }
      }
      const blob = new Blob([response.data], { type: 'application/pdf' })
      if (blob.size === 0) {
        throw { message: 'El archivo PDF está vacío.' }
      }
      const url = window.URL.createObjectURL(blob)
      const link = document.createElement('a')
      link.style.display = 'none'
      link.href = url
      link.download = `factura-${id}.pdf`
      document.body.appendChild(link)
      link.click()
      setTimeout(() => {
        document.body.removeChild(link)
        window.URL.revokeObjectURL(url)
      }, 100)
      return true
    } catch (error) {
      throw error?.message || error.response?.data || { message: 'Error al descargar PDF' }
    }
  },

  // Mark invoice as sent
  async markAsSent(id) {
    try {
      const response = await api.post(`/invoices/${id}/mark-as-sent`)
      return response.data
    } catch (error) {
      throw error.response?.data || { message: 'Error al marcar factura como enviada' }
    }
  },

  // Cancel invoice
  async cancel(id) {
    try {
      const response = await api.post(`/invoices/${id}/cancel`)
      return response.data
    } catch (error) {
      throw error.response?.data || { message: 'Error al cancelar factura' }
    }
  },

  // Get invoice statistics
  async getStatistics() {
    try {
      const response = await api.get('/invoices-statistics')
      return response.data
    } catch (error) {
      throw error.response?.data || { message: 'Error al obtener estadísticas' }
    }
  },

  // Status options
  getStatusOptions() {
    return [
      { value: 'draft', label: 'Borrador', color: 'gray' },
      { value: 'sent', label: 'Enviada', color: 'blue' },
      { value: 'paid', label: 'Pagada', color: 'green' },
      { value: 'overdue', label: 'Vencida', color: 'red' },
      { value: 'cancelled', label: 'Cancelada', color: 'red' }
    ]
  },

  // Get status label
  getStatusLabel(status) {
    const statusOptions = this.getStatusOptions()
    const option = statusOptions.find(opt => opt.value === status)
    return option ? option.label : status
  },

  // Get status color
  getStatusColor(status) {
    const statusOptions = this.getStatusOptions()
    const option = statusOptions.find(opt => opt.value === status)
    return option ? option.color : 'gray'
  },

  // Mark invoice as paid
  async markAsPaid(id) {
    try {
      const response = await api.post(`/invoices/${id}/mark-as-paid`)
      return response.data
    } catch (error) {
      throw error.response?.data || { message: 'Error al marcar factura como pagada' }
    }
  },

  // Download PDF (fixed for proper file download)
  async downloadPDF(id) {
    try {
      // El token se agrega automáticamente por el interceptor de api.js
      const response = await api.get(`/invoices/${id}/pdf`, {
        responseType: 'blob'
      })
      // Validar tipo de archivo recibido
      const contentType = response.headers['content-type']
      if (!contentType || !contentType.includes('application/pdf') || !response.data) {
        throw { message: 'No se recibió un PDF válido para descargar.' }
      }
      const blob = new Blob([response.data], { type: 'application/pdf' })
      if (blob.size === 0) {
        throw { message: 'El archivo PDF está vacío.' }
      }
      const url = window.URL.createObjectURL(blob)
      const link = document.createElement('a')
      link.style.display = 'none'
      link.href = url
      link.download = `factura-${id}.pdf`
      document.body.appendChild(link)
      link.click()
      setTimeout(() => {
        document.body.removeChild(link)
        window.URL.revokeObjectURL(url)
      }, 100)
      return true
    } catch (error) {
      throw error?.message || error.response?.data || { message: 'Error al descargar PDF' }
    }
  }
}