<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PacienteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * * @return void
     */
    public function run()
    {
        DB::table('pacientes')->insert([
            'nombre' => 'Ana Martínez',
            'email' => 'ana.martinez@ejemplo.com',
            'teléfono' => '555-1001',
            'fecha_nacimiento' => '1990-05-15',
            'historial_médico' => 'Alergia a la penicilina.',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('pacientes')->insert([
            'nombre' => 'Luis Fernández',
            'email' => 'luis.fernandez@ejemplo.com',
            'teléfono' => '555-1002',
            'fecha_nacimiento' => '1985-11-20',
            'historial_médico' => 'Ninguno relevante.',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
