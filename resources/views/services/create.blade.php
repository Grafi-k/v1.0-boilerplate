@extends('layouts.panel')

@section('content')
<div class="card shadow">
    <div class="card-header border-0 d-flex justify-content-between align-items-center">
        <h3 class="mb-0">Nuevo Servicio o Combinación</h3>
        <a href="{{ route('services.index') }}" class="btn btn-sm btn-secondary">
            Volver al listado
        </a>
    </div>

    <div class="card-body">
        @if ($errors->any())
            <div class="alert alert-danger" role="alert">
                <ul class="mb-0 pl-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('services.store') }}" method="POST">
            @csrf

            <div class="row">
                <div class="col-md-8">
                    <div class="form-group">
                        <label class="form-control-label" for="name">Nombre del servicio o combinación</label>
                        <input type="text" name="name" id="name" class="form-control"
                               value="{{ old('name') }}" placeholder="Ej. Facial Hidratante o Combo Renovación Total" required>
                    </div>
                </div>

                <div class="col-md-4 d-flex align-items-center">
                    <div class="custom-control custom-checkbox mt-3">
                        <input type="checkbox" class="custom-control-input" id="is_combo" name="is_combo" value="1"
                               {{ old('is_combo') ? 'checked' : '' }}>
                        <label class="custom-control-label font-weight-bold" for="is_combo">
                            Es combinación / paquete de servicios
                        </label>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label class="form-control-label" for="description">Descripción</label>
                <textarea name="description" id="description" rows="2" class="form-control"
                          placeholder="Breve detalle de lo que incluye o beneficios del tratamiento">{{ old('description') }}</textarea>
            </div>

            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label class="form-control-label" for="duration_minutes">Duración (minutos)</label>
                        <input type="number" name="duration_minutes" id="duration_minutes" class="form-control"
                               min="15" max="480" value="{{ old('duration_minutes', 60) }}"
                               placeholder="Opcional en combo: suma servicios base">
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-group">
                        <label class="form-control-label" for="price">Precio ($)</label>
                        <input type="number" step="0.01" min="0" name="price" id="price" class="form-control"
                               value="{{ old('price') }}" placeholder="Opcional en combo: suma servicios base">
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-group">
                        <label class="form-control-label" for="cabin_type">Área / Cabina sugerida</label>
                        <select name="cabin_type" id="cabin_type" class="form-control">
                            <option value="">Sin especificar</option>
                            <option value="cabina_doble" {{ old('cabin_type') === 'cabina_doble' ? 'selected' : '' }}>Cabina doble</option>
                            <option value="spa_capilar" {{ old('cabin_type') === 'spa_capilar' ? 'selected' : '' }}>Spa capilar</option>
                            <option value="pedicura" {{ old('cabin_type') === 'pedicura' ? 'selected' : '' }}>Área de pedicura</option>
                        </select>
                    </div>
                </div>
            </div>

            {{-- Bloque visible únicamente cuando se marca como combinación --}}
            <div id="combo-services-box" class="border rounded p-3 mb-4 bg-light" style="display: none;">
                <label class="form-control-label d-block mb-2">
                    Servicios individuales que integran esta combinación
                </label>
                <small class="text-muted d-block mb-3">
                    Si dejas duración o precio vacíos, el controlador los calcula con los servicios seleccionados.
                </small>

                @php
                    $selectedComboIds = collect(old('service_ids', []))->map(fn ($id) => (int) $id)->all();
                @endphp

                <div class="row">
                    @forelse ($individualServices as $item)
                        <div class="col-md-4 mb-2">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" class="custom-control-input"
                                       id="combo_service_{{ $item->id }}"
                                       name="service_ids[]"
                                       value="{{ $item->id }}"
                                       {{ in_array($item->id, $selectedComboIds, true) ? 'checked' : '' }}>
                                <label class="custom-control-label" for="combo_service_{{ $item->id }}">
                                    {{ $item->name }}
                                    <small class="text-muted">({{ $item->duration_minutes ?? 60 }} min)</small>
                                </label>
                            </div>
                        </div>
                    @empty
                        <div class="col-12">
                            <small class="text-muted">No hay servicios individuales previos para combinar.</small>
                        </div>
                    @endforelse
                </div>
            </div>

            @php
                $assignedDoctorIds = isset($service)
                    ? $service->doctors->pluck('id')->map(fn ($id) => (int) $id)->all()
                    : [];

                $selectedDoctorIds = collect(old('doctor_ids', $assignedDoctorIds))
                    ->map(fn ($id) => (int) $id)
                    ->all();
            @endphp

            <div class="form-group">
                <label class="form-control-label d-block mb-2">Consultoras / Terapeutas asignadas</label>

                <div class="row">
                    @forelse ($therapists ?? [] as $therapist)
                        <div class="col-md-4 mb-2">
                            <div class="custom-control custom-checkbox">
                                <input
                                    type="checkbox"
                                    class="custom-control-input"
                                    id="therapist_{{ $therapist->id }}"
                                    name="doctor_ids[]"
                                    value="{{ $therapist->id }}"
                                    {{ in_array((int) $therapist->id, $selectedDoctorIds, true) ? 'checked' : '' }}
                                >
                                <label class="custom-control-label" for="therapist_{{ $therapist->id }}">
                                    {{ $therapist->name }}
                                </label>
                            </div>
                        </div>
                    @empty
                        <div class="col-12">
                            <small class="text-muted">Aún no hay consultoras/terapeutas registradas.</small>
                        </div>
                    @endforelse
                </div>

                @error('doctor_ids')
                    <small class="text-danger d-block mt-1">{{ $message }}</small>
                @enderror
            </div>

            <hr class="my-4">

            @include('services._commission_fields', ['service' => $service ?? null])

            <div class="mt-4">
                <button type="submit" class="btn btn-primary">Guardar servicio</button>
                <a href="{{ route('services.index') }}" class="btn btn-outline-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const comboCheckbox = document.getElementById('is_combo');
    const comboBox = document.getElementById('combo-services-box');

    function toggleComboBox() {
        if (!comboCheckbox || !comboBox) return;
        comboBox.style.display = comboCheckbox.checked ? 'block' : 'none';
    }

    toggleComboBox();
    comboCheckbox?.addEventListener('change', toggleComboBox);
});
</script>
@endsection