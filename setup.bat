@echo off
echo 🚀 Configurando Sistema de Facturación...
echo =========================================

REM Backend setup
echo 📦 Configurando Backend (Laravel 12)...
cd backend

REM Copy environment file
if not exist .env (
    copy .env.example .env
    echo ✅ Archivo .env creado
) else (
    echo ⚠️  Archivo .env ya existe
)

REM Install dependencies
echo 📥 Instalando dependencias de Composer...
composer install

REM Generate application key
echo 🔑 Generando clave de aplicación...
php artisan key:generate

REM Create storage link
echo 🔗 Creando enlace de storage...
php artisan storage:link

REM Database setup
echo 🗄️  Configurando base de datos...
set /p run_migrations="¿Deseas ejecutar las migraciones? (y/N): "
if /i "%run_migrations%"=="y" (
    php artisan migrate
    echo ✅ Migraciones ejecutadas
    
    set /p run_seeders="¿Deseas ejecutar los seeders para datos de prueba? (y/N): "
    if /i "%run_seeders%"=="y" (
        php artisan db:seed
        echo ✅ Seeders ejecutados
    )
)

REM Frontend setup
echo 🎨 Configurando Frontend (Vue 3)...
cd ..\frontend

REM Install dependencies
echo 📥 Instalando dependencias de npm...
npm install

echo 🎉 ¡Configuración completada!
echo.
echo Para iniciar el proyecto:
echo Backend:  cd backend ^&^& php artisan serve
echo Frontend: cd frontend ^&^& npm run dev
echo.
echo URLs por defecto:
echo Backend API: http://localhost:8000
echo Frontend:    http://localhost:5173
echo.
echo Credenciales de prueba:
echo Admin:    admin@test.com / password
echo Usuario:  user@test.com / password

pause