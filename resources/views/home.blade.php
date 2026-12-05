@extends('layouts.panel')

@section('content')
<!-- Encabezado + Acciones rápidas -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm" style="border-radius: 0.85rem;">
            <div class="card-body d-flex flex-column flex-md-row align-items-md-center justify-content-between py-4">
                <div class="mb-3 mb-md-0">
                    <span class="badge badge-pill badge-primary mb-2 text-uppercase">
                        Panel {{ strtoupper($user->role) }}
                    </span>
                    <h2 class="font-weight-bold mb-1">Hola, {{ $user->name }}</h2>
                    <p class="text-muted mb-0">
                        Resumen operativo de citas y accesos directos del sistema.
                    </p>
                </div>

                <div class="d-flex flex-wrap">
                    <a href="{{ url('/appointments/calendar') }}" class="btn btn-outline-primary mr-2 mb-2">
                        <i class="ni ni-calendar-grid-58 mr-1"></i> Calendario
                    </a>
                    @if (in_array($user->role, ['admin', 'patient'], true))
                        <a href="{{ url('/appointments/create') }}" class="btn btn-primary mb-2 shadow-sm">
                            <i class="ni ni-fat-add mr-1"></i> Nueva Cita
                        </a>
                    @elseif ($user->role === 'doctor')
                        <a href="{{ url('/schedule') }}" class="btn btn-success mb-2 shadow-sm">
                            <i class="ni ni-time-alarm mr-1"></i> Mis Horarios
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 4 KPIs Reales -->
<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-3 mb-xl-0">
        <div class="card border-0 shadow-sm h-100" style="border-radius: 0.85rem;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="text-muted font-weight-bold text-uppercase small">Citas hoy</span>
                    <div class="icon icon-shape bg-gradient-primary text-white rounded-circle shadow">
                        <i class="ni ni-calendar-grid-58"></i>
                    </div>
                </div>
                <h2 class="font-weight-bold mb-1">{{ $stats['today'] }}</h2>
                <small class="text-muted">Agenda del {{ $today }}</small>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-3 mb-xl-0">
        <div class="card border-0 shadow-sm h-100" style="border-radius: 0.85rem;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="text-muted font-weight-bold text-uppercase small">Por atender</span>
                    <div class="icon icon-shape bg-gradient-orange text-white rounded-circle shadow">
                        <i class="ni ni-time-alarm"></i>
                    </div>
                </div>
                <h2 class="font-weight-bold mb-1">{{ $stats['reserved'] + $stats['confirmed'] }}</h2>
                <small class="text-muted">{{ $stats['reserved'] }} reservadas · {{ $stats['confirmed'] }} confirmadas</small>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-3 mb-md-0">
        <div class="card border-0 shadow-sm h-100" style="border-radius: 0.85rem;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="text-muted font-weight-bold text-uppercase small">Atendidas</span>
                    <div class="icon icon-shape bg-gradient-info text-white rounded-circle shadow">
                        <i class="ni ni-check-bold"></i>
                    </div>
                </div>
                <h2 class="font-weight-bold mb-1">{{ $stats['attended'] }}</h2>
                <small class="text-muted">Servicios completados</small>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm h-100" style="border-radius: 0.85rem;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="text-muted font-weight-bold text-uppercase small">
                        {{ $user->role === 'admin' ? 'Equipo activo' : 'Canceladas' }}
                    </span>
                    <div class="icon icon-shape bg-gradient-success text-white rounded-circle shadow">
                        <i class="ni ni-badge"></i>
                    </div>
                </div>
                <h2 class="font-weight-bold mb-1">
                    {{ $user->role === 'admin' ? $stats['doctors'] : $stats['canceled'] }}
                </h2>
                <small class="text-muted">
                    {{ $user->role === 'admin' ? 'Especialistas · ' . $stats['patients'] . ' pacientes' : 'Citas canceladas' }}
                </small>
            </div>
        </div>
    </div>
</div>

<!-- Gráfica de Estados + Demanda por Especialidad -->
<div class="row mb-4">
    <div class="col-xl-8 mb-4 mb-xl-0">
        <div class="card bg-gradient-default shadow-sm border-0 h-100" style="border-radius: 0.85rem;">
            <div class="card-header bg-transparent border-0">
                <h6 class="text-uppercase text-light ls-1 mb-1">Estado operativo</h6>
                <h3 class="text-white mb-0">Distribución de Citas</h3>
            </div>
            <div class="card-body">
                <div style="height: 260px;">
                    <canvas id="gfk-appointments-chart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-4">
        <div class="card shadow-sm border-0 h-100" style="border-radius: 0.85rem;">
            <div class="card-header border-0 bg-transparent">
                <div class="row align-items-center">
                    <div class="col">
                        <h3 class="mb-0">Por Especialidad</h3>
                    </div>
                    @if ($user->role === 'admin')
                        <div class="col text-right">
                            <a href="{{ url('/specialties') }}" class="btn btn-sm btn-primary">Ver todas</a>
                        </div>
                    @endif
                </div>
            </div>
            <div class="table-responsive">
                <table class="table align-items-center table-flush">
                    <thead class="thead-light">
                        <tr>
                            <th scope="col">Área</th>
                            <th scope="col">Citas</th>
                            <th scope="col"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($specialtiesBreakdown as $item)
                            <tr>
                                <th scope="row">{{ $item->name }}</th>
                                <td>{{ $item->appointments_count }}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <span class="mr-2">{{ $item->percentage }}%</span>
                                        <div class="w-100">
                                            <div class="progress">
                                                <div class="progress-bar bg-gradient-primary" role="progressbar" style="width: {{ $item->percentage }}%;"></div>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted py-4">Sin datos aún</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Próximas citas -->
<div class="row">
    <div class="col-12">
        <div class="card shadow-sm border-0" style="border-radius: 0.85rem;">
            <div class="card-header border-0 bg-transparent d-flex justify-content-between align-items-center">
                <h3 class="mb-0">Próximas Citas</h3>
                <a href="{{ url('/appointments') }}" class="btn btn-sm btn-primary">Gestionar citas</a>
            </div>
            <div class="table-responsive">
                <table class="table align-items-center table-flush">
                    <thead class="thead-light">
                        <tr>
                            <th scope="col">Especialidad</th>
                            @if ($user->role !== 'doctor')
                                <th scope="col">Médico</th>
                            @endif
                            @if ($user->role !== 'patient')
                                <th scope="col">Paciente</th>
                            @endif
                            <th scope="col">Fecha</th>
                            <th scope="col">Hora</th>
                            <th scope="col">Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($upcomingAppointments as $appt)
                            @php
                                $badgeClass = match ($appt->status) {
                                    'Confirmada' => 'badge-success',
                                    'Atendida' => 'badge-info',
                                    default => 'badge-warning',
                                };
                            @endphp
                            <tr>
                                <td>{{ $appt->specialty->name ?? 'N/A' }}</td>
                                @if ($user->role !== 'doctor')
                                    <td>{{ $appt->doctor->name ?? 'N/A' }}</td>
                                @endif
                                @if ($user->role !== 'patient')
                                    <td>{{ $appt->patient->name ?? 'N/A' }}</td>
                                @endif
                                <td>{{ $appt->scheduled_date }}</td>
                                <td>{{ substr($appt->scheduled_time, 0, 5) }}</td>
                                <td><span class="badge {{ $badgeClass }}">{{ $appt->status }}</span></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    No hay citas próximas programadas.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const ctx = document.getElementById('gfk-appointments-chart');
    if (!ctx || typeof Chart === 'undefined') return;

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Reservadas', 'Confirmadas', 'Atendidas', 'Canceladas'],
            datasets: [{
                label: 'Citas',
                data: [
                    {{ $stats['reserved'] }},
                    {{ $stats['confirmed'] }},
                    {{ $stats['attended'] }},
                    {{ $stats['canceled'] }}
                ],
                backgroundColor: ['#fb6340', '#2dce89', '#11cdef', '#f5365c'],
                borderRadius: 8,
                maxBarThickness: 48
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                x: {
                    ticks: { color: '#ced4da' },
                    grid: { display: false }
                },
                y: {
                    beginAtZero: true,
                    ticks: { color: '#ced4da', precision: 0 },
                    grid: { color: 'rgba(255,255,255,0.08)' }
                }
            }
        }
    });
});
</script>
@endsection