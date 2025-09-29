// Utility functions for invoice status management

export const statusLabels = {
  draft: 'Borrador',
  pending: 'Pendiente', 
  sent: 'Enviada',
  paid: 'Pagada',
  overdue: 'Vencida',
  cancelled: 'Cancelada'
}

export const statusClasses = {
  draft: 'bg-gray-100 text-gray-800',
  pending: 'bg-yellow-100 text-yellow-800',
  sent: 'bg-blue-100 text-blue-800', 
  paid: 'bg-green-100 text-green-800',
  overdue: 'bg-red-100 text-red-800',
  cancelled: 'bg-gray-100 text-gray-600'
}

export function getStatusText(status, dueDate = null) {
  // Check if invoice is overdue
  if (dueDate && status !== 'paid' && status !== 'cancelled') {
    const today = new Date()
    const due = new Date(dueDate)
    if (due < today) {
      return statusLabels.overdue
    }
  }
  
  return statusLabels[status] || status.charAt(0).toUpperCase() + status.slice(1)
}

export function getStatusClass(status, dueDate = null) {
  // Check if invoice is overdue
  if (dueDate && status !== 'paid' && status !== 'cancelled') {
    const today = new Date()
    const due = new Date(dueDate)
    if (due < today) {
      return statusClasses.overdue
    }
  }
  
  return statusClasses[status] || statusClasses.draft
}

export function isOverdue(dueDate) {
  if (!dueDate) return false
  const today = new Date()
  const due = new Date(dueDate)
  return due < today
}