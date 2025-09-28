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
        Schema::create('invoice_attachments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invoice_id')->constrained()->onDelete('cascade');
            $table->string('original_name'); // Original filename
            $table->string('file_name'); // Stored filename
            $table->string('file_path'); // Full path to file
            $table->string('mime_type');
            $table->bigInteger('file_size'); // File size in bytes
            $table->enum('file_type', ['pdf', 'image'])->default('pdf');
            $table->boolean('is_primary')->default(false); // Main invoice file
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoice_attachments');
    }
};
