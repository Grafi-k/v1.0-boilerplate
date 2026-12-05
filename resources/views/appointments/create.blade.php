@extends('layouts.panel')

@section('content')
<div class="card shadow">
    <div class="card-header border-0">
        <div class="row align-items-center">
            <div class="col">
                <h3 class="mb-0">Registrar Nueva Cita</h3>
            </div>
            <div class="col text-right">
                <a href="{{ url('/appointments') }}" class="btn btn-sm btn-success">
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

        <form action="{{ url('/appointments') }}" method="POST">
            @csrf

            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="specialty_id">Especialidad</label>
                    <select name="specialty_id" id="specialty_id" class="form-control" required>
                        <option value="">Selecciona una especialidad</option>
                        @foreach ($specialties as $specialty)
                            <option value="{{ $specialty->id }}" {{ ($selectedSpecialtyId ?? old('specialty_id')) == $specialty->id ? 'selected' : '' }}>
                                {{ $specialty->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group col-md-6">
                    <label for="doctor_id">Médico / Especialista</label>
                    <select name="doctor_id" id="doctor_id" class="form-control" required>
                        <option value="">Selecciona un médico</option>
                        @foreach ($doctors as $doctor)
                            <option value="{{ $doctor->id }}" {{ old('doctor_id') == $doctor->id ? 'selected' : '' }}>
                                {{ $doctor->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
            
            @if (auth()->user()->role === 'admin')
                <div class="form-group">
                    <label for="patient_id">Paciente</label>
                    <select name="patient_id" id="patient_id" class="form-control">
                        <option value="">Asignar a mi usuario ({{ auth()->user()->name }})</option>
                        @foreach ($patients as $patient)
                            <option value="{{ $patient->id }}" {{ old('patient_id') == $patient->id ? 'selected' : '' }}>
                                {{ $patient->name }} ({{ $patient->email }})
                            </option>
                        @endforeach
                    </select>
                    <small class="form-text text-muted">
                        Opcional: selecciona un paciente registrado o déjalo vacío para agendarla a tu nombre.
                    </small>
                </div>
            @endif

            <div class="form-row">
                <div class="form-group col-md-4">
                    <label for="scheduled_date">Fecha</label>
                    <input
                        type="date"
                        name="scheduled_date"
                        id="scheduled_date"
                        class="form-control"
                        min="{{ now()->toDateString() }}"
                        value="{{ old('scheduled_date', now()->toDateString()) }}"
                        required
                    >
                </div>

                <div class="form-group col-md-4">
                    <label for="scheduled_time">Hora disponible</label>
                    <select name="scheduled_time" id="scheduled_time" class="form-control" required>
                        <option value="">Selecciona médico y fecha</option>
                        @if (old('scheduled_time'))
                            <option value="{{ old('scheduled_time') }}" selected>{{ old('scheduled_time') }}</option>
                        @endif
                    </select>
                </div>

                <div class="form-group col-md-4">
                    <label for="type">Tipo de consulta</label>
                    <select name="type" id="type" class="form-control" required>
                        @php
                            $types = ['Consulta', 'Seguimiento', 'Revisión', 'Urgencia'];
                        @endphp
                        @foreach ($types as $typeOption)
                            <option value="{{ $typeOption }}" {{ old('type', 'Consulta') === $typeOption ? 'selected' : '' }}>
                                {{ $typeOption }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label for="description">Motivo / Síntomas / Notas</label>
                <textarea name="description" id="description" rows="3" class="form-control" placeholder="Describe brevemente el motivo de la cita...">{{ old('description') }}</textarea>
            </div>

            <button type="submit" class="btn btn-primary">Guardar cita</button>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const specialtySelect = document.getElementById('specialty_id');
    const doctorSelect = document.getElementById('doctor_id');
    const dateInput = document.getElementById('scheduled_date');
    const timeSelect = document.getElementById('scheduled_time');

    const oldDoctorId = @json(old('doctor_id'));
    const oldTime = @json(old('scheduled_time'));

    async function loadDoctorsBySpecialty(preselectDoctorId = null) {
        const specialtyId = specialtySelect.value;

        doctorSelect.innerHTML = '<option value="">Cargando médicos...</option>';
        timeSelect.innerHTML = '<option value="">Selecciona médico y fecha</option>';

        if (!specialtyId) {
            doctorSelect.innerHTML = '<option value="">Selecciona primero una especialidad</option>';
            return;
        }

        try {
            const response = await fetch(`/specialties/${specialtyId}/doctors`, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            });

            if (!response.ok) {
                throw new Error('Error al cargar médicos');
            }

            const doctors = await response.json();
            doctorSelect.innerHTML = '';

            if (!doctors.length) {
                doctorSelect.innerHTML = '<option value="">No hay médicos asignados a esta especialidad</option>';
                return;
            }

            const placeholder = document.createElement('option');
            placeholder.value = '';
            placeholder.textContent = 'Selecciona un médico';
            doctorSelect.appendChild(placeholder);

            doctors.forEach(function (doctor) {
                const option = document.createElement('option');
                option.value = doctor.id;
                option.textContent = doctor.name;
                if (preselectDoctorId && String(preselectDoctorId) === String(doctor.id)) {
                    option.selected = true;
                }
                doctorSelect.appendChild(option);
            });

            if (doctorSelect.value && dateInput.value) {
                loadAvailableSlots();
            }
        } catch (error) {
            doctorSelect.innerHTML = '<option value="">Error al cargar médicos</option>';
        }
    }

    async function loadAvailableSlots() {
        const doctorId = doctorSelect.value;
        const date = dateInput.value;

        timeSelect.innerHTML = '<option value="">Cargando horarios...</option>';

        if (!doctorId || !date) {
            timeSelect.innerHTML = '<option value="">Selecciona médico y fecha</option>';
            return;
        }

        try {
            const url = new URL('{{ route('appointments.availability') }}', window.location.origin);
            url.searchParams.set('doctor_id', doctorId);
            url.searchParams.set('date', date);

            const response = await fetch(url, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            });

            if (!response.ok) {
                throw new Error('Error al consultar disponibilidad');
            }

            const data = await response.json();
            timeSelect.innerHTML = '';

            if (!data.slots || data.slots.length === 0) {
                timeSelect.innerHTML = '<option value="">Sin horarios disponibles este día</option>';
                return;
            }

            const placeholder = document.createElement('option');
            placeholder.value = '';
            placeholder.textContent = 'Selecciona una hora';
            timeSelect.appendChild(placeholder);

            data.slots.forEach(function (slot) {
                const option = document.createElement('option');
                option.value = slot;
                option.textContent = slot;
                if (oldTime && oldTime === slot) {
                    option.selected = true;
                }
                timeSelect.appendChild(option);
            });
        } catch (error) {
            timeSelect.innerHTML = '<option value="">No se pudieron cargar los horarios</option>';
        }
    }

    specialtySelect.addEventListener('change', function () {
        loadDoctorsBySpecialty(null);
    });

    doctorSelect.addEventListener('change', loadAvailableSlots);
    dateInput.addEventListener('change', loadAvailableSlots);

    if (specialtySelect.value && doctorSelect.options.length <= 1) {
        loadDoctorsBySpecialty(oldDoctorId);
    } else if (doctorSelect.value && dateInput.value) {
        loadAvailableSlots();
    }
});
</script>
@endsection