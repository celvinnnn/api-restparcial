<?php

namespace App\Http\Controllers;

use App\Models\Cita;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class CitaController extends Controller
{
    /**
     * @OA\Get(
     * path="/citas",
     * summary="Mostrar todas las citas",
     * description="Lista de todas las citas.",
     * tags={"Citas"},
     * security={{"sanctum":{}}},
     * @OA\Response(
     * response=200,
     * description="Listado de citas.",
     * @OA\JsonContent(
     * type="array",
     * @OA\Items(ref="#/components/schemas/Cita")
     * )
     * )
     * )
     */
    public function index()
    {
        $citas = Cita::with(['paciente', 'doctor'])->get();
        return response()->json($citas);
    }

    /**
     * @OA\Post(
     * path="/citas",
     * summary="Crear una nueva cita",
     * tags={"Citas"},
     * security={{"sanctum":{}}},
     * @OA\RequestBody(
     * required=true,
     * @OA\JsonContent(
     * required={"paciente_id", "doctor_id", "fecha_cita"},
     * @OA\Property(property="paciente_id", type="integer", example=1),
     * @OA\Property(property="doctor_id", type="integer", example=1),
     * @OA\Property(property="fecha_cita", type="string", format="date-time", example="2025-12-01 10:00:00"),
     * @OA\Property(property="estado", type="string", enum={"pendiente", "confirmada", "cancelada"}, example="pendiente"),
     * @OA\Property(property="notas", type="string", example="Motivo: chequeo general.")
     * )
     * ),
     * @OA\Response(
     * response=201,
     * description="Cita creada exitosamente.",
     * @OA\JsonContent(ref="#/components/schemas/Cita")
     * ),
     * @OA\Response(
     * response=422,
     * description="Error de validación",
     * @OA\JsonContent(
     * @OA\Property(property="errors", type="object")
     * )
     * )
     * )
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'paciente_id' => 'required|integer|exists:pacientes,id',
            'doctor_id' => 'required|integer|exists:doctores,id',
            'fecha_cita' => 'required|date|after_or_equal:now',
            'estado' => ['nullable', 'string', Rule::in(['pendiente', 'confirmada', 'cancelada'])],
            'notas' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $cita = Cita::create($request->all());

        return response()->json($cita, 201);
    }

    /**
     * @OA\Get(
     * path="/citas/{id}",
     * summary="Obtener una cita por ID",
     * tags={"Citas"},
     * security={{"sanctum":{}}},
     * @OA\Parameter(
     * name="id",
     * in="path",
     * required=true,
     * @OA\Schema(type="integer")
     * ),
     * @OA\Response(
     * response=200,
     * description="Cita encontrada.",
     * @OA\JsonContent(ref="#/components/schemas/Cita")
     * ),
     * @OA\Response(
     * response=404,
     * description="Cita no encontrada.",
     * @OA\JsonContent(
     * @OA\Property(property="message", type="string", example="Cita no encontrada")
     * )
     * )
     * )
     */
    public function show($id)
    {
        $cita = Cita::with(['paciente', 'doctor'])->find($id);

        if (!$cita) {
            return response()->json(['message' => 'Cita no encontrada'], 404);
        }

        return response()->json($cita);
    }

    /**
     * @OA\Put(
     * path="/citas/{id}",
     * summary="Actualizar una cita",
     * tags={"Citas"},
     * security={{"sanctum":{}}},
     * @OA\Parameter(
     * name="id",
     * in="path",
     * required=true,
     * @OA\Schema(type="integer")
     * ),
     * @OA\RequestBody(
     * required=true,
     * @OA\JsonContent(
     * @OA\Property(property="fecha_cita", type="string", format="date-time", example="2025-12-01 11:00:00"),
     * @OA\Property(property="estado", type="string", enum={"pendiente", "confirmada", "cancelada"}, example="confirmada")
     * )
     * ),
     * @OA\Response(
     * response=200,
     * description="Cita actualizada.",
     * @OA\JsonContent(ref="#/components/schemas/Cita")
     * ),
     * @OA\Response(
     * response=404,
     * description="Cita no encontrada.",
     * @OA\JsonContent(
     * @OA\Property(property="message", type="string", example="Cita no encontrada")
     * )
     * ),
     * @OA\Response(
     * response=422,
     * description="Error de validación",
     * @OA\JsonContent(
     * @OA\Property(property="errors", type="object")
     * )
     * )
     * )
     */
    public function update(Request $request, $id)
    {
        $cita = Cita::find($id);

        if (!$cita) {
            return response()->json(['message' => 'Cita no encontrada'], 404);
        }

        $validator = Validator::make($request->all(), [
            'paciente_id' => 'sometimes|required|integer|exists:pacientes,id',
            'doctor_id' => 'sometimes|required|integer|exists:doctores,id',
            'fecha_cita' => 'sometimes|required|date|after_or_equal:now',
            'estado' => ['sometimes', 'required', 'string', Rule::in(['pendiente', 'confirmada', 'cancelada'])],
            'notas' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $cita->update($request->all());

        return response()->json($cita);
    }

    /**
     * @OA\Delete(
     * path="/citas/{id}",
     * summary="Eliminar una cita",
     * tags={"Citas"},
     * security={{"sanctum":{}}},
     * @OA\Parameter(
     * name="id",
     * in="path",
     * required=true,
     * @OA\Schema(type="integer")
     * ),
     * @OA\Response(
     * response=200,
     * description="Cita eliminada.",
     * @OA\JsonContent(
     * @OA\Property(property="message", type="string", example="Cita eliminada exitosamente")
     * )
     * ),
     * @OA\Response(
     * response=404,
     * description="Cita no encontrada.",
     * @OA\JsonContent(
     * @OA\Property(property="message", type="string", example="Cita no encontrada")
     * )
     * )
     * )
     */
    public function destroy($id)
    {
        $cita = Cita::find($id);

        if (!$cita) {
            return response()->json(['message' => 'Cita no encontrada'], 404);
        }

        $cita->delete();

        return response()->json(['message' => 'Cita eliminada exitosamente']);
    }
}
