@extends('layouts.panel')

@section('content')
<div class="card shadow">
    <div class="card-header border-0">
        <div class="row align-items-center">
            <div class="col">
                <h3 class="mb-0">
                    {{ auth()->user()->role === 'patient' ? 'Mis Citas' : 'Citas' }}
                </h3>
            </div>
            <div class="col text-right">
                <a href="{{ url('/appointments/calendar') }}" class="btn btn-sm btn-info mr-1">
                    <i class="fas fa-calendar-alt mr-1"></i> Ver Calendario
                </a>
                @if (auth()->user()->role === 'patient' || auth()->user()->role === 'admin')
                    <a href="{{ url('/appointments/create') }}" class="btn btn-sm btn-primary">
                        Nueva Cita
                    </a>
                @endif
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

        <div class="table-responsive">
            <table class="table align-items-center table-flush">
                <thead class="thead-light">
                    <tr>
                        <th scope="col">Especialidad</th>
                        @if (auth()->user()->role !== 'doctor')
                            <th scope="col">Médico</th>
                        @endif
                        @if (auth()->user()->role !== 'patient')
                            <th scope="col">Paciente</th>
                        @endif
                        <th scope="col">Fecha</th>
                        <th scope="col">Hora</th>
                        <th scope="col">Tipo</th>
                        <th scope="col">Estado</th>
                        <th scope="col">Opciones</th>
                        <th scope="col">Cobro</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($appointments as $appointment)
                        @php
                            $paidSale = $appointment->sale && $appointment->sale->status === 'paid'
                                ? $appointment->sale
                                : null;
                        @endphp
                        <tr>
                            <td>{{ $appointment->specialty->name ?? 'N/A' }}</td>
                            @if (auth()->user()->role !== 'doctor')
                                <td>{{ $appointment->doctor->name ?? 'N/A' }}</td>
                            @endif
                            @if (auth()->user()->role !== 'patient')
                                <td>{{ $appointment->patient->name ?? 'N/A' }}</td>
                            @endif
                            <td>{{ $appointment->scheduled_date }}</td>
                            <td>{{ substr($appointment->scheduled_time, 0, 5) }}</td>
                            <td>{{ $appointment->type }}</td>
                            <td>
                                @php
                                    $badgeClass = match ($appointment->status) {
                                        'Confirmada' => 'badge-success',
                                        'Atendida' => 'badge-info',
                                        'Cancelada' => 'badge-danger',
                                        default => 'badge-warning',
                                    };
                                @endphp
                                <span class="badge {{ $badgeClass }}">{{ $appointment->status }}</span>
                            </td>
                            <td>
                                @if ($appointment->status !== 'Cancelada')
                                    @if (in_array(auth()->user()->role, ['admin', 'doctor'], true))
                                        @if ($appointment->status === 'Reservada')
                                            <form action="{{ url('/appointments/' . $appointment->id . '/confirm') }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-success">
                                                    Confirmar
                                                </button>
                                            </form>
                                        @endif

                                        @if ($appointment->status !== 'Atendida')
                                            <form action="{{ url('/appointments/' . $appointment->id . '/attend') }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-info">
                                                    Atendida
                                                </button>
                                            </form>
                                        @endif
                                    @endif

                                    @if (auth()->user()->role === 'admin')
                                        @if ($paidSale)
                                            <span class="badge badge-success">
                                                Pagada (${{ number_format((float) $paidSale->total, 2) }})
                                            </span>
                                        @else
                                            <a href="{{ route('pos.index', ['appointment_id' => $appointment->id]) }}" class="btn btn-sm btn-outline-success">
                                                Cobrar (POS)
                                            </a>
                                        @endif
                                    @endif

                                    @if ($appointment->status !== 'Atendida' || in_array(auth()->user()->role, ['admin', 'doctor'], true))
                                        <a href="{{ url('/appointments/' . $appointment->id . '/edit') }}" class="btn btn-sm btn-primary">
                                            Editar
                                        </a>
                                    @endif

                                    @if ($appointment->status !== 'Atendida')
                                        <form action="{{ url('/appointments/' . $appointment->id . '/cancel') }}" method="POST" class="d-inline" onsubmit="return confirm('¿Seguro que deseas cancelar esta cita?')">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                Cancelar
                                            </button>
                                        </form>
                                    @endif
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                No hay citas registradas por el momento.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection