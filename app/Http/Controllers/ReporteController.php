<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cita;
use Illuminate\Support\Facades\DB;

class ReporteController extends Controller
{
    /**
     * @OA\Get(
     * path="/reportes/citas-por-estado",
     * summary="Reporte de citas por estado",
     * tags={"Reportes"},
     * security={{"sanctum":{}}},
     * @OA\Response(
     * response=200,
     * description="Reporte generado exitosamente.",
     * @OA\JsonContent(
     * type="array",
     * @OA\Items(
     * @OA\Property(property="estado", type="string", example="confirmada"),
     * @OA\Property(property="total", type="integer", example=5)
     * )
     * )
     * )
     * )
     */
    public function citasPorEstado()
    {
        $reporte = Cita::select('estado', DB::raw('count(*) as total'))
                       ->groupBy('estado')
                       ->get();

        return response()->json($reporte);
    }

    /**
     * @OA\Get(
     * path="/reportes/citas-por-doctor",
     * summary="Reporte de citas por doctor",
     * tags={"Reportes"},
     * security={{"sanctum":{}}},
     * @OA\Response(
     * response=200,
     * description="Reporte generado exitosamente.",
     * @OA\JsonContent(
     * type="array",
     * @OA\Items(
     * @OA\Property(property="doctor", type="string", example="Dr. Carlos Soto"),
     * @OA\Property(property="total_citas", type="integer", example=8)
     * )
     * )
     * )
     * )
     */
    public function citasPorDoctor()
    {
        $reporte = Cita::join('doctores', 'citas.doctor_id', '=', 'doctores.id')
                       ->select('doctores.nombre as doctor', DB::raw('count(*) as total_citas'))
                       ->groupBy('doctores.nombre')
                       ->get();

        return response()->json($reporte);
    }
}
