@extends('layouts.app')
@section('contenido')

<div class="d-flex justify-content-between mb-4">
    <h2><i class="bi bi-building"></i>Ubicaciones</h2>
    <a href="{{ route('ubicaciones.create') }}"
       class="btn btn-primary">
        Nueva Ubicación
    </a>

</div>

<table class="table table-bordered table-hover bg-white shadow-sm">
    <thead class="table-dark">
        <tr>
            <th>Área</th>
            <th>Capacidad</th>
            <th>Equipos</th>
            <th>Acciones</th>
        </tr>
    </thead>

    <tbody>
        @foreach($ubicaciones as $ubicacion)
        <tr>
            <td>{{ $ubicacion->nombre_area }}</td>
            <td>{{ $ubicacion->capacidad }}</td>
            <td>{{ $ubicacion->equipos_count }}</td>
            <td>
                <a href="{{ route('ubicaciones.show', $ubicacion->id_ubicacion) }}" class="btn btn-info btn-sm"> Ver </a>
                <a href="{{ route('ubicaciones.edit', $ubicacion->id_ubicacion) }}" class="btn btn-warning btn-sm"> Editar </a>

                <form action="{{ route('ubicaciones.destroy', $ubicacion->id_ubicacion) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')

                    <button class="btn btn-danger btn-sm"
                            onclick="return confirm('¿Eliminar ubicación?')">

                        Eliminar

                    </button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
