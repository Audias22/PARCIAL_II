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
    Schema::create('students', function (Blueprint $table) {
        $table->id();

        // Para el filtro por tipo (ej.: estudiante / docente). Usaremos string simple.
        $table->string('type'); // valores: estudiante, docente (validaremos en el Request)

        // Datos principales
        $table->string('carnet')->unique();
        $table->string('first_name');
        $table->string('last_name');
        $table->string('dpi')->unique();
        $table->string('nit')->nullable();

        // Archivo DPI (adjunto)
        $table->string('dpi_file_path')->nullable();

        // Contacto
        $table->string('email')->nullable();
        $table->string('email_alt')->nullable();
        $table->string('phone')->nullable();
        $table->string('phone_alt')->nullable();

        // Relación con facultad
        $table->foreignId('faculty_id')->constrained()->cascadeOnUpdate()->restrictOnDelete();

        $table->timestamps();

        $table->index(['type', 'faculty_id']);
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
