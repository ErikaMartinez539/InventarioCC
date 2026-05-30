@extends('layouts.app')
@section('contenido')

<div class="d-flex justify-content-between mb-4">
    <h2>
        Detalles del Área
    </h2>

    <a href="{{ route('ubicaciones.index') }}"
       class="btn btn-secondary">
        Regresar
    </a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="row mb-3">
            <div class="col-md-6">
                <h5>Área</h5>
                <p>{{ $ubicacion->nombre_area}}</p>
            </div>

            <div class="col-md-6">
                <h5>Capacidad</h5>
                <p>{{ $ubicacion->capacidad }}</p>
            </div>
        </div>


        <div class="mb-4">
            <h5>Total Equipos</h5>
            <h4> {{ $ubicacion->equipos->count() }} </h4>
        </div>

        <hr>

        <h4 class="mb-3">
            Equipos
        </h4>

        @if($ubicacion->equipos->count() > 0)
            <table class="table table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>Tipo</th>
                        <th>Serie</th>
                        <th>Marca</th>
                        <th>Modelo</th>
                        <th>Estado</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($ubicacion->equipos as $equipo)
                    <tr>
                        <td>
                            {{ $equipo->tipo_equipo }}
                        </td>

                        <td>
                            {{ $equipo->num_serie }}
                        </td>

                        <td>
                            {{ $equipo->marca }}
                        </td>

                        <td>
                            {{ $equipo->modelo }}
                        </td>

                        <td>
                            {{ $equipo->estado }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

        @else
            <div class="alert alert-info">
                Esta área no tiene equipos.
            </div>
        @endif
    </div>
</div>
@endsection