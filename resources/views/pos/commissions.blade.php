@extends('layouts.panel')

@section('content')
<div class="card shadow">
    <div class="card-header border-0 d-flex justify-content-between align-items-center">
        <h3 class="mb-0">Reporte de Ventas y Comisiones</h3>
        <a href="{{ route('pos.index') }}" class="btn btn-sm btn-primary">
            Ir a Caja / POS
        </a>
    </div>

    <div class="card-body">
        {{-- Filtros de fecha y consultora --}}
        <form action="{{ route('pos.commissions') }}" method="GET" class="row mb-4">
            <div class="col-md-3">
                <div class="form-group mb-2">
                    <label class="form-control-label" for="from_date">Desde</label>
                    <input type="date" id="from_date" name="from_date" class="form-control"
                           value="{{ $fromDate }}">
                </div>
            </div>

            <div class="col-md-3">
                <div class="form-group mb-2">
                    <label class="form-control-label" for="to_date">Hasta</label>
                    <input type="date" id="to_date" name="to_date" class="form-control"
                           value="{{ $toDate }}">
                </div>
            </div>

            <div class="col-md-4">
                <div class="form-group mb-2">
                    <label class="form-control-label" for="doctor_id">Consultora / Terapeuta</label>
                    <select id="doctor_id" name="doctor_id" class="form-control">
                        <option value="">Todas las consultoras</option>
                        @foreach ($therapists as $therapist)
                            <option value="{{ $therapist->id }}"
                                {{ (int) $doctorId === (int) $therapist->id ? 'selected' : '' }}>
                                {{ $therapist->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="col-md-2 d-flex align-items-end">
                <div class="form-group mb-2 w-100">
                    <button type="submit" class="btn btn-outline-primary btn-block">Filtrar</button>
                </div>
            </div>
        </form>

        {{-- Resumen de totales --}}
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card bg-gradient-default text-white">
                    <div class="card-body py-3">
                        <small class="text-uppercase">Total de ventas cobradas</small>
                        <h2 class="text-white mb-0 mt-1">
                            ${{ number_format((float) ($report['grand_sales'] ?? 0), 2) }}
                        </h2>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card bg-gradient-success text-white">
                    <div class="card-body py-3">
                        <small class="text-uppercase">Total de comisiones generadas</small>
                        <h2 class="text-white mb-0 mt-1">
                            ${{ number_format((float) ($report['grand_commission'] ?? 0), 2) }}
                        </h2>
                    </div>
                </div>
            </div>
        </div>

        {{-- Resumen por consultora --}}
        <h4 class="mb-3">Resumen por consultora</h4>
        <div class="table-responsive mb-4">
            <table class="table align-items-center table-flush">
                <thead class="thead-light">
                    <tr>
                        <th>Consultora</th>
                        <th>Servicios</th>
                        <th>Monto vendido</th>
                        <th>Comisión</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($report['by_therapist'] ?? [] as $row)
                        <tr>
                            <td>{{ $row['doctor_name'] }}</td>
                            <td>{{ $row['services_count'] }}</td>
                            <td>${{ number_format((float) $row['sales_total'], 2) }}</td>
                            <td class="font-weight-bold text-success">
                                ${{ number_format((float) $row['commission_total'], 2) }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-3">
                                No hay ventas pagadas en el rango seleccionado.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Detalle por ítem --}}
        <h4 class="mb-3">Detalle de servicios / ventas</h4>
        <div class="table-responsive">
            <table class="table align-items-center table-flush">
                <thead class="thead-light">
                    <tr>
                        <th>Fecha</th>
                        <th>Servicio / Combo</th>
                        <th>Consultora</th>
                        <th>Cant.</th>
                        <th>Total línea</th>
                        <th>Comisión</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($report['items'] ?? [] as $item)
                        <tr>
                            <td>{{ optional($item->sale?->paid_at)->format('d/m/Y H:i') ?? '—' }}</td>
                            <td>{{ $item->service_name ?? $item->specialty?->name ?? '—' }}</td>
                            <td>{{ $item->doctor?->name ?? 'Sin asignar' }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td>${{ number_format((float) $item->line_total, 2) }}</td>
                            <td>${{ number_format((float) $item->commission_amount, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-3">
                                Sin registros detallados para mostrar.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection