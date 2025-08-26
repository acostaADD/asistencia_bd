<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmpresasController;
use App\Http\Controllers\EmpleadosController;
use App\Http\Controllers\MarcacionController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Empresas
Route::get('/empresas', [EmpresasController::class, 'index']); // listar y filtrar con query params
Route::post('/empresas', [EmpresasController::class, 'store']);
Route::put('/empresas/{id}', [EmpresasController::class, 'update']);
Route::delete('/empresas/{id}', [EmpresasController::class, 'destroy']);
Route::post('/empresas/login', [EmpresasController::class, 'login']);

// Empleados
Route::get('/empleados', [EmpleadosController::class, 'index']); 
// listar y filtrar con query params
Route::get('/empleados', [EmpleadosController::class, 'search']);
Route::post('/empleados', [EmpleadosController::class, 'store']);
Route::put('/empleados/{id}', [EmpleadosController::class, 'update']);
Route::delete('/empleados/{id}', [EmpleadosController::class, 'destroy']);
Route::post('/empleados/login', [EmpleadosController::class, 'login']);

// Marcaciones
Route::get('/marcacion', [MarcacionController::class, 'search']); // listar o filtrar marcaciones
Route::get('/marcacion/dni/{dni}', [MarcacionController::class, 'getByDni']); // consulta por DNI
Route::get('/marcacion/empresa/{empresa_id}', [MarcacionController::class, 'empleadosPorEmpresaConMarcacion']); // NUEVA: empleados con marcaciones por empresa
Route::post('/marcacion', [MarcacionController::class, 'store']); // registrar entrada/salida
Route::put('/marcacion/{id}', [MarcacionController::class, 'update']);
Route::delete('/marcacion/{id}', [MarcacionController::class, 'destroy']);
Route::post('/marcacion/login', [MarcacionController::class, 'login']); // si la necesitas
Route::post('/marcarAsistencia', [MarcacionController::class, 'marcarAsistencia']);
