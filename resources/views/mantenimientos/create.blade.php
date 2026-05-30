@extends('layouts.app')

@section('contenido')

<h2 class="mb-4">
    Registrar Mantenimiento
</h2>

<form action="{{ route('mantenimientos.store') }}"
      method="POST"
      class="card p-4 shadow-sm">

    @csrf

    <div class="mb-3">

        <label>Equipo</label>

        <select name="id_equipo"
                class="form-select">

            @foreach($equipos as $equipo)

                <option value="{{ $equipo->id_equipo }}">

                    {{ $equipo->marca }} - {{ $equipo->modelo }}

                </option>

            @endforeach

        </select>

    </div>

    <div class="mb-3">

        <label>Tipo Mantenimiento</label>

        <select name="tipo_mantenimiento"
                class="form-select">

            <option>Preventivo</option>
            <option>Correctivo</option>

        </select>

    </div>

    <div class="mb-3">

        <label>Descripción Falla</label>

        <textarea name="descripcion_falla"
                  class="form-control"></textarea>

    </div>

    <div class="mb-3">

        <label>Acciones Realizadas</label>

        <textarea name="acciones_realizadas"
                  class="form-control"></textarea>

    </div>

    <div class="mb-3">

        <label>Fecha</label>

        <input type="date"
               name="fecha_mantenimiento"
               class="form-control">

    </div>

    <button class="btn btn-primary">

        Guardar

    </button>

</form>

@endsection