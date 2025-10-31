<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class DoctorController extends Controller
{
    /**
     * @OA\Get(
     * path="/doctores",
     * summary="Mostrar todos los doctores",
     * description="Lista de todos los doctores.",
     * tags={"Doctores"},
     * security={{"sanctum":{}}},
     * @OA\Response(
     * response=200,
     * description="Listado de doctores.",
     * @OA\JsonContent(
     * type="array",
     * @OA\Items(ref="#/components/schemas/Doctor")
     * )
     * )
     * )
     */
    public function index()
    {
        $doctores = Doctor::all();
        return response()->json($doctores);
    }

    /**
     * @OA\Post(
     * path="/doctores",
     * summary="Crear un nuevo doctor",
     * tags={"Doctores"},
     * security={{"sanctum":{}}},
     * @OA\RequestBody(
     * required=true,
     * @OA\JsonContent(
     * required={"nombre", "email", "especialidad"},
     * @OA\Property(property="nombre", type="string", example="Dr. Emilio Torres"),
     * @OA\Property(property="email", type="string", format="email", example="emilio.torres@clinic.com"),
     * @OA\Property(property="especialidad", type="string", example="Dermatología"),
     * @OA\Property(property="teléfono", type="string", example="555-3001"),
     * @OA\Property(property="cualificaciones", type="string", example="Certificado en Láser Dermatológico")
     * )
     * ),
     * @OA\Response(
     * response=201,
     * description="Doctor creado exitosamente.",
     * @OA\JsonContent(ref="#/components/schemas/Doctor")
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
            'email' => 'required|email|max:255|unique:doctores',
            'especialidad' => 'required|string|max:255',
            'teléfono' => 'nullable|string',
            'cualificaciones' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $doctor = Doctor::create($request->all());

        return response()->json($doctor, 201);
    }

    /**
     * @OA\Get(
     * path="/doctores/{id}",
     * summary="Obtener un doctor por ID",
     * tags={"Doctores"},
     * security={{"sanctum":{}}},
     * @OA\Parameter(
     * name="id",
     * in="path",
     * required=true,
     * @OA\Schema(type="integer")
     * ),
     * @OA\Response(
     * response=200,
     * description="Doctor encontrado.",
     * @OA\JsonContent(ref="#/components/schemas/Doctor")
     * ),
     * @OA\Response(
     * response=404,
     * description="Doctor no encontrado.",
     * @OA\JsonContent(
     * @OA\Property(property="message", type="string", example="Doctor no encontrado")
     * )
     * )
     * )
     */
    public function show($id)
    {
        $doctor = Doctor::find($id);

        if (!$doctor) {
            return response()->json(['message' => 'Doctor no encontrado'], 404);
        }

        return response()->json($doctor);
    }

    /**
     * @OA\Put(
     * path="/doctores/{id}",
     * summary="Actualizar un doctor",
     * tags={"Doctores"},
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
     * @OA\Property(property="nombre", type="string", example="Dr. Emilio Torres (Modificado)"),
     * @OA\Property(property="especialidad", type="string", example="Cirugía Plástica")
     * )
     * ),
     * @OA\Response(
     * response=200,
     * description="Doctor actualizado.",
     * @OA\JsonContent(ref="#/components/schemas/Doctor")
     * ),
     * @OA\Response(
     * response=404,
     * description="Doctor no encontrado.",
     * @OA\JsonContent(
     * @OA\Property(property="message", type="string", example="Doctor no encontrado")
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
        $doctor = Doctor::find($id);

        if (!$doctor) {
            return response()->json(['message' => 'Doctor no encontrado'], 404);
        }

        $validator = Validator::make($request->all(), [
            'nombre' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|email|unique:doctores,email,'.$id,
            'especialidad' => 'sometimes|required|string|max:255',
            'teléfono' => 'nullable|string',
            'cualificaciones' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $doctor->update($request->all());

        return response()->json($doctor);
    }

    /**
     * @OA\Delete(
     * path="/doctores/{id}",
     * summary="Eliminar un doctor",
     * tags={"Doctores"},
     * security={{"sanctum":{}}},
     * @OA\Parameter(
     * name="id",
     * in="path",
     * required=true,
     * @OA\Schema(type="integer")
     * ),
     * @OA\Response(
     * response=200,
     * description="Doctor eliminado.",
     * @OA\JsonContent(
     * @OA\Property(property="message", type="string", example="Doctor eliminado exitosamente")
     * )
     * ),
     * @OA\Response(
     * response=404,
     * description="Doctor no encontrado.",
     * @OA\JsonContent(
     * @OA\Property(property="message", type="string", example="Doctor no encontrado")
     * )
     * )
     * )
     */
    public function destroy($id)
    {
        $doctor = Doctor::find($id);

        if (!$doctor) {
            return response()->json(['message' => 'Doctor no encontrado'], 404);
        }

        $doctor->delete();

        return response()->json(['message' => 'Doctor eliminado exitosamente']);
    }
}
