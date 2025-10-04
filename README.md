# Sistema de Facturación - Aplicación Full Stack

## Licencia y uso legal

Este proyecto está protegido bajo la licencia CC BY-NC-SA 4.0. El uso comercial está estrictamente prohibido salvo autorización expresa del autor (Rik4rd0). Para cualquier uso comercial, contacte previamente al autor.

Un sistema completo de gestión de facturas y clientes construido con Laravel 12 (backend) y Vue 3 (frontend). Esta aplicación ofrece operaciones CRUD completas para gestionar clientes, facturas y usuarios con control de acceso basado en roles.

## 🚀 Características Principales

### Backend (Laravel 12 + Sanctum)
- **Autenticación y Autorización**: Laravel Sanctum para autenticación por tokens API
- **API RESTful Completa**: 34 endpoints con códigos de estado HTTP apropiados
- **Arquitectura Modular**: Repository Pattern + Service Layer + Form Requests
- **Base de Datos**: Modelos con relaciones (User, Client, Invoice, InvoiceItem, InvoiceAttachment)
- **Validación Robusta**: Form Requests para validación completa en español
- **Seeders Completos**: Datos de prueba con contexto colombiano (IVA, tipos de documento)
- **Características Avanzadas**: Caché Redis, logging de eventos, comandos Artisan
- **Roles y Permisos**: Admin y Usuario con permisos apropiados

### Frontend (Vue 3 + Vue Router + Pinia + Tailwind CSS)
- **Aplicación de Página Única**: Vue 3 con Composition API
- **Gestión de Estado**: Stores Pinia para estado centralizado
- **Enrutamiento**: Vue Router con guardias de autenticación
- **Diseño Responsivo**: Tailwind CSS para interfaz mobile-first
- **Componentes Reutilizables**: Layout, DataTable, Modal, Pagination, Toast
- **Vistas de Autenticación**: Login y registro modernos
- **Dashboard**: Estadísticas y acciones rápidas
- **Interfaces CRUD**: Interfaces completas para gestionar todas las entidades

### Funcionalidad Principal
- **Gestión de Clientes**: Crear, editar, eliminar y gestionar información de clientes
- **Gestión de Facturas**: Crear, editar, seguir estado y gestionar pagos
- **Gestión de Usuarios**: Creación y gestión de usuarios (solo admin)
- **Filtrado y Búsqueda**: Opciones de filtrado avanzadas para todas las entidades
- **Seguimiento de Estados**: Estados de factura (borrador, enviada, pagada, vencida, cancelada)
- **Archivos Adjuntos**: Sistema de carga de archivos para facturas
- **Auditoría**: Logging automático de cambios de estado
- **Statistics Dashboard**: Overview of business metrics and KPIs

## 🛠️ Technology Stack

### Backend
- **Laravel 12**: Latest PHP framework with robust features
- **Laravel Sanctum**: API authentication
- **PosgreSQl**: Lightweight database for development
- **PHP 8.3**: Modern PHP features and performance

### Frontend
- **Vue 3**: Progressive JavaScript framework with Composition API
- **Vue Router 4**: Client-side routing
- **Pinia**: Modern state management
- **Bootstrap 5**: CSS framework for responsive design
- **Bootstrap Icons**: Comprehensive icon library
- **Axios**: HTTP client for API communication
- **Vite**: Fast build tool and development server

## 📁 Project Structure

```
prueba-tecnica-igmcolombia-fullstack-junior/
├── backend/                       # API y lógica de negocio (Laravel)
│   ├── app/
│   │   ├── Console/Commands/      # Comandos Artisan personalizados
│   │   ├── Events/                # Eventos del sistema
│   │   ├── Http/
│   │   │   ├── Controllers/       # Controladores API y web
│   │   │   ├── Middleware/        # Middlewares personalizados
│   │   │   └── Requests/          # Validaciones de formularios
│   │   ├── Listeners/             # Listeners para eventos
│   │   ├── Models/                # Modelos Eloquent (User, Client, Invoice...)
│   │   ├── Providers/             # Service Providers
│   │   ├── Repositories/          # Repositorios y contratos
│   │   └── Services/              # Lógica de negocio (servicios)
│   ├── bootstrap/                 # Bootstrap y caché
│   ├── config/                    # Configuración del sistema
│   ├── database/
│   │   ├── factories/             # Factories para tests
│   │   ├── migrations/            # Migraciones de base de datos
│   │   └── seeders/               # Seeders de datos
│   ├── public/                    # Archivos públicos (index.php, imágenes)
│   ├── resources/
│   │   ├── css/                   # Estilos
│   │   ├── js/                    # Scripts
│   │   └── views/                 # Vistas Blade
│   ├── routes/
│   │   ├── api.php                # Rutas API
│   │   ├── console.php            # Rutas de consola
│   │   └── web.php                # Rutas web
│   ├── storage/                   # Archivos y logs
│   ├── tests/                     # Pruebas unitarias y funcionales
│   └── vendor/                    # Dependencias Composer
├── frontend/                      # Aplicación SPA (Vue 3)
│   ├── src/
│   │   ├── assets/                # Imágenes y estilos
│   │   ├── components/            # Componentes Vue reutilizables
│   │   ├── composables/           # Composables Vue
│   │   ├── router/                # Configuración de rutas
│   │   ├── services/              # Servicios para API
│   │   ├── stores/                # Pinia stores (estado)
│   │   ├── utils/                 # Utilidades
│   │   └── views/                 # Vistas principales
│   ├── public/                    # Archivos públicos
│   ├── index.html                 # Entrada principal
│   ├── package.json               # Dependencias npm
│   ├── postcss.config.js          # Configuración PostCSS
│   ├── tailwind.config.js         # Configuración Tailwind
│   └── vite.config.js             # Configuración Vite
├── LICENSE                        # Licencia
├── README.md                      # Documentación principal
├── setup.bat                      # Script de setup Windows
├── setup.sh                       # Script de setup Linux/Mac
```

## 🚀 Getting Started

### Prerequisites
- PHP 8.2 or higher
- Composer
- Node.js 18+ and npm
- SQLite (for development)

### Backend Setup

1. **Navigate to backend directory**:
   ```bash
   cd backend
   ```

2. **Install PHP dependencies**:
   ```bash
   composer install
   ```

3. **Environment configuration**:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Database setup**:
   ```bash
   php artisan migrate:fresh --seed
   ```

5. **Start the Laravel development server**:
   ```bash
   php artisan serve
   ```

The API will be available at `http://localhost:8000`

### Frontend Setup

1. **Navigate to frontend directory**:
   ```bash
   cd frontend
   ```

2. **Install dependencies**:
   ```bash
   npm install
   ```

3. **Start the development server**:
   ```bash
   npm run dev
   ```

The frontend will be available at `http://localhost:5173`

## 🔐 Demo Credentials

The application comes with pre-seeded demo accounts:

### Admin Account
- **Email**: admin@example.com
- **Password**: password
- **Permissions**: Full access to all features including user management

### Regular User Account
- **Email**: user@example.com
- **Password**: password
- **Permissions**: Access to clients and invoices management

## 📋 API Endpoints

### Authentication
- `POST /api/auth/login` - User login
- `POST /api/auth/register` - User registration
- `POST /api/auth/logout` - User logout
- `GET /api/auth/user` - Get authenticated user

### Clients
- `GET /api/clients` - List clients (with filtering)
- `POST /api/clients` - Create client
- `GET /api/clients/{id}` - Get client details
- `PUT /api/clients/{id}` - Update client
- `DELETE /api/clients/{id}` - Delete client
- `POST /api/clients/{id}/toggle-status` - Toggle client status

### Invoices
- `GET /api/invoices` - List invoices (with filtering)
- `POST /api/invoices` - Create invoice
- `GET /api/invoices/{id}` - Get invoice details
- `PUT /api/invoices/{id}` - Update invoice
- `DELETE /api/invoices/{id}` - Delete invoice
- `POST /api/invoices/{id}/change-status` - Change invoice status
- `GET /api/invoices-statistics` - Get invoice statistics

### Users (Admin Only)
- `GET /api/users` - List users
- `POST /api/users` - Create user
- `GET /api/users/{id}` - Get user details
- `PUT /api/users/{id}` - Update user
- `DELETE /api/users/{id}` - Delete user

## 🎨 User Interface

The application features a modern, responsive design with:

- **Professional Dashboard**: Overview of key metrics and quick actions
- **Intuitive Navigation**: Clear menu structure with role-based access
- **Responsive Design**: Works seamlessly on desktop, tablet, and mobile
- **Status Indicators**: Color-coded badges for invoice status
- **Search & Filtering**: Advanced filtering options for all data
- **Form Validation**: Real-time validation with helpful error messages

## 🧪 Testing

### Backend Testing
```bash
cd backend
php artisan test
```

### Frontend Testing
```bash
cd frontend
npm run test
```

## 🔧 Development

### Backend Development
- Follow PSR-12 coding standards
- Use service layer for business logic
- Implement proper validation in form requests
- Maintain database relationships and constraints

### Frontend Development
- Use Vue 3 Composition API
- Follow component-based architecture
- Implement proper error handling
- Maintain responsive design principles

## 📦 Build for Production

### Backend Production
1. Configure proper database settings in `.env`
2. Set `APP_ENV=production` and `APP_DEBUG=false`
3. Optimize application:
   ```bash
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   composer install --optimize-autoloader --no-dev
   ```

### Frontend Production
```bash
cd frontend
npm run build
```

## 🔒 Security Features

- **API Authentication**: Sanctum token-based authentication
- **CORS Protection**: Configured for secure cross-origin requests
- **Input Validation**: Comprehensive validation on all endpoints
- **SQL Injection Protection**: Eloquent ORM with parameter binding
- **XSS Protection**: Vue.js automatic escaping
- **Role-based Access**: Admin and user role separation

## 🌟 Key Highlights

- **Modern Architecture**: Clean separation between frontend and backend
- **Scalable Design**: Service layer architecture for easy maintenance
- **User Experience**: Intuitive interface with responsive design
- **Data Management**: Comprehensive CRUD operations with filtering
- **Authentication**: Secure token-based authentication system
- **Role Management**: Admin and user role-based access control


## 🤝 Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add some amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

## 📄 License

This project is licensed under the Apache License 2.0 - see the [LICENSE](LICENSE) file for details.

## 📞 Support

For support and questions, please open an issue in the GitHub repository.

---

## Lógica de negocio: Roles y permisos (sin incluir contador ni cliente)

### Administrador
- Acceso total al sistema excepto funciones de super admin.
- Puede gestionar usuarios: crear, editar, eliminar, activar/desactivar, cambiar roles.
- Aprueba o rechaza solicitudes de cambio de rol (por ejemplo, empleados que solicitan ser admin).
- Gestiona la configuración del sistema.
- Accede a todos los reportes y estadísticas.
- Puede ver, crear, editar, eliminar y exportar facturas y clientes.
- Cambia el estado de las facturas.
- Accede al dashboard administrativo con métricas globales.

### Empleado
- Acceso al panel de empleado.
- Puede crear y editar facturas propias.
- Gestiona clientes (crear, editar, ver).
- Ve estadísticas de ventas y reportes básicos.
- Solo puede ver y modificar sus propias facturas.
- No puede gestionar usuarios ni configuración del sistema.

---

## Documentación del proyecto

### Estructura

- **Backend:** Laravel 12, PostgreSQL, Redis, API REST, roles y permisos con Spatie.
- **Frontend:** Vue 3 + Vite, TailwindCSS, consumo de API REST.

### Variables de entorno principales

#### Backend (`.env`)
- `DB_CONNECTION=pgsql`
- `DB_HOST=127.0.0.1`
- `DB_PORT=5432`
- `DB_DATABASE=billing_db`
- `DB_USERNAME=postgres`
- `DB_PASSWORD=tu_password`
- `CACHE_DRIVER=redis`
- `REDIS_HOST=127.0.0.1`
- `REDIS_PORT=6379`
- `SANCTUM_STATEFUL_DOMAINS=localhost:5173`

#### Frontend
- No requiere variables especiales por defecto, pero puede usar `VITE_API_URL` para apuntar al backend.

### Cómo arrancar y probar el proyecto

#### 1. Backend

```bash
cd backend
cp .env.example .env
# Edita .env con tus credenciales
composer install
php artisan migrate --seed
php artisan serve --port=8001
```

#### 2. Frontend

```bash
cd frontend
npm install
npm run dev
```

#### 3. Acceso

- Backend: http://localhost:8001
- Frontend: http://localhost:5173

#### 4. Usuarios de prueba

- **Administrador:** admin@igmcolombia.com / Admin123!
- **Empleado:** empleado@igmcolombia.com / Empleado123!
- **Secundario Admin:** ricardo.garcia@igmcolombia.com / Admin123!


### Construcción

- **Backend:** Arquitectura por servicios y repositorios, autenticación con Sanctum, roles y permisos con Spatie, cache con Redis.
- **Frontend:** SPA con Vue 3, rutas protegidas por roles, consumo de API REST.

---
