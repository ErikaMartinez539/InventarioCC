@extends('layouts.app')

@section('contenido')

<h2 class="mb-4">
    Editar Ubicación
</h2>

<form action="{{ route('ubicaciones.update', $ubicacion->id_ubicacion) }}"
      method="POST"
      class="card p-4 shadow-sm">

    @csrf
    @method('PUT')

    <div class="mb-3">

        <label>Nombre Área</label>

        <input type="text"
               name="nombre_area"
               class="form-control"
               value="{{ $ubicacion->nombre_area }}">

    </div>

    <div class="mb-3">

        <label>Capacidad</label>

        <input type="number"
               name="capacidad"
               class="form-control"
               value="{{ $ubicacion->capacidad }}">

    </div>

    <button class="btn btn-warning">

        Actualizar

    </button>

</form>

@endsection