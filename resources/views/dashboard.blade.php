@extends('layouts.app')
@section('contenido')
<h1 class="mb-4">
    Dashboard Principal
</h1>

<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card shadow border-0">
            <div class="card-body">
                <h5>Total Equipos</h5>
                <h2>{{ $totalEquipos }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-4">
        <div class="card shadow border-0">
            <div class="card-body">
                <h5>Total Ubicaciones</h5>
                <h2>{{ $totalUbicaciones }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-4">
        <div class="card shadow border-0">
            <div class="card-body">
                <h5>Total Mantenimientos</h5>
                <h2>{{ $totalMantenimientos }}</h2>
            </div>
        </div>
    </div>
</div>
@endsection