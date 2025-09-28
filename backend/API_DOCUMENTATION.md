# API Documentation - Sistema de Facturación

## Introducción

Esta documentación describe los endpoints disponibles en la API del sistema de facturación construido con Laravel 11.

**Base URL:** `http://localhost:8000/api`

## Autenticación

La API utiliza Laravel Sanctum para la autenticación. Después del login exitoso, se debe incluir el token en el header `Authorization: Bearer {token}` para todas las peticiones protegidas.

## Endpoints

### Autenticación

#### Registro de Usuario
- **POST** `/auth/register`
- **Body:**
```json
{
    "name": "Juan Pérez",
    "email": "juan@ejemplo.com",
    "password": "password123",
    "password_confirmation": "password123"
}
```

#### Login
- **POST** `/auth/login`
- **Body:**
```json
{
    "email": "juan@ejemplo.com", 
    "password": "password123"
}
```

#### Logout
- **POST** `/auth/logout`
- **Requiere:** Autenticación

#### Obtener Usuario Actual
- **GET** `/auth/user`
- **Requiere:** Autenticación

#### Renovar Token
- **POST** `/auth/refresh`
- **Requiere:** Autenticación

### Clientes

#### Listar Clientes
- **GET** `/clients`
- **Parámetros de consulta:** `search`, `is_active`, `document_type`, `per_page`
- **Requiere:** Autenticación

#### Crear Cliente
- **POST** `/clients`
- **Body:**
```json
{
    "name": "Empresa ABC",
    "document_type": "nit",
    "document_number": "12345678-9",
    "email": "contacto@empresaabc.com",
    "phone": "+57 300 123 4567",
    "address": "Calle 123 #45-67",
    "city": "Bogotá",
    "is_active": true
}
```

#### Ver Cliente
- **GET** `/clients/{id}`
- **Requiere:** Autenticación

#### Actualizar Cliente
- **PUT/PATCH** `/clients/{id}`
- **Requiere:** Autenticación

#### Eliminar Cliente
- **DELETE** `/clients/{id}`
- **Requiere:** Autenticación
- **Nota:** No se puede eliminar un cliente con facturas

#### Cambiar Estado del Cliente
- **POST** `/clients/{id}/toggle-status`
- **Requiere:** Autenticación

#### Obtener Clientes Activos
- **GET** `/clients-active`
- **Requiere:** Autenticación

### Facturas

#### Listar Facturas
- **GET** `/invoices`
- **Parámetros de consulta:** `search`, `status`, `client_id`, `user_id`, `date_from`, `date_to`, `per_page`
- **Requiere:** Autenticación

#### Crear Factura
- **POST** `/invoices`
- **Body:**
```json
{
    "client_id": 1,
    "invoice_number": "F-2024-001",
    "issue_date": "2024-01-15",
    "due_date": "2024-02-15",
    "status": "draft",
    "subtotal": 100000,
    "tax_amount": 19000,
    "total_amount": 119000,
    "notes": "Factura por servicios de consultoría",
    "items": [
        {
            "description": "Servicio de consultoría",
            "quantity": 10,
            "unit_price": 10000,
            "total": 100000
        }
    ]
}
```

#### Ver Factura
- **GET** `/invoices/{id}`
- **Requiere:** Autenticación

#### Actualizar Factura
- **PUT/PATCH** `/invoices/{id}`
- **Requiere:** Autenticación

#### Eliminar Factura
- **DELETE** `/invoices/{id}`
- **Requiere:** Autenticación
- **Nota:** No se pueden eliminar facturas pagadas

#### Cambiar Estado de Factura
- **POST** `/invoices/{id}/change-status`
- **Body:**
```json
{
    "status": "sent"
}
```

#### Marcar como Pagada
- **POST** `/invoices/{id}/mark-as-paid`
- **Requiere:** Autenticación

#### Marcar como Enviada
- **POST** `/invoices/{id}/mark-as-sent`
- **Requiere:** Autenticación

#### Cancelar Factura
- **POST** `/invoices/{id}/cancel`
- **Requiere:** Autenticación

#### Estadísticas de Facturas
- **GET** `/invoices-statistics`
- **Requiere:** Autenticación

### Usuarios (Solo Administradores)

#### Listar Usuarios
- **GET** `/users`
- **Parámetros de consulta:** `search`, `role`, `is_active`, `per_page`
- **Requiere:** Autenticación + Rol Admin

#### Crear Usuario
- **POST** `/users`
- **Body:**
```json
{
    "name": "Ana García",
    "email": "ana@ejemplo.com",
    "password": "password123",
    "password_confirmation": "password123",
    "role": "user"
}
```

#### Ver Usuario
- **GET** `/users/{id}`
- **Requiere:** Autenticación + Rol Admin

#### Actualizar Usuario
- **PUT/PATCH** `/users/{id}`
- **Requiere:** Autenticación + Rol Admin

#### Eliminar Usuario
- **DELETE** `/users/{id}`
- **Requiere:** Autenticación + Rol Admin
- **Nota:** No se puede eliminar usuarios con facturas o la propia cuenta

#### Cambiar Estado del Usuario
- **POST** `/users/{id}/toggle-status`
- **Requiere:** Autenticación + Rol Admin

#### Cambiar Contraseña
- **POST** `/users/{id}/change-password`
- **Body:**
```json
{
    "password": "newpassword123",
    "password_confirmation": "newpassword123"
}
```

#### Estadísticas del Usuario
- **GET** `/users/{id}/statistics`
- **Requiere:** Autenticación + Rol Admin

## Estados de Facturas

- `draft`: Borrador
- `sent`: Enviada
- `paid`: Pagada
- `overdue`: Vencida
- `cancelled`: Cancelada

## Roles de Usuario

- `admin`: Administrador (acceso completo)
- `user`: Usuario normal (gestión de facturas y clientes)

## Códigos de Respuesta

- `200`: Éxito
- `201`: Creado exitosamente
- `400`: Error de validación o lógica de negocio
- `401`: No autenticado
- `403`: Acceso denegado
- `404`: Recurso no encontrado
- `422`: Error de validación
- `500`: Error interno del servidor

## Estructura de Respuestas

### Respuesta Exitosa
```json
{
    "message": "Operación realizada exitosamente",
    "data": { ... }
}
```

### Respuesta con Error
```json
{
    "message": "Descripción del error",
    "error": "Detalles técnicos del error",
    "errors": { ... } // Solo para errores de validación
}
```

### Respuesta Paginada
```json
{
    "message": "Datos obtenidos exitosamente",
    "data": {
        "data": [...],
        "current_page": 1,
        "per_page": 15,
        "total": 100,
        "last_page": 7,
        "links": { ... }
    }
}
```
