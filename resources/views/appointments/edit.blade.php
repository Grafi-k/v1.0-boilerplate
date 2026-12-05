@extends('layouts.panel')

@section('content')
<div class="card shadow">
    <div class="card-header border-0">
        <div class="row align-items-center">
            <div class="col">
                <h3 class="mb-0">Editar Cita #{{ $appointment->id }}</h3>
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

        <form action="{{ url('/appointments/' . $appointment->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="specialty_id">Especialidad</label>
                    <select name="specialty_id" id="specialty_id" class="form-control" required>
                        <option value="">Selecciona una especialidad</option>
                        @foreach ($specialties as $specialty)
                            <option value="{{ $specialty->id }}" {{ old('specialty_id', $appointment->specialty_id) == $specialty->id ? 'selected' : '' }}>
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
                            <option value="{{ $doctor->id }}" {{ old('doctor_id', $appointment->doctor_id) == $doctor->id ? 'selected' : '' }}>
                                {{ $doctor->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group col-md-4">
                    <label for="scheduled_date">Fecha</label>
                    <input
                        type="date"
                        name="scheduled_date"
                        id="scheduled_date"
                        class="form-control"
                        value="{{ old('scheduled_date', $appointment->scheduled_date) }}"
                        required
                    >
                </div>

                <div class="form-group col-md-4">
                    <label for="scheduled_time">Hora disponible</label>
                    @php
                        $currentTime = old('scheduled_time', substr($appointment->scheduled_time, 0, 5));
                    @endphp
                    <select name="scheduled_time" id="scheduled_time" class="form-control" required>
                        <option value="{{ $currentTime }}" selected>{{ $currentTime }} (actual)</option>
                    </select>
                </div>

                <div class="form-group col-md-4">
                    <label for="type">Tipo de consulta</label>
                    <select name="type" id="type" class="form-control" required>
                        @php
                            $types = ['Consulta', 'Seguimiento', 'Revisión', 'Urgencia'];
                        @endphp
                        @foreach ($types as $typeOption)
                            <option value="{{ $typeOption }}" {{ old('type', $appointment->type) === $typeOption ? 'selected' : '' }}>
                                {{ $typeOption }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            @if (in_array(auth()->user()->role, ['admin', 'doctor'], true))
                <div class="form-group">
                    <label for="status">Estado de la cita</label>
                    <select name="status" id="status" class="form-control">
                        @foreach (['Reservada', 'Confirmada', 'Atendida'] as $statusOption)
                            <option value="{{ $statusOption }}" {{ old('status', $appointment->status) === $statusOption ? 'selected' : '' }}>
                                {{ $statusOption }}
                            </option>
                        @endforeach
                    </select>
                    <small class="form-text text-muted">
                        Permite corregir el estado si la cita se marcó como atendida por error.
                    </small>
                </div>
            @endif

            <div class="form-group">
                <label for="description">Motivo / Síntomas / Notas</label>
                <textarea name="description" id="description" rows="3" class="form-control" placeholder="Describe brevemente el motivo de la cita...">{{ old('description', $appointment->description) }}</textarea>
            </div>

            <button type="submit" class="btn btn-primary">Actualizar cita</button>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const specialtySelect = document.getElementById('specialty_id');
    const doctorSelect = document.getElementById('doctor_id');
    const dateInput = document.getElementById('scheduled_date');
    const timeSelect = document.getElementById('scheduled_time');

    const originalDoctorId = @json((string) $appointment->doctor_id);
    const originalDate = @json($appointment->scheduled_date);
    const originalTime = @json(substr($appointment->scheduled_time, 0, 5));
    const selectedTime = @json(old('scheduled_time', substr($appointment->scheduled_time, 0, 5)));

    async function loadDoctorsBySpecialty(preselectDoctorId = null) {
        const specialtyId = specialtySelect.value;

        doctorSelect.innerHTML = '<option value="">Cargando médicos...</option>';

        if (!specialtyId) {
            doctorSelect.innerHTML = '<option value="">Selecciona primero una especialidad</option>';
            return;
        }

        try {
            const response = await fetch(`/specialties/${specialtyId}/doctors`, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            });

            if (!response.ok) throw new Error('Error al cargar médicos');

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

            if (!response.ok) throw new Error('Error al consultar disponibilidad');

            const data = await response.json();
            const slots = Array.isArray(data.slots) ? [...data.slots] : [];

            // Mantener el horario actual de esta cita si sigue siendo el mismo médico y fecha
            if (String(doctorId) === originalDoctorId && date === originalDate && !slots.includes(originalTime)) {
                slots.unshift(originalTime);
                slots.sort();
            }

            timeSelect.innerHTML = '';

            if (slots.length === 0) {
                timeSelect.innerHTML = '<option value="">Sin horarios disponibles este día</option>';
                return;
            }

            slots.forEach(function (slot) {
                const option = document.createElement('option');
                option.value = slot;
                option.textContent = (slot === originalTime && String(doctorId) === originalDoctorId && date === originalDate)
                    ? `${slot} (actual)`
                    : slot;
                if (selectedTime === slot) {
                    option.selected = true;
                }
                timeSelect.appendChild(option);
            });
        } catch (error) {
            timeSelect.innerHTML = `<option value="${originalTime}" selected>${originalTime} (actual)</option>`;
        }
    }

    specialtySelect.addEventListener('change', function () {
        loadDoctorsBySpecialty(null);
    });

    doctorSelect.addEventListener('change', loadAvailableSlots);
    dateInput.addEventListener('change', loadAvailableSlots);

    if (specialtySelect.value) {
        loadDoctorsBySpecialty(doctorSelect.value);
    }
});
</script>
@endsection