<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Agregar campo para teléfono
            $table->string('phone')->nullable()->after('email');

            // Modificar el enum de roles para incluir más opciones
            $table->dropColumn('role');
        });

        // Recrear la columna role con más opciones
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['user', 'customer', 'employee', 'admin', 'accountant'])->default('user')->after('password');

            // Campo para solicitud de rol específico
            $table->enum('role_request', ['customer', 'employee', 'admin'])->nullable()->after('role');            // Campo para indicar si el rol fue aprobado por un admin
            $table->boolean('role_approved')->default(false)->after('role_request');

            // Timestamp de cuando se aprobó el rol
            $table->timestamp('role_approved_at')->nullable()->after('role_approved');

            // ID del admin que aprobó el rol
            $table->unsignedBigInteger('approved_by')->nullable()->after('role_approved_at');

            // Foreign key para el admin que aprobó
            $table->foreign('approved_by')->references('id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Eliminar campos agregados
            $table->dropForeign(['approved_by']);
            $table->dropColumn([
                'phone',
                'role_request',
                'role_approved',
                'role_approved_at',
                'approved_by'
            ]);

            // Volver al enum original
            $table->dropColumn('role');
        });

        // Recrear la columna role original
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin', 'user'])->default('user')->after('password');
        });
    }
};
