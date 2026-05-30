<?php

use Illuminate\Support\Facades\Route;

use App\Models\Equipo;
use App\Models\Ubicacion;
use App\Models\Mantenimiento;

use App\Http\Controllers\EquipoController;
use App\Http\Controllers\UbicacionController;
use App\Http\Controllers\MantenimientoController;

Route::get('/', function () {

    return view('dashboard', [
        'totalEquipos' => Equipo::count(),
        'totalUbicaciones' => Ubicacion::count(),
        'totalMantenimientos' => Mantenimiento::count()
    ]);
});

Route::resource('equipos', EquipoController::class);
Route::resource('ubicaciones', UbicacionController::class);
Route::resource('mantenimientos', MantenimientoController::class);
