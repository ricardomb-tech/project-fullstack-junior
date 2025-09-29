# Sistema de Facturación - Backend

Sistema de facturación desarrollado con Laravel 11, PostgreSQL y Redis para cacheo. Incluye autenticación con Sanctum, roles y permisos con Spatie, y arquitectura basada en repositorios y servicios.

## Características Principales

- **Autenticación segura** con Laravel Sanctum
- **Sistema de roles y permisos** usando Spatie Laravel Permission
- **Cacheo inteligente** con Redis/Database para mejor rendimiento
- **API REST** completa con documentación
- **Arquitectura limpia** con patrones Repository y Service
- **Validaciones robustas** y manejo de errores
- **Eventos y listeners** para trazabilidad
- **Comandos Artisan** personalizados

## Tecnologías Utilizadas

- **Framework:** Laravel 11
- **Base de datos:** PostgreSQL
- **Cache:** Redis (fallback a database)
- **Autenticación:** Laravel Sanctum
- **Roles/Permisos:** Spatie Laravel Permission
- **Testing:** PHPUnit
- **Documentación:** API Documentation incluida

## Configuración del Cache

El sistema incluye una implementación avanzada de cacheo con:

### Configuración Redis
```env
CACHE_DRIVER=redis
REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379
CACHE_PREFIX=billing_system
```

### Duraciones de Cache
- **Dashboard Stats:** 1 hora
- **Dashboard Summary:** 5 minutos  
- **Recent Activity:** 10 minutos
- **Statistics:** 30 minutos
- **Recent Invoices:** 10 minutos

### Comandos de Cache Disponibles

```bash
# Ver información detallada del cache
php artisan cache:info

# Probar funcionamiento del cache
php artisan cache:info --test

# Limpiar cache del dashboard
php artisan cache:clear-dashboard

# Limpiar cache general
php artisan cache:clear
```

## Sistema de Roles y Permisos

### Roles Disponibles
- **Super Admin:** Acceso total al sistema
- **Admin:** Gestión de usuarios y facturas
- **Manager:** Gestión de facturas y clientes
- **User:** Visualización de facturas propias

### Permisos Implementados
**Usuarios:** view, create, edit, delete, restore, force-delete, export  
**Clientes:** view, create, edit, delete, restore, force-delete, export  
**Facturas:** view, create, edit, delete, restore, force-delete, export, send  
**Dashboard:** view, export  
**Reportes:** view, export

## Estructura del Proyecto

```
app/
├── Console/Commands/        # Comandos Artisan personalizados
├── Events/                  # Eventos del sistema
├── Http/
│   ├── Controllers/         # Controladores API
│   ├── Middleware/          # Middleware personalizado
│   └── Requests/            # Form Requests para validación
├── Listeners/               # Listeners de eventos
├── Models/                  # Modelos Eloquent
├── Providers/               # Service Providers
├── Repositories/            # Patrón Repository
└── Services/                # Lógica de negocio
```

## API Endpoints Principales

### Autenticación
```
POST /api/register           # Registro de usuarios
POST /api/login             # Inicio de sesión
POST /api/logout            # Cerrar sesión
GET  /api/user              # Usuario actual
```

### Dashboard
```
GET /api/dashboard          # Datos del dashboard
GET /api/dashboard/stats    # Estadísticas
GET /api/dashboard/recent   # Actividad reciente
```

### Facturas
```
GET    /api/invoices        # Listar facturas
POST   /api/invoices        # Crear factura
GET    /api/invoices/{id}   # Ver factura
PUT    /api/invoices/{id}   # Actualizar factura
DELETE /api/invoices/{id}   # Eliminar factura
```

### Clientes
```
GET    /api/clients         # Listar clientes
POST   /api/clients         # Crear cliente
GET    /api/clients/{id}    # Ver cliente
PUT    /api/clients/{id}    # Actualizar cliente
DELETE /api/clients/{id}    # Eliminar cliente
```

## Instalación y Configuración

1. **Instalar dependencias**
   ```bash
   composer install
   ```

2. **Configurar entorno**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

3. **Configurar base de datos**
   ```bash
   php artisan migrate
   php artisan db:seed
   ```

4. **Configurar permisos**
   ```bash
   php artisan db:seed --class=RolesAndPermissionsSeeder
   ```

5. **Instalar Redis (opcional)**
   - Windows: Descargar desde GitHub releases
   - Linux: `sudo apt-get install redis-server`
   - macOS: `brew install redis`

## Comandos Útiles

```bash
# Limpiar y regenerar cache
php artisan optimize:clear
php artisan config:cache

# Ver rutas API
php artisan route:list --path=api

# Ejecutar pruebas
php artisan test

# Ver información del cache
php artisan cache:info --test
```

## Desarrollo y Testing

El proyecto incluye pruebas unitarias y de integración. Para ejecutar las pruebas:

```bash
# Todas las pruebas
php artisan test

# Pruebas específicas
php artisan test --filter=AuthTest
php artisan test --filter=InvoiceTest
```

## Documentación API

La documentación completa de la API está disponible en `API_DOCUMENTATION.md` con ejemplos de requests y responses para todos los endpoints.

## Rendimiento y Optimización

- **Cache inteligente** con invalidación automática
- **Eager loading** para evitar consultas N+1
- **Índices de base de datos** optimizados
- **Middleware de autenticación** eficiente
- **Compresión de respuestas** API

## Seguridad

- Validación de entrada robusta
- Protección CSRF
- Rate limiting en API
- Logs de actividad
- Sanitización de datos
- Middleware de autorización

## Licencia

Este proyecto está bajo la licencia MIT.
