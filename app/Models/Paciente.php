<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @OA\Schema(
 * schema="Paciente",
 * title="Paciente",
 * description="Modelo de Paciente",
 * @OA\Property(
 * property="id",
 * type="integer",
 * readOnly="true",
 * description="ID del paciente"
 * ),
 * @OA\Property(
 * property="nombre",
 * type="string",
 * description="Nombre completo del paciente"
 * ),
 * @OA\Property(
 * property="email",
 * type="string",
 * format="email",
 * description="Correo electrónico (único) del paciente"
 * ),
 * @OA\Property(
 * property="teléfono",
 * type="string",
 * nullable="true",
 * description="Número de teléfono del paciente"
 * ),
 * @OA\Property(
 * property="fecha_nacimiento",
 * type="string",
 * format="date",
 * nullable="true",
 * description="Fecha de nacimiento del paciente"
 * ),
 * @OA\Property(
 * property="historial_médico",
 * type="string",
 * nullable="true",
 * description="Historial médico detallado"
 * ),
 * @OA\Property(
 * property="created_at",
 * type="string",
 * format="date-time",
 * readOnly="true",
 * description="Fecha de creación del registro"
 * ),
 * @OA\Property(
 * property="updated_at",
 * type="string",
 * format="date-time",
 * readOnly="true",
 * description="Última fecha de actualización"
 * )
 * )
 */
class Paciente extends Model
{
    use HasFactory;

    protected $table = 'pacientes';

    protected $fillable = [
        'nombre',
        'email',
        'teléfono',
        'fecha_nacimiento',
        'historial_médico'
    ];

    public function citas(): HasMany
    {
        return $this->hasMany(Cita::class);
    }
}
