@extends('layouts.app')
@section('contenido')

<div class="d-flex justify-content-between mb-4">
    <h2> <i class="bi bi-pc-display"></i> Equipos </h2>
    <a href="{{ route('equipos.create') }}" class="btn btn-primary"> Nuevo Equipo </a>
</div>

<table class="table table-bordered table-hover bg-white shadow-sm">

    <thead class="table-dark">
        <tr>
            <th>Tipo</th>
            <th>Serie</th>
            <th>Marca</th>
            <th>Modelo</th>
            <th>Estado</th>
            <th>Ubicación</th>
            <th>Acciones</th>
        </tr>
    </thead>

    <tbody>
        @foreach($equipos as $equipo)
        <tr>
            <td>{{ $equipo->tipo_equipo }}</td>
            <td>{{ $equipo->num_serie }}</td>
            <td>{{ $equipo->marca }}</td>
            <td>{{ $equipo->modelo }}</td>
            <td>{{ $equipo->estado }}</td>
            <td>{{ $equipo->ubicacion->nombre_area }}</td>

            <td>
                <a href="{{ route('equipos.show', $equipo->id_equipo) }}" class="btn btn-info btn-sm"> Ver </a>
                <a href="{{ route('equipos.edit', $equipo->id_equipo) }}" class="btn btn-warning btn-sm"> Editar </a>

                <form action="{{ route('equipos.destroy', $equipo->id_equipo) }}"
                      method="POST"
                      class="d-inline">
                    @csrf
                    @method('DELETE')

                    <button class="btn btn-danger btn-sm" onclick="return confirm('¿Deseas eliminar este equipo?')"> Eliminar </button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection