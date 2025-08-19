<?php

namespace App\Http\Controllers;

use App\Models\Departamento;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\QueryException;
use Exception;

class DepartamentoController extends Controller
{
    
    public function index()
    {
        try {
            $departamentos = Departamento::all();
            return response()->json(['success' => true, 'data' => $departamentos]);
        } catch (QueryException $e) {
            return response()->json(['success' => false, 'message' => 'Error en la base de datos', 'error' => $e->getMessage()], 500);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error al obtener departamentos', 'error' => $e->getMessage()], 500);
        }
    }

    public function show($id)
    {
        try {
            $departamento = Departamento::findOrFail($id);
            return response()->json(['success' => true, 'data' => $departamento]);
        } catch (ModelNotFoundException $e) {
            return response()->json(['success' => false, 'message' => 'Departamento no encontrado'], 404);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error al obtener departamento', 'error' => $e->getMessage()], 500);
        }
    }
}
