@extends('layouts.app')
@section('contenido')

<div class="d-flex justify-content-between mb-4">
    <h2>
        Detalles del Equipo
    </h2>

    <a href="{{ route('equipos.index') }}"
       class="btn btn-secondary">

        Regresar
    </a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">

        <div class="row mb-3">

            <div class="col-md-6">

                <h5>Tipo Equipo</h5>

                <p>{{ $equipo->tipo_equipo }}</p>

            </div>

            <div class="col-md-6">

                <h5>Número Serie</h5>

                <p>{{ $equipo->num_serie }}</p>

            </div>

        </div>

        <div class="row mb-3">
            <div class="col-md-6">

                <h5>Marca</h5>

                <p>{{ $equipo->marca }}</p>
            </div>

            <div class="col-md-6">
                <h5>Modelo</h5>
                <p>{{ $equipo->modelo }}</p>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-6">
                <h5>Estado</h5>
                <p>{{ $equipo->estado }}</p>
            </div>

            <div class="col-md-6">
                <h5>Ubicación</h5>
                <p>{{ $equipo->ubicacion->nombre_area }}</p>
            </div>
        </div>

        <div class="mb-4">
            <h5>Características</h5>
            <div class="border rounded p-3 bg-light">
                {{ $equipo->caracteristicas }}
            </div>
        </div>

        <hr>

        <h4 class="mb-3">
            Historial de Mantenimientos
        </h4>
        @if($equipo->mantenimientos->count() > 0)
            <table class="table table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>Tipo</th>
                        <th>Descripción</th>
                        <th>Acciones</th>
                        <th>Fecha</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($equipo->mantenimientos as $mantenimiento)
                    <tr>
                        <td>
                            {{ $mantenimiento->tipo_mantenimiento }}
                        </td>
                        <td>
                            {{ $mantenimiento->descripcion_falla }}
                        </td>
                        <td>
                            {{ $mantenimiento->acciones_realizadas }}
                        </td>
                        <td>
                            {{ $mantenimiento->fecha_mantenimiento }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div class="alert alert-info">
                Este equipo no tiene mantenimientos registrados.
            </div>
        @endif
    </div>
</div>
@endsection