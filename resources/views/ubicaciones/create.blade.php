@extends('layouts.app')

@section('contenido')

<h2 class="mb-4">
    Registrar Ubicación
</h2>

<form action="{{ route('ubicaciones.store') }}"
      method="POST"
      class="card p-4 shadow-sm">

    @csrf

    <div class="mb-3">

        <label>Nombre Área</label>

        <input type="text"
               name="nombre_area"
               class="form-control">

    </div>

    <div class="mb-3">

        <label>Capacidad</label>

        <input type="number"
               name="capacidad"
               class="form-control">

    </div>

    <button class="btn btn-primary">

        Guardar

    </button>

</form>

@endsection