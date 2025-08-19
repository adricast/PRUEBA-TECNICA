<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\QueryException;
use Exception;
use Illuminate\Validation\ValidationException;

class UserController extends Controller
{
 

    public function index()
    {
        try {
            $users = User::with(['departamento', 'cargo'])->get();
            return response()->json(['success' => true, 'data' => $users]);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error al obtener usuarios', 'error' => $e->getMessage()], 500);
        }
    }

    public function store(Request $request)
    {
        try {
           $validated = $request->validate([
                'usuario' => 'required|string|unique:users,usuario',
                'primerNombre' => 'required|string',
                'segundoNombre' => 'nullable|string',
                'primerApellido' => 'required|string',
                'segundoApellido' => 'nullable|string',
                'idDepartamento' => 'required|exists:departamentos,id',
                'idCargo' => 'required|exists:cargos,id',
                'email' => 'required|email|unique:users,email', // <- obligatorio
            ]);

            $user = User::create($validated);

            return response()->json(['success' => true, 'data' => $user], 201);
        } catch (ValidationException $e) {
            return response()->json(['success' => false, 'message' => 'Error de validación', 'errors' => $e->errors()], 422);
        } catch (QueryException $e) {
            return response()->json(['success' => false, 'message' => 'Error en la base de datos', 'error' => $e->getMessage()], 500);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error al crear usuario', 'error' => $e->getMessage()], 500);
        }
    }

    public function show($id)
    {
        try {
            $user = User::with(['departamento', 'cargo'])->findOrFail($id);
            return response()->json(['success' => true, 'data' => $user]);
        } catch (ModelNotFoundException $e) {
            return response()->json(['success' => false, 'message' => 'Usuario no encontrado'], 404);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error al obtener usuario', 'error' => $e->getMessage()], 500);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $user = User::findOrFail($id);

            $validated = $request->validate([
                'usuario' => 'sometimes|string|unique:users,usuario,' . $id,
                'primerNombre' => 'sometimes|string',
                'segundoNombre' => 'nullable|string',
                'primerApellido' => 'sometimes|string',
                'segundoApellido' => 'nullable|string',
                'idDepartamento' => 'sometimes|exists:departamentos,id',
                'idCargo' => 'sometimes|exists:cargos,id',
                 
            ]);

            $user->update($validated);

            return response()->json(['success' => true, 'data' => $user]);
        } catch (ValidationException $e) {
            return response()->json(['success' => false, 'message' => 'Error de validación', 'errors' => $e->errors()], 422);
        } catch (ModelNotFoundException $e) {
            return response()->json(['success' => false, 'message' => 'Usuario no encontrado'], 404);
        } catch (QueryException $e) {
            return response()->json(['success' => false, 'message' => 'Error en la base de datos', 'error' => $e->getMessage()], 500);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error al actualizar usuario', 'error' => $e->getMessage()], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $user = User::findOrFail($id);
            $user->delete();
            return response()->json(['success' => true, 'message' => 'Usuario eliminado correctamente']);
        } catch (ModelNotFoundException $e) {
            return response()->json(['success' => false, 'message' => 'Usuario no encontrado'], 404);
        } catch (QueryException $e) {
            return response()->json(['success' => false, 'message' => 'Error en la base de datos', 'error' => $e->getMessage()], 500);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error al eliminar usuario', 'error' => $e->getMessage()], 500);
        }
    }
}
