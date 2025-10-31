<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @OA\Schema(
 * schema="Cita",
 * title="Cita",
 * description="Modelo de Cita Médica",
 * @OA\Property(
 * property="id",
 * type="integer",
 * readOnly="true",
 * description="ID de la cita"
 * ),
 * @OA\Property(
 * property="paciente_id",
 * type="integer",
 * description="ID del paciente asociado a la cita"
 * ),
 * @OA\Property(
 * property="doctor_id",
 * type="integer",
 * description="ID del doctor asociado a la cita"
 * ),
 * @OA\Property(
 * property="fecha_cita",
 * type="string",
 * format="date-time",
 * description="Fecha y hora programada de la cita"
 * ),
 * @OA\Property(
 * property="estado",
 * type="string",
 * enum={"pendiente", "confirmada", "cancelada"},
 * default="pendiente",
 * description="Estado actual de la cita"
 * ),
 * @OA\Property(
 * property="notas",
 * type="string",
 * nullable="true",
 * description="Notas adicionales sobre la cita"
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
class Cita extends Model
{
    use HasFactory;

    protected $table = 'citas';

    protected $fillable = [
        'paciente_id',
        'doctor_id',
        'fecha_cita',
        'estado',
        'notas'
    ];

    protected $casts = [
        'fecha_cita' => 'datetime',
    ];


    public function paciente(): BelongsTo
    {
        return $this->belongsTo(Paciente::class);
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }
}
