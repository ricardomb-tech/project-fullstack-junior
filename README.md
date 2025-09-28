# Billing Application - Laravel 12 + Vue 3

A full-stack billing application built with Laravel 12 (PHP 8.2) and Vue 3, featuring complete CRUD operations for invoices, clients, and users.

## Features

### Backend (Laravel 12)
- ✅ RESTful API with authentication using Laravel Sanctum
- ✅ Modular architecture with service layer
- ✅ Role-based permissions and authorization
- ✅ Database migrations for all entities
- ✅ Data validation and business logic
- ✅ SQLite database for development

### Frontend (Vue 3)
- ✅ Single-page application (SPA) with Vue Router
- ✅ State management with Pinia
- ✅ HTTP client with Axios
- ✅ Responsive design with Tailwind CSS
- ✅ Form validation with vee-validate
- ✅ Authentication pages (Login/Register)
- ✅ Dashboard with navigation

### Screens Available
- ✅ Login and Registration
- ✅ Home Dashboard
- 🚧 Invoice List (with filters and pagination)
- 🚧 Invoice Create/Edit Form
- 🚧 Invoice Detail View
- 🚧 Client List (with filters and pagination)
- 🚧 Client Create/Edit Form
- 🚧 User List (with filters and pagination)

## Data Models

### Users
- `name` - Full name
- `email` - Email address
- `password` - Encrypted password

### Clients
- `full_name` - Client's full name
- `document_type` - Type of document (CC, NIT, etc.)
- `document_number` - Document number
- `email` - Client email
- `phone` - Phone number

### Invoices
- `client_id` - Reference to client
- `invoice_number` - Unique invoice number
- `description` - Invoice description
- `issue_date` - Date of issue
- `due_date` - Payment due date
- `total_amount` - Total amount
- `status` - Status (pending, paid, overdue)
- `attachment_path` - Optional file attachment

### Invoice Items
- `invoice_id` - Reference to invoice
- `name` - Item name/description
- `quantity` - Item quantity
- `tax_rate` - Tax rate (19% by default)

## Project Structure

```
├── backend/           # Laravel 12 API
│   ├── app/
│   │   ├── Http/Controllers/
│   │   ├── Models/
│   │   └── Services/
│   ├── database/
│   │   └── migrations/
│   └── routes/
└── frontend/          # Vue 3 SPA
    ├── src/
    │   ├── components/
    │   ├── views/
    │   ├── router/
    │   ├── stores/
    │   └── services/
    └── public/
```

## Installation & Setup

### Prerequisites
- PHP 8.2+
- Composer
- Node.js 18+
- NPM

### Backend Setup
1. Navigate to backend directory:
   ```bash
   cd backend
   ```

2. Install PHP dependencies:
   ```bash
   composer install
   ```

3. Copy environment file:
   ```bash
   cp .env.example .env
   ```

4. Generate application key:
   ```bash
   php artisan key:generate
   ```

5. Run database migrations:
   ```bash
   php artisan migrate
   ```

6. Start the Laravel development server:
   ```bash
   php artisan serve
   ```

The API will be available at `http://localhost:8000`

### Frontend Setup
1. Navigate to frontend directory:
   ```bash
   cd frontend
   ```

2. Install Node dependencies:
   ```bash
   npm install
   ```

3. Start the development server:
   ```bash
   npm run dev
   ```

The frontend will be available at `http://localhost:3000`

## Environment Variables

### Backend (.env)
- `APP_NAME` - Application name
- `APP_URL` - Backend URL (http://localhost:8000)
- `DB_CONNECTION` - Database connection (sqlite)
- `DB_DATABASE` - Database file path

### Frontend
The frontend uses Vite proxy configuration to connect to the backend API.

## Development

### Running Tests
```bash
# Backend tests
cd backend
php artisan test

# Frontend tests (when available)
cd frontend
npm run test
```

### Building for Production
```bash
# Frontend build
cd frontend
npm run build

# Backend optimization
cd backend
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

## API Endpoints

### Authentication
- `POST /api/auth/register` - User registration
- `POST /api/auth/login` - User login
- `GET /api/auth/user` - Get authenticated user
- `POST /api/auth/logout` - User logout

### Invoices
- `GET /api/invoices` - List invoices
- `POST /api/invoices` - Create invoice
- `GET /api/invoices/{id}` - Get invoice details
- `PUT /api/invoices/{id}` - Update invoice
- `DELETE /api/invoices/{id}` - Delete invoice

### Clients
- `GET /api/clients` - List clients
- `POST /api/clients` - Create client
- `GET /api/clients/{id}` - Get client details
- `PUT /api/clients/{id}` - Update client
- `DELETE /api/clients/{id}` - Delete client

### Users
- `GET /api/users` - List users (admin only)

## License

This project is licensed under the Apache License 2.0.