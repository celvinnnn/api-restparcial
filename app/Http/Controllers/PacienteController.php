<?php

namespace App\Http\Controllers;

// Usamos el nuevo modelo Paciente
use App\Models\Paciente;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PacienteController extends Controller
{
    /**
     * @OA\Get(
     * path="/pacientes",
     * summary="Mostrar todos los pacientes",
     * description="Lista de todos los pacientes.",
     * tags={"Pacientes"}, // CAMBIO DE ETIQUETA
     * security={{"sanctum":{}}},
     * @OA\Response(
     * response=200,
     * description="Listado de pacientes.",
     * @OA\JsonContent(
     * type="array",
     * @OA\Items(ref="#/components/schemas/Paciente") // CAMBIO DE ESQUEMA
     * )
     * )
     * )
     */
    public function index()
    {
        $pacientes = Paciente::all(); // CAMBIO DE MODELO
        return response()->json($pacientes);
    }

    /**
     * @OA\Post(
     * path="/pacientes",
     * summary="Crear un nuevo paciente",
     * tags={"Pacientes"}, // CAMBIO DE ETIQUETA
     * security={{"sanctum":{}}},
     * @OA\RequestBody(
     * required=true,
     * @OA\JsonContent(
     * required={"nombre", "email"},
     * @OA\Property(property="nombre", type="string", example="Juan Pérez"),
     * @OA\Property(property="email", type="string", format="email", example="juan.perez@test.com"),
     * @OA\Property(property="teléfono", type="string", example="555-0000"),
     * @OA\Property(property="fecha_nacimiento", type="string", format="date", example="1980-01-01"),
     * @OA\Property(property="historial_médico", type="string", example="Diabético tipo 2.")
     * )
     * ),
     * @OA\Response(
     * response=201,
     * description="Paciente creado exitosamente.",
     * @OA\JsonContent(ref="#/components/schemas/Paciente") // CAMBIO DE ESQUEMA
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
            'nombre' => 'required|string|max:255',
            'email' => 'required|email|unique:pacientes', // CAMBIO DE VALIDACIÓN Y TABLA
            'teléfono' => 'nullable|string',
            'fecha_nacimiento' => 'nullable|date',
            'historial_médico' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $paciente = Paciente::create($request->all()); // CAMBIO DE MODELO

        return response()->json($paciente, 201);
    }

    /**
     * @OA\Get(
     * path="/pacientes/{id}",
     * summary="Obtener un paciente por ID",
     * tags={"Pacientes"}, // CAMBIO DE ETIQUETA
     * security={{"sanctum":{}}},
     * @OA\Parameter(
     * name="id",
     * in="path",
     * required=true,
     * @OA\Schema(type="integer")
     * ),
     * @OA\Response(
     * response=200,
     * description="Paciente encontrado.",
     * @OA\JsonContent(ref="#/components/schemas/Paciente") // CAMBIO DE ESQUEMA
     * ),
     * @OA\Response(
     * response=404,
     * description="Paciente no encontrado.",
     * @OA\JsonContent(
     * @OA\Property(property="message", type="string", example="Paciente no encontrado") // CAMBIO DE MENSAJE
     * )
     * )
     * )
     */
    public function show($id)
    {
        $paciente = Paciente::find($id); // CAMBIO DE MODELO

        if (!$paciente) {
            return response()->json(['message' => 'Paciente no encontrado'], 404); // CAMBIO DE MENSAJE
        }

        return response()->json($paciente);
    }

    /**
     * @OA\Put(
     * path="/pacientes/{id}",
     * summary="Actualizar un paciente",
     * tags={"Pacientes"}, // CAMBIO DE ETIQUETA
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
     * @OA\Property(property="nombre", type="string", example="Juan Pérez Actualizado"),
     * @OA\Property(property="teléfono", type="string", example="555-1111"),
     * @OA\Property(property="historial_médico", type="string", example="Historial médico actualizado.")
     * )
     * ),
     * @OA\Response(
     * response=200,
     * description="Paciente actualizado.",
     * @OA\JsonContent(ref="#/components/schemas/Paciente") // CAMBIO DE ESQUEMA
     * ),
     * @OA\Response(
     * response=404,
     * description="Paciente no encontrado.",
     * @OA\JsonContent(
     * @OA\Property(property="message", type="string", example="Paciente no encontrado")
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
        $paciente = Paciente::find($id); // CAMBIO DE MODELO

        if (!$paciente) {
            return response()->json(['message' => 'Paciente no encontrado'], 404); // CAMBIO DE MENSAJE
        }

        $validator = Validator::make($request->all(), [
            'nombre' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|email|unique:pacientes,email,'.$id, // VALIDACIÓN ÚNICA EXCLUYENDO ID
            'teléfono' => 'nullable|string',
            'fecha_nacimiento' => 'nullable|date',
            'historial_médico' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $paciente->update($request->all());

        return response()->json($paciente);
    }

    /**
     * @OA\Delete(
     * path="/pacientes/{id}",
     * summary="Eliminar un paciente",
     * tags={"Pacientes"}, // CAMBIO DE ETIQUETA
     * security={{"sanctum":{}}},
     * @OA\Parameter(
     * name="id",
     * in="path",
     * required=true,
     * @OA\Schema(type="integer")
     * ),
     * @OA\Response(
     * response=200,
     * description="Paciente eliminado.",
     * @OA\JsonContent(
     * @OA\Property(property="message", type="string", example="Paciente eliminado exitosamente") // CAMBIO DE MENSAJE
     * )
     * ),
     * @OA\Response(
     * response=404,
     * description="Paciente no encontrado.",
     * @OA\JsonContent(
     * @OA\Property(property="message", type="string", example="Paciente no encontrado") // CAMBIO DE MENSAJE
     * )
     * )
     * )
     */
    public function destroy($id)
    {
        $paciente = Paciente::find($id); // CAMBIO DE MODELO

        if (!$paciente) {
            return response()->json(['message' => 'Paciente no encontrado'], 404); // CAMBIO DE MENSAJE
        }

        $paciente->delete();

        return response()->json(['message' => 'Paciente eliminado exitosamente']);
    }
}
