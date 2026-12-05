@extends('layouts.panel')

@section('content')
<div class="card shadow">
    <div class="card-header border-0">
        <div class="row align-items-center">
            <div class="col">
                <h3 class="mb-0">Editar Médico</h3>
            </div>
            <div class="col text-right">
                <a href="{{ url('/doctors') }}" class="btn btn-sm btn-success">
                    <i class="fas fa-chevron-left"></i> Regresar
                </a>
            </div>
        </div>
    </div>

    <div class="card-body">
        @if ($errors->any())
            <div class="alert alert-danger" role="alert">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ url('/doctors/' . $doctor->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="name">Nombre del médico</label>
                <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $doctor->name) }}" required>
            </div>

            <div class="form-group">
                <label for="email">E-mail</label>
                <input type="email" name="email" id="email" class="form-control" value="{{ old('email', $doctor->email) }}" required>
            </div>

            <div class="form-group">
                <label for="cedula">Cédula</label>
                <input type="text" name="cedula" id="cedula" class="form-control" value="{{ old('cedula', $doctor->cedula) }}">
            </div>

            <div class="form-group">
                <label for="address">Dirección</label>
                <input type="text" name="address" id="address" class="form-control" value="{{ old('address', $doctor->address) }}">
            </div>

            <div class="form-group">
                <label for="phone">Teléfono | Móvil</label>
                <input type="text" name="phone" id="phone" class="form-control" value="{{ old('phone', $doctor->phone) }}">
            </div>

            <div class="form-group">
                <label for="password">Contraseña</label>
                <input type="text" name="password" id="password" class="form-control" value="">
                <small class="form-text text-muted">Déjala en blanco si no deseas cambiar la contraseña.</small>
            </div>

            @php
                $selectedSpecialtyIds = old('specialties', $doctor->specialties->pluck('id')->all());
            @endphp
            <div class="form-group">
                <label>Especialidades</label>
                @foreach ($specialties as $specialty)
                    <div class="custom-control custom-checkbox">
                        <input
                            type="checkbox"
                            class="custom-control-input"
                            id="specialty_{{ $specialty->id }}"
                            name="specialties[]"
                            value="{{ $specialty->id }}"
                            {{ in_array($specialty->id, $selectedSpecialtyIds) ? 'checked' : '' }}
                        >
                        <label class="custom-control-label" for="specialty_{{ $specialty->id }}">
                            {{ $specialty->name }}
                        </label>
                    </div>
                @endforeach
            </div>

            <button type="submit" class="btn btn-primary">Guardar cambios</button>
        </form>
    </div>
</div>
@endsection