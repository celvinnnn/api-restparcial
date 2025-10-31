<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CitaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * * @return void
     */
    public function run()
    {
        // Cita para Ana Martínez (ID 1) con Dr. Carlos Soto (ID 1)
        DB::table('citas')->insert([
            'paciente_id' => 1,
            'doctor_id' => 1,
            'fecha_cita' => '2025-10-30 10:00:00',
            'estado' => 'confirmada',
            'notas' => 'Consulta de seguimiento cardiológico.',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Cita para Luis Fernández (ID 2) con Dra. María Ruiz (ID 2)
        DB::table('citas')->insert([
            'paciente_id' => 2,
            'doctor_id' => 2,
            'fecha_cita' => '2025-11-05 15:30:00',
            'estado' => 'pendiente',
            'notas' => 'Revisión anual pediátrica.',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
