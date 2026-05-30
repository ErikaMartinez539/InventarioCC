@extends('layouts.app')

@section('contenido')

<h2 class="mb-4">
    Editar Mantenimiento
</h2>

<form action="{{ route('mantenimientos.update', $mantenimiento->id_mantenimiento) }}"
      method="POST"
      class="card p-4 shadow-sm">

    @csrf
    @method('PUT')

    <div class="mb-3">

        <label>Descripción Falla</label>

        <textarea name="descripcion_falla"
                  class="form-control">{{ $mantenimiento->descripcion_falla }}</textarea>

    </div>

    <div class="mb-3">

        <label>Acciones Realizadas</label>

        <textarea name="acciones_realizadas"
                  class="form-control">{{ $mantenimiento->acciones_realizadas }}</textarea>

    </div>

    <button class="btn btn-warning">

        Actualizar

    </button>

</form>

@endsection