<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Para PostgreSQL necesitamos alterar el tipo enum
        DB::statement("ALTER TABLE users DROP CONSTRAINT users_role_request_check");
        DB::statement("ALTER TABLE users ADD CONSTRAINT users_role_request_check CHECK (role_request IN ('customer', 'employee', 'admin', 'accountant'))");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("ALTER TABLE users DROP CONSTRAINT users_role_request_check");
        DB::statement("ALTER TABLE users ADD CONSTRAINT users_role_request_check CHECK (role_request IN ('customer', 'employee', 'admin'))");
    }
};
