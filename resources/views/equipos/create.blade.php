@extends('layouts.app')

@section('contenido')

<h2 class="mb-4">
    Registrar Equipo
</h2>

<form action="{{ route('equipos.store') }}"
      method="POST"
      class="card p-4 shadow-sm">

    @csrf

    <div class="mb-3">

        <label>Tipo Equipo</label>

        <input type="text"
               name="tipo_equipo"
               class="form-control">

    </div>

    <div class="mb-3">

        <label>Número Serie</label>

        <input type="text"
               name="num_serie"
               class="form-control">

    </div>

    <div class="mb-3">

        <label>Marca</label>

        <input type="text"
               name="marca"
               class="form-control">

    </div>

    <div class="mb-3">

        <label>Modelo</label>

        <input type="text"
               name="modelo"
               class="form-control">
    </div>

    <div class="mb-3">

        <label>Características</label>

        <textarea name="caracteristicas"
                  class="form-control"></textarea>
    </div>

    <div class="mb-3">
        <label>Estado</label>
        <select name="estado"
                class="form-select">

            <option value="Disponible">
                Disponible
            </option>

            <option value="En uso">
                En uso
            </option>

            <option value="En mantenimiento">
                En mantenimiento
            </option>

            <option value="Dado de baja">
                Dado de baja
            </option>
        </select>

    </div>

    <div class="mb-3">
        <label>Ubicación</label>
        <select name="ubicacion_id"
                class="form-select">

            @foreach($ubicaciones as $ubicacion)

                <option value="{{ $ubicacion->id_ubicacion }}">

                    {{ $ubicacion->nombre_area }}

                </option>

            @endforeach

        </select>

    </div>

    <button class="btn btn-primary">

        Guardar

    </button>

</form>

@endsection