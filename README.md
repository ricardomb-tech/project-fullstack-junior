# Sistema de Facturación - Aplicación Full Stack

Un sistema completo de gestión de facturas y clientes construido con Laravel 11 (backend) y Vue 3 (frontend). Esta aplicación ofrece operaciones CRUD completas para gestionar clientes, facturas y usuarios con control de acceso basado en roles.

## 🚀 Características Principales

### Backend (Laravel 11 + Sanctum)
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
- **SQLite**: Lightweight database for development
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
billing-system/
├── backend/                    # Laravel API backend
│   ├── app/
│   │   ├── Http/
│   │   │   ├── Controllers/Api/    # API controllers
│   │   │   └── Requests/          # Form request validation
│   │   ├── Models/                # Eloquent models
│   │   └── Services/              # Business logic layer
│   ├── database/
│   │   ├── migrations/            # Database migrations
│   │   └── seeders/               # Database seeders
│   └── routes/
│       └── api.php                # API routes
└── frontend/                   # Vue 3 SPA frontend
    ├── src/
    │   ├── components/            # Reusable Vue components
    │   ├── views/                 # Page components
    │   ├── stores/                # Pinia stores
    │   ├── router/                # Vue Router configuration
    │   ├── services/              # API service layer
    │   └── assets/                # Static assets and styles
    └── public/                    # Public assets
```

## 🚀 Getting Started

### Prerequisites
- PHP 8.3 or higher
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

## 📱 Screenshots

![Dashboard](https://github.com/user-attachments/assets/b49c2e49-7d58-4686-a941-3f67ea97d12e)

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

**Built with ❤️ using Laravel 12 and Vue 3**