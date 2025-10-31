<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DoctorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * * @return void
     */
    public function run()
    {
        DB::table('doctores')->insert([
            'nombre' => 'Dr. Carlos Soto',
            'email' => 'carlos.soto@clinic.com',
            'especialidad' => 'Cardiología',
            'teléfono' => '555-2001',
            'cualificaciones' => 'Certificado en Cirugía Cardiaca',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('doctores')->insert([
            'nombre' => 'Dra. María Elena Ruiz',
            'email' => 'maria.ruiz@clinic.com',
            'especialidad' => 'Pediatría',
            'teléfono' => '555-2002',
            'cualificaciones' => 'Miembro de la Asociación de Pediatría',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
