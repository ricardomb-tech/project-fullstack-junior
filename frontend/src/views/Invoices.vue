<template>
  <div class="invoices">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h1 class="h3 mb-0">Invoices</h1>
      <router-link to="/invoices/create" class="btn btn-primary">
        <i class="bi bi-plus-circle me-2"></i>
        Create Invoice
      </router-link>
    </div>

    <div class="card">
      <div class="card-body">
        <div class="text-center py-5">
          <i class="bi bi-receipt display-1 text-muted"></i>
          <h3 class="mt-3">Invoice Management</h3>
          <p class="text-muted">This view will show the invoices list with filtering, status management, and CRUD operations.</p>
          <p class="text-info">Implementation in progress...</p>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'Invoices'
}
</script>