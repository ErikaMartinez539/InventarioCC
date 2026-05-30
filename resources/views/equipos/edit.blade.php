@extends('layouts.app')

@section('contenido')

<h2 class="mb-4">
    Editar Equipo
</h2>

<form action="{{ route('equipos.update', $equipo->id_equipo) }}"
      method="POST"
      class="card p-4 shadow-sm">

    @csrf
    @method('PUT')

    <div class="mb-3">

        <label>Tipo Equipo</label>

        <input type="text"
               name="tipo_equipo"
               class="form-control"
               value="{{ $equipo->tipo_equipo }}">

    </div>

    <div class="mb-3">

        <label>Número Serie</label>

        <input type="text"
               name="num_serie"
               class="form-control"
               value="{{ $equipo->num_serie }}">

    </div>

    <div class="mb-3">

        <label>Marca</label>

        <input type="text"
               name="marca"
               class="form-control"
               value="{{ $equipo->marca }}">
    </div>

    <div class="mb-3">
        <label>Modelo</label>
        <input type="text"
               name="modelo"
               class="form-control"
               value="{{ $equipo->modelo }}">
    </div>

    <div class="mb-3">

        <label>Características</label>

        <textarea name="caracteristicas"
                  class="form-control">{{ $equipo->caracteristicas }}</textarea>
    </div>

    <div class="mb-3">

        <label>Estado</label>

        <select name="estado"
                class="form-select">

            <option value="Disponible"
                {{ $equipo->estado == 'Disponible' ? 'selected' : '' }}>
                Disponible
            </option>

            <option value="En uso"
                {{ $equipo->estado == 'En uso' ? 'selected' : '' }}>
                En uso
            </option>

            <option value="En mantenimiento"
                {{ $equipo->estado == 'En mantenimiento' ? 'selected' : '' }}>
                En mantenimiento
            </option>

            <option value="Dado de baja"
                {{ $equipo->estado == 'Dado de baja' ? 'selected' : '' }}>
                Dado de baja
            </option>

        </select>
    </div>

    <button class="btn btn-warning"> Actualizar </button>
</form>
@endsection