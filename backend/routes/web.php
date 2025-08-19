<?php

use App\Http\Controllers\CargoController;
use App\Http\Controllers\DepartamentoController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return response()->json([
        'success' => true,
        'message' => 'Bienvenido a la API de Usuarios'
    ]);
});
    
Route::prefix('api')->group(function () {

    // Usuarios
    Route::apiResource('users', UserController::class)->names([
        'index' => 'admin.users.index',
        'store' => 'admin.users.store',
        'show' => 'admin.users.show',
        'update' => 'admin.users.update',
        'destroy' => 'admin.users.destroy',
    ]);

    // Departamentos
    Route::prefix('departamentos')->group(function () {
        Route::get('/', [DepartamentoController::class, 'index'])->name('admin.departamentos.index');
        Route::get('{id}', [DepartamentoController::class, 'show'])->name('admin.departamentos.show');
    });

    // Cargos
    Route::prefix('cargos')->group(function () {
        Route::get('/', [CargoController::class, 'index'])->name('admin.cargos.index');
        Route::get('{id}', [CargoController::class, 'show'])->name('admin.cargos.show');
    });

});



