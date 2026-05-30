@extends('layouts.app')
@section('contenido')

<div class="d-flex justify-content-between mb-4">
    <h2><i class="bi bi-tools"></i>Mantenimientos</h2>
    <a href="{{ route('mantenimientos.create') }}" class="btn btn-primary"> Nuevo Mantenimiento </a>
</div>

<table class="table table-bordered table-hover bg-white shadow-sm">
    <thead class="table-dark">
        <tr>
            <th>Equipo</th>
            <th>Tipo</th>
            <th>Fecha</th>
            <th>Acciones</th>
        </tr>
    </thead>

    <tbody>
        @foreach($mantenimientos as $mantenimiento)
        <tr>
            <td>
                <strong> {{ $mantenimiento->equipo->marca }} </strong>
                <br>
                <small class="text-muted"> {{ $mantenimiento->equipo->modelo }} </small>
            </td>

            <td>
                @if($mantenimiento->tipo_mantenimiento == 'Preventivo')
                    <span class="badge bg-primary"> Preventivo </span>
                @else
                    <span class="badge bg-danger"> Correctivo </span>
                @endif
            </td>
            <td>{{ $mantenimiento->fecha_mantenimiento }}</td>
            <td>
                <a href="{{ route('mantenimientos.show', $mantenimiento->id_mantenimiento) }}" class="btn btn-info btn-sm"> Ver </a>
                <a href="{{ route('mantenimientos.edit', $mantenimiento->id_mantenimiento) }}" class="btn btn-warning btn-sm"> Editar </a>
                <form action="{{ route('mantenimientos.destroy', $mantenimiento->id_mantenimiento) }}"
                      method="POST"
                      class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar mantenimiento?')"> Eliminar </button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection