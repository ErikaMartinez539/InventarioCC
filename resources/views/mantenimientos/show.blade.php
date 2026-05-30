@extends('layouts.app')

@section('contenido')

<div class="d-flex justify-content-between mb-4">

    <h2>
        Detalles del Mantenimiento
    </h2>

    <a href="{{ route('mantenimientos.index') }}"
       class="btn btn-secondary">

        Regresar
    </a>

</div>

<div class="card shadow-sm border-0">

    <div class="card-body">

        <div class="row mb-4">

            <div class="col-md-6">

                <h5>Equipo</h5>

                <p>
                    {{ $mantenimiento->equipo->marca }}
                    {{ $mantenimiento->equipo->modelo }}
                </p>

            </div>

            <div class="col-md-6">

                <h5>Número Serie</h5>

                <p>
                    {{ $mantenimiento->equipo->num_serie }}
                </p>

            </div>

        </div>

        <div class="row mb-4">

            <div class="col-md-6">

                <h5>Tipo Mantenimiento</h5>

                @if($mantenimiento->tipo_mantenimiento == 'Preventivo')

                    <span class="badge bg-primary">

                        Preventivo

                    </span>

                @else

                    <span class="badge bg-danger">

                        Correctivo

                    </span>

                @endif

            </div>

            <div class="col-md-6">

                <h5>Fecha</h5>

                <p>

                    {{ \Carbon\Carbon::parse($mantenimiento->fecha_mantenimiento)->format('d/m/Y') }}

                </p>

            </div>

        </div>

        <div class="row mb-4">

            <div class="col-md-6">

                <h5>Estado del Equipo</h5>

                @if($mantenimiento->equipo->estado == 'Disponible')

                    <span class="badge bg-success">

                        Disponible

                    </span>

                @elseif($mantenimiento->equipo->estado == 'En mantenimiento')

                    <span class="badge bg-warning text-dark">

                        En mantenimiento

                    </span>

                @elseif($mantenimiento->equipo->estado == 'Dado de baja')

                    <span class="badge bg-danger">

                        Dado de baja

                    </span>

                @else

                    <span class="badge bg-primary">

                        En uso

                    </span>

                @endif

            </div>

            <div class="col-md-6">
                <h5>Ubicación</h5>

                <p>

                    {{ $mantenimiento->equipo->ubicacion->nombre_area }}

                </p>

            </div>

        </div>

        <hr>

        <div class="mb-4">

            <h5>
                Descripción de la Falla
            </h5>

            <div class="border rounded p-3 bg-light">

                {{ $mantenimiento->descripcion_falla }}

            </div>

        </div>

        <div class="mb-4">

            <h5>
                Acciones Realizadas
            </h5>

            <div class="border rounded p-3 bg-light">

                {{ $mantenimiento->acciones_realizadas }}

            </div>

        </div>

    </div>

</div>
@endsection