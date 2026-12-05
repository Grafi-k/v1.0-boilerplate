@extends('layouts.panel')

@section('content')
<div class="card shadow">
    <div class="card-header border-0">
        <div class="row align-items-center">
            <div class="col">
                <h3 class="mb-0">Calendario de Citas</h3>
            </div>
            <div class="col text-right">
                <a href="{{ url('/appointments') }}" class="btn btn-sm btn-secondary">
                    <i class="fas fa-list mr-1"></i> Vista Tabla
                </a>
                @if (auth()->user()->role === 'patient' || auth()->user()->role === 'admin')
                    <a href="{{ url('/appointments/create') }}" class="btn btn-sm btn-primary">
                        <i class="fas fa-plus mr-1"></i> Nueva Cita
                    </a>
                @endif
            </div>
        </div>
    </div>

    <div class="card-body">
        <div id="appointments-calendar" style="min-height: 550px;"></div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const calendarEl = document.getElementById('appointments-calendar');

    if (!calendarEl || typeof FullCalendar === 'undefined') {
        return;
    }

    const calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        locale: 'es',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,timeGridDay'
        },
        events: {
            url: '{{ url('/appointments/events') }}',
            failure: function () {
                calendarEl.innerHTML = '<div class="alert alert-warning mb-0">No se pudieron cargar los eventos del calendario.</div>';
            }
        }
    });

    calendar.render();
});
</script>
@endsection