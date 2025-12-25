<?php
// routes/api.php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\MascotaController;
use App\Http\Controllers\SolicitudAdopcionController;
use App\Http\Controllers\ConsultaMedicaController;
use App\Http\Controllers\MovimientoController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdopcionController;
use App\Http\Controllers\UbicacionController;
use App\Http\Controllers\ReporteController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// ==================== RUTAS PÚBLICAS ====================
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);
Route::get('/mascotas/disponibles', [MascotaController::class, 'indexDisponibles']);
Route::get('/mascotas/{id}', [MascotaController::class, 'show']);
// Rutas de prueba para subir fotos
Route::prefix('test')->group(function () {
    Route::post('/subir-foto', [FotoController::class, 'subirFoto']);
    Route::delete('/eliminar-foto', [FotoController::class, 'eliminarFoto']);
});
// Ruta para adoptantes (información pública)
Route::get('/mascotas/adoptante/{id}', [MascotaController::class, 'showForAdoptante']);

// ==================== RUTAS PROTEGIDAS ====================
Route::middleware('auth:sanctum')->group(function () {
    
    // Auth & User
    Route::get('/user', [AuthController::class, 'user']);
    Route::post('/logout', [AuthController::class, 'logout']);

    // Dashboard
    Route::get('/dashboard/estadisticas', [DashboardController::class, 'estadisticas']);

    // Mascotas
    Route::get('/mascotas', [MascotaController::class, 'index']);
    Route::get('/mascotas/{id}/historial', [MascotaController::class, 'historial']);
    
    Route::middleware('role:cuidador,admin')->group(function () {
        Route::post('/mascotas', [MascotaController::class, 'store']);
        Route::put('/mascotas/{id}', [MascotaController::class, 'update']);
        Route::delete('/mascotas/{id}', [MascotaController::class, 'destroy']);
    });

    Route::middleware('role:cuidador,admin')->group(function () {
       Route::get('/reportes/inventario-disponible', [ReporteController::class, 'inventarioDisponible'])
        ->middleware('role:admin,cuidador');
    });

    

    // Solicitudes Adopción
    Route::get('/solicitudes', [SolicitudAdopcionController::class, 'index']);
    Route::get('/solicitudes/{id}', [SolicitudAdopcionController::class, 'show']);
    Route::middleware('role:adoptante')->post('/solicitudes', [SolicitudAdopcionController::class, 'store']);
    
    Route::middleware('role:cuidador,admin')->group(function () {
        Route::post('/solicitudes/{id}/aprobar', [SolicitudAdopcionController::class, 'aprobar']);
        Route::post('/solicitudes/{id}/rechazar', [SolicitudAdopcionController::class, 'rechazar']);
    });

    // Consultas Médicas
    Route::get('/consultas', [ConsultaMedicaController::class, 'index']);
    Route::get('/consultas/mascota/{mascotaId}', [ConsultaMedicaController::class, 'porMascota']);
    Route::get('/consultas/proximas', [ConsultaMedicaController::class, 'proximasConsultas']);
    
    Route::middleware('role:veterinario,admin')->group(function () {
        Route::post('/consultas', [ConsultaMedicaController::class, 'store']);
        Route::put('/consultas/{id}', [ConsultaMedicaController::class, 'update']);
    });

    // Movimientos
    Route::get('/movimientos', [MovimientoController::class, 'index']);
    Route::get('/movimientos/mascota/{mascotaId}', [MovimientoController::class, 'porMascota']);
    Route::get('/movimientos/ubicacion/{ubicacionId}', [MovimientoController::class, 'porUbicacion']);

    Route::middleware('role:cuidador,admin')->group(function () {
        Route::post('/movimientos', [MovimientoController::class, 'store']);
        Route::post('/movimientos/{id}/retorno', [MovimientoController::class, 'crearRetorno']);
    });

    // Adopciones
    Route::get('/adopciones', [AdopcionController::class, 'index']);
    Route::get('/adopciones/{id}', [AdopcionController::class, 'show']);
    
    Route::middleware('role:cuidador,admin')->group(function () {
        Route::post('/adopciones', [AdopcionController::class, 'store']);
        Route::put('/adopciones/{id}', [AdopcionController::class, 'update']);
    });

    // 🔥 UBICACIONES - MOVIDAS DENTRO del grupo auth
    Route::get('/ubicaciones', [UbicacionController::class, 'index']);
    Route::get('/ubicaciones/disponibles', [UbicacionController::class, 'disponibles']);
    Route::get('/ubicaciones/estadisticas', [UbicacionController::class, 'estadisticas']);
    Route::get('/ubicaciones/{id}', [UbicacionController::class, 'show']);

    Route::middleware('role:admin,cuidador')->group(function () {
        Route::post('/ubicaciones', [UbicacionController::class, 'store']);
        Route::put('/ubicaciones/{id}', [UbicacionController::class, 'update']);
        Route::delete('/ubicaciones/{id}', [UbicacionController::class, 'destroy']);
    });

    // Admin
    Route::middleware('role:admin')->group(function () {
        Route::get('/admin/usuarios', function () {
            return \App\Models\User::with(['persona', 'roles'])->get();
        });
        
        Route::get('/admin/reportes', function () {
            return [
                'total_mascotas' => \App\Models\Mascota::count(),
                'total_usuarios' => \App\Models\User::count(),
                'solicitudes_pendientes' => \App\Models\SolicitudAdopcion::where('estado', 'pendiente')->count(),
                'consultas_mes' => \App\Models\ConsultaMedica::whereMonth('fecha_consulta', now()->month)->count(),
            ];
        });
    });

}); // ← CIERRE DEL GRUPO auth:sanctum

// ==================== RUTA DE FALLBACK ====================
Route::fallback(function () {
    return response()->json([
        'error' => 'Endpoint API no encontrado',
        'message' => 'La ruta solicitada no existe en la API'
    ], 404);
});