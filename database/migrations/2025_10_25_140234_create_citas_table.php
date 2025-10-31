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
        Schema::create('citas', function (Blueprint $table) {
            $table->id();

            // Clave foránea para el Paciente
            $table->foreignId('paciente_id')
                  ->constrained('pacientes') // Asume que la tabla se llama 'pacientes'
                  ->onDelete('cascade'); // Opcional: elimina las citas si se elimina el paciente

            // Clave foránea para el Doctor
            $table->foreignId('doctor_id')
                  ->constrained('doctores') // Asume que la tabla se llama 'doctores'
                  ->onDelete('cascade'); // Opcional: elimina las citas si se elimina el doctor

            $table->dateTime('fecha_cita');
            $table->enum('estado', ['pendiente', 'confirmada', 'cancelada'])->default('pendiente');
            $table->text('notas')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('citas');
    }
};
