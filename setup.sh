#!/bin/bash

echo "🚀 Configurando Sistema de Facturación..."
echo "========================================="

# Backend setup
echo "📦 Configurando Backend (Laravel 12)..."
cd backend

# Copy environment file
if [ ! -f .env ]; then
    cp .env.example .env
    echo "✅ Archivo .env creado"
else
    echo "⚠️  Archivo .env ya existe"
fi

# Install dependencies
echo "📥 Instalando dependencias de Composer..."
composer install

# Generate application key
echo "🔑 Generando clave de aplicación..."
php artisan key:generate

# Create storage link
echo "🔗 Creando enlace de storage..."
php artisan storage:link

# Database setup
echo "🗄️  Configurando base de datos..."
read -p "¿Deseas ejecutar las migraciones? (y/N): " run_migrations
if [[ $run_migrations =~ ^[Yy]$ ]]; then
    php artisan migrate
    echo "✅ Migraciones ejecutadas"
    
    read -p "¿Deseas ejecutar los seeders para datos de prueba? (y/N): " run_seeders
    if [[ $run_seeders =~ ^[Yy]$ ]]; then
        php artisan db:seed
        echo "✅ Seeders ejecutados"
    fi
fi

# Frontend setup
echo "🎨 Configurando Frontend (Vue 3)..."
cd ../frontend

# Install dependencies
echo "📥 Instalando dependencias de npm..."
npm install

echo "🎉 ¡Configuración completada!"
echo ""
echo "Para iniciar el proyecto:"
echo "Backend:  cd backend && php artisan serve"
echo "Frontend: cd frontend && npm run dev"
echo ""
echo "URLs por defecto:"
echo "Backend API: http://localhost:8000"
echo "Frontend:    http://localhost:5173"
echo ""
echo "Credenciales de prueba:"
echo "Admin:    admin@test.com / password"
echo "Usuario:  user@test.com / password"