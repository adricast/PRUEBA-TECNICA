<?php

namespace App\Http\Controllers;

use App\Models\Cargo;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\QueryException;
use Exception;

class CargoController extends Controller
{
   
    public function index()
    {
        try {
            $cargos = Cargo::all();
            return response()->json(['success' => true, 'data' => $cargos]);
        } catch (QueryException $e) {
            return response()->json(['success' => false, 'message' => 'Error en la base de datos', 'error' => $e->getMessage()], 500);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error al obtener cargos', 'error' => $e->getMessage()], 500);
        }
    }

    public function show($id)
    {
        try {
            $cargo = Cargo::findOrFail($id);
            return response()->json(['success' => true, 'data' => $cargo]);
        } catch (ModelNotFoundException $e) {
            return response()->json(['success' => false, 'message' => 'Cargo no encontrado'], 404);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error al obtener cargo', 'error' => $e->getMessage()], 500);
        }
    }
}
