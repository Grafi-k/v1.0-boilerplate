@extends('layouts.panel')

@section('content')
<div class="card shadow">
    <div class="card-header border-0">
        <div class="row align-items-center">
            <div class="col">
                <h3 class="mb-0">Gestionar Horarios — {{ $doctor->name }}</h3>
            </div>
        </div>
    </div>

    <div class="card-body">
        @if (session('notification'))
            <div class="alert alert-success" role="alert">
                {{ session('notification') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger" role="alert">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (auth()->user()->role === 'admin' && $doctors->isNotEmpty())
            <form method="GET" action="{{ url('/schedule') }}" class="mb-4">
                <div class="form-row align-items-end">
                    <div class="col-md-6">
                        <label for="doctor_select">Seleccionar especialista</label>
                        <select id="doctor_select" name="doctor_id" class="form-control" onchange="this.form.submit()">
                            @foreach ($doctors as $doc)
                                <option value="{{ $doc->id }}" {{ $doc->id === $doctor->id ? 'selected' : '' }}>
                                    {{ $doc->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </form>
        @endif

        <form action="{{ url('/schedule') }}" method="POST">
            @csrf
            <input type="hidden" name="doctor_id" value="{{ $doctor->id }}">

            <div class="table-responsive">
                <table class="table align-items-center table-flush">
                    <thead class="thead-light">
                        <tr>
                            <th scope="col">Día</th>
                            <th scope="col">Estado</th>
                            <th scope="col">Turno Mañana</th>
                            <th scope="col">Turno Tarde</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($days as $dayIndex => $dayName)
                            @php
                                $schedule = $schedules->get($dayIndex);
                                $oldActive = old('active');
                                $isActive = is_array($oldActive)
                                    ? in_array((string) $dayIndex, array_map('strval', $oldActive), true)
                                    : (bool) ($schedule?->active ?? false);

                                $mStart = old("morning_start.$dayIndex", substr($schedule?->morning_start ?? '09:00', 0, 5));
                                $mEnd = old("morning_end.$dayIndex", substr($schedule?->morning_end ?? '13:00', 0, 5));
                                $aStart = old("afternoon_start.$dayIndex", substr($schedule?->afternoon_start ?? '15:00', 0, 5));
                                $aEnd = old("afternoon_end.$dayIndex", substr($schedule?->afternoon_end ?? '19:00', 0, 5));
                            @endphp
                            <tr>
                                <th scope="row">{{ $dayName }}</th>
                                <td>
                                    <div class="custom-control custom-switch">
                                        <input
                                            type="checkbox"
                                            class="custom-control-input day-toggle"
                                            id="active_{{ $dayIndex }}"
                                            data-label-id="toggle_label_{{ $dayIndex }}"
                                            name="active[]"
                                            value="{{ $dayIndex }}"
                                            {{ $isActive ? 'checked' : '' }}
                                        >
                                        <label class="custom-control-label" id="toggle_label_{{ $dayIndex }}" for="active_{{ $dayIndex }}">
                                            {{ $isActive ? 'Activo' : 'Descanso' }}
                                        </label>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <input type="time" name="morning_start[{{ $dayIndex }}]" class="form-control form-control-sm mr-2" value="{{ $mStart }}">
                                        <span class="mr-2">a</span>
                                        <input type="time" name="morning_end[{{ $dayIndex }}]" class="form-control form-control-sm" value="{{ $mEnd }}">
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <input type="time" name="afternoon_start[{{ $dayIndex }}]" class="form-control form-control-sm mr-2" value="{{ $aStart }}">
                                        <span class="mr-2">a</span>
                                        <input type="time" name="afternoon_end[{{ $dayIndex }}]" class="form-control form-control-sm" value="{{ $aEnd }}">
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary">Guardar horarios</button>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.day-toggle').forEach(function (toggle) {
            toggle.addEventListener('change', function () {
                const label = document.getElementById(this.dataset.labelId);
                if (label) {
                    label.textContent = this.checked ? 'Activo' : 'Descanso';
                }
            });
        });
    });
</script>
@endsection