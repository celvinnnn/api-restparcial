<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @OA\Schema(
 * schema="Doctor",
 * title="Doctor",
 * description="Modelo de Doctor",
 * @OA\Property(
 * property="id",
 * type="integer",
 * readOnly="true",
 * description="ID del doctor"
 * ),
 * @OA\Property(
 * property="nombre",
 * type="string",
 * description="Nombre completo del doctor"
 * ),
 * @OA\Property(
 * property="email",
 * type="string",
 * format="email",
 * description="Correo electrónico (único) del doctor"
 * ),
 * @OA\Property(
 * property="especialidad",
 * type="string",
 * description="Especialidad médica del doctor"
 * ),
 * @OA\Property(
 * property="teléfono",
 * type="string",
 * nullable="true",
 * description="Número de teléfono del doctor"
 * ),
 * @OA\Property(
 * property="cualificaciones",
 * type="string",
 * nullable="true",
 * description="Cualificaciones y certificaciones del doctor"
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
class Doctor extends Model
{
    use HasFactory;

    protected $table = 'doctores';

    protected $fillable = [
        'nombre',
        'email',
        'especialidad',
        'teléfono',
        'cualificaciones'
    ];

    public function citas(): HasMany
    {
        return $this->hasMany(Cita::class);
    }
}
