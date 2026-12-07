@extends('layouts.panel')

@section('content')
<div class="header bg-gradient-primary pb-7 pt-5 pt-md-7">
    <div class="container-fluid">
        <div class="header-body">
            <div class="row align-items-center py-2">
                <div class="col-lg-6 col-7">
                    <h6 class="h2 text-white d-inline-block mb-0">Punto de Venta (POS)</h6>
                    <p class="text-white-50 mb-0">Cobra citas agendadas o registra servicios de mostrador y comisiones.</p>
                </div>
                <div class="col-lg-6 col-5 text-right">
                    <a href="{{ route('pos.commissions') }}" class="btn btn-sm btn-neutral">
                        <i class="fas fa-percentage mr-1"></i> Corte y Comisiones
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid mt--6">
    @if (session('status'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <span class="alert-icon"><i class="ni ni-like-2"></i></span>
            <span class="alert-text">{{ session('status') }}</span>
            <button type="button" class="close" data-dismiss="alert" aria-label="Cerrar">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Revisa los datos del cobro:</strong>
            <ul class="mb-0 mt-1 pl-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="close" data-dismiss="alert" aria-label="Cerrar">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="row">
        {{-- Columna izquierda: Formulario de Cobro / POS --}}
        <div class="col-xl-8 mb-4">
            <div class="card shadow">
                <div class="card-header border-0 d-flex justify-content-between align-items-center">
                    <h3 class="mb-0">Nueva Venta / Cobro</h3>
                    <button type="button" id="btn-add-item" class="btn btn-sm btn-outline-primary">
                        <i class="fas fa-plus mr-1"></i> Agregar servicio/combo
                    </button>
                </div>

                <form action="{{ route('pos.sales.store') }}" method="POST" id="pos-sale-form">
                    @csrf
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-control-label" for="appointment_select">
                                        Vincular cita pendiente (opcional)
                                    </label>
                                    <select name="appointment_id" id="appointment_select" class="form-control">
                                        <option value="">-- Venta directa de mostrador --</option>
                                        @foreach ($pendingAppointments as $appt)
                                            @php
                                                $apptPrice = (float) ($appt->specialty->price ?? 0);
                                            @endphp
                                            <option
                                                value="{{ $appt->id }}"
                                                data-patient-id="{{ $appt->patient_id }}"
                                                data-specialty-id="{{ $appt->specialty_id }}"
                                                data-therapist-id="{{ $appt->doctor_id }}"
                                                data-price="{{ number_format($apptPrice, 2, '.', '') }}"
                                                {{ (string) old('appointment_id', $selectedAppointmentId) === (string) $appt->id ? 'selected' : '' }}
                                            >
                                                #{{ $appt->id }} · {{ $appt->scheduled_date }} {{ substr((string) $appt->scheduled_time, 0, 5) }}
                                                — {{ $appt->patient->name ?? 'Cliente' }}
                                                ({{ $appt->specialty->name ?? 'Servicio' }})
                                            </option>
                                        @endforeach
                                    </select>
                                    <small class="form-text text-muted">
                                        Al elegir una cita, se precargan cliente, servicio y consultora, y la cita pasa a <strong>Atendida</strong>.
                                    </small>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-control-label" for="patient_select">Cliente</label>
                                    <select name="patient_id" id="patient_select" class="form-control">
                                        <option value="">Público general / Sin registrar</option>
                                        @foreach ($patients as $patient)
                                            <option value="{{ $patient->id }}" {{ (string) old('patient_id') === (string) $patient->id ? 'selected' : '' }}>
                                                {{ $patient->name }} @if($patient->phone) ({{ $patient->phone }}) @endif
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <hr class="my-3">
                        <h6 class="heading-small text-muted mb-3">Servicios o combinaciones a cobrar</h6>

                        <div class="table-responsive">
                            <table class="table align-items-center" id="pos-items-table">
                                <thead class="thead-light">
                                    <tr>
                                        <th style="min-width: 210px;">Servicio / Combo</th>
                                        <th style="min-width: 170px;">Consultora</th>
                                        <th style="width: 90px;">Cant.</th>
                                        <th style="width: 130px;">Precio ($)</th>
                                        <th style="width: 120px;">Importe</th>
                                        <th style="width: 50px;"></th>
                                    </tr>
                                </thead>
                                <tbody id="pos-items-tbody">
                                    @php
                                        $oldItems = old('items', [
                                            ['specialty_id' => '', 'therapist_id' => '', 'quantity' => 1, 'unit_price' => '']
                                        ]);
                                    @endphp

                                    @foreach ($oldItems as $idx => $item)
                                        <tr class="pos-item-row">
                                            <td>
                                                <select name="items[{{ $idx }}][specialty_id]" class="form-control form-control-sm item-service" required>
                                                    <option value="">Seleccionar...</option>
                                                    @foreach ($services as $srv)
                                                        <option
                                                            value="{{ $srv->id }}"
                                                            data-price="{{ number_format((float) ($srv->price ?? 0), 2, '.', '') }}"
                                                            {{ (string) ($item['specialty_id'] ?? '') === (string) $srv->id ? 'selected' : '' }}
                                                        >
                                                            {{ $srv->is_combo ? '[Combo] ' : '' }}{{ $srv->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </td>
                                            <td>
                                                <select name="items[{{ $idx }}][therapist_id]" class="form-control form-control-sm item-therapist" required>
                                                    <option value="">Seleccionar...</option>
                                                    @foreach ($therapists as $th)
                                                        <option
                                                            value="{{ $th->id }}"
                                                            {{ (string) ($item['therapist_id'] ?? '') === (string) $th->id ? 'selected' : '' }}
                                                        >
                                                            {{ $th->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </td>
                                            <td>
                                                <input
                                                    type="number"
                                                    name="items[{{ $idx }}][quantity]"
                                                    class="form-control form-control-sm item-qty"
                                                    min="1"
                                                    max="50"
                                                    value="{{ $item['quantity'] ?? 1 }}"
                                                    required
                                                >
                                            </td>
                                            <td>
                                                <input
                                                    type="number"
                                                    step="0.01"
                                                    min="0"
                                                    name="items[{{ $idx }}][unit_price]"
                                                    class="form-control form-control-sm item-price"
                                                    value="{{ $item['unit_price'] ?? '' }}"
                                                    placeholder="0.00"
                                                    required
                                                >
                                            </td>
                                            <td class="align-middle font-weight-bold item-line-total">$0.00</td>
                                            <td class="align-middle text-right">
                                                <button type="button" class="btn btn-sm btn-link text-danger btn-remove-item" title="Quitar">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="row mt-4">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-control-label" for="payment_method">Método de pago</label>
                                    <select name="payment_method" id="payment_method" class="form-control" required>
                                        <option value="cash" {{ old('payment_method', 'cash') === 'cash' ? 'selected' : '' }}>Efectivo</option>
                                        <option value="card" {{ old('payment_method') === 'card' ? 'selected' : '' }}>Tarjeta</option>
                                        <option value="transfer" {{ old('payment_method') === 'transfer' ? 'selected' : '' }}>Transferencia</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-control-label" for="discount_input">Descuento ($)</label>
                                    <input
                                        type="number"
                                        step="0.01"
                                        min="0"
                                        name="discount"
                                        id="discount_input"
                                        class="form-control"
                                        value="{{ old('discount', '0.00') }}"
                                    >
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="card bg-secondary border-0 mb-0">
                                    <div class="card-body py-3">
                                        <div class="d-flex justify-content-between text-sm mb-1">
                                            <span>Subtotal:</span>
                                            <strong id="pos-subtotal">$0.00</strong>
                                        </div>
                                        <div class="d-flex justify-content-between text-sm mb-2">
                                            <span>Descuento:</span>
                                            <span id="pos-discount">-$0.00</span>
                                        </div>
                                        <div class="d-flex justify-content-between border-top pt-2">
                                            <span class="h5 mb-0">Total a cobrar:</span>
                                            <span class="h4 mb-0 text-primary" id="pos-total">$0.00</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group mt-2">
                            <label class="form-control-label" for="notes">Notas del cobro (opcional)</label>
                            <input type="text" name="notes" id="notes" class="form-control" value="{{ old('notes') }}" placeholder="Ej. Cabina 1, propina aparte, referencia de transferencia...">
                        </div>
                    </div>

                    <div class="card-footer d-flex justify-content-end">
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-cash-register mr-1"></i> Registrar cobro
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Columna derecha: Últimos cobros registrados --}}
        <div class="col-xl-4 mb-4">
            <div class="card shadow">
                <div class="card-header border-0">
                    <h3 class="mb-0">Cobros recientes</h3>
                </div>
                <div class="list-group list-group-flush">
                    @forelse ($recentSales as $sale)
                        @php
                            $methodLabels = [
                                'cash' => 'Efectivo',
                                'card' => 'Tarjeta',
                                'transfer' => 'Transferencia',
                            ];
                        @endphp
                        <div class="list-group-item">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <strong>Ticket #{{ $sale->id }}</strong>
                                    <span class="badge badge-pill badge-info ml-1">
                                        {{ $methodLabels[$sale->payment_method] ?? $sale->payment_method }}
                                    </span>
                                    <div class="text-sm text-muted">
                                        {{ $sale->patient->name ?? 'Público general' }}
                                        · {{ optional($sale->paid_at)->format('d/m H:i') }}
                                    </div>
                                </div>
                                <div class="text-right font-weight-bold text-success">
                                    ${{ number_format((float) $sale->total, 2) }}
                                </div>
                            </div>
                            @if ($sale->items->isNotEmpty())
                                <div class="mt-2 text-xs text-muted">
                                    @foreach ($sale->items as $saleItem)
                                        <div>
                                            • {{ $saleItem->service_name }} ({{ $saleItem->therapist->name ?? 'Consultora' }})
                                            — Com.: ${{ number_format((float) $saleItem->commission_amount, 2) }}
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    @empty
                        <div class="list-group-item text-muted text-sm">
                            Aún no hay cobros registrados hoy.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const tbody = document.getElementById('pos-items-tbody');
    const addBtn = document.getElementById('btn-add-item');
    const appointmentSelect = document.getElementById('appointment_select');
    const patientSelect = document.getElementById('patient_select');
    const discountInput = document.getElementById('discount_input');

    const money = (num) => '$' + (Number(num) || 0).toLocaleString('es-MX', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    });

    function reindexRows() {
        const rows = tbody.querySelectorAll('.pos-item-row');
        rows.forEach((row, index) => {
            row.querySelector('.item-service').name = `items[${index}][specialty_id]`;
            row.querySelector('.item-therapist').name = `items[${index}][therapist_id]`;
            row.querySelector('.item-qty').name = `items[${index}][quantity]`;
            row.querySelector('.item-price').name = `items[${index}][unit_price]`;
        });
    }

    function recalculateTotals() {
        let subtotal = 0;

        tbody.querySelectorAll('.pos-item-row').forEach((row) => {
            const qty = Math.max(1, parseFloat(row.querySelector('.item-qty').value) || 1);
            const price = Math.max(0, parseFloat(row.querySelector('.item-price').value) || 0);
            const lineTotal = qty * price;
            subtotal += lineTotal;
            row.querySelector('.item-line-total').textContent = money(lineTotal);
        });

        const rawDiscount = Math.max(0, parseFloat(discountInput.value) || 0);
        const appliedDiscount = Math.min(subtotal, rawDiscount);
        const total = Math.max(0, subtotal - appliedDiscount);

        document.getElementById('pos-subtotal').textContent = money(subtotal);
        document.getElementById('pos-discount').textContent = '-' + money(appliedDiscount);
        document.getElementById('pos-total').textContent = money(total);
    }

    function bindRowEvents(row) {
        const serviceSelect = row.querySelector('.item-service');
        const priceInput = row.querySelector('.item-price');
        const qtyInput = row.querySelector('.item-qty');
        const removeBtn = row.querySelector('.btn-remove-item');

        serviceSelect.addEventListener('change', function () {
            const selected = this.options[this.selectedIndex];
            const defaultPrice = selected ? selected.getAttribute('data-price') : '';
            if (defaultPrice !== null && defaultPrice !== '') {
                priceInput.value = defaultPrice;
            }
            recalculateTotals();
        });

        priceInput.addEventListener('input', recalculateTotals);
        qtyInput.addEventListener('input', recalculateTotals);

        removeBtn.addEventListener('click', function () {
            if (tbody.querySelectorAll('.pos-item-row').length > 1) {
                row.remove();
                reindexRows();
                recalculateTotals();
            }
        });
    }

    addBtn.addEventListener('click', function () {
        const firstRow = tbody.querySelector('.pos-item-row');
        const clone = firstRow.cloneNode(true);

        clone.querySelector('.item-service').value = '';
        clone.querySelector('.item-therapist').value = '';
        clone.querySelector('.item-qty').value = 1;
        clone.querySelector('.item-price').value = '';
        clone.querySelector('.item-line-total').textContent = '$0.00';

        tbody.appendChild(clone);
        reindexRows();
        bindRowEvents(clone);
        recalculateTotals();
    });

    appointmentSelect.addEventListener('change', function () {
        const opt = this.options[this.selectedIndex];
        if (!opt || !opt.value) {
            return;
        }

        const patientId = opt.getAttribute('data-patient-id');
        const specialtyId = opt.getAttribute('data-specialty-id');
        const therapistId = opt.getAttribute('data-therapist-id');
        const price = opt.getAttribute('data-price');

        if (patientId && patientSelect) {
            patientSelect.value = patientId;
        }

        const firstRow = tbody.querySelector('.pos-item-row');
        if (firstRow) {
            if (specialtyId) firstRow.querySelector('.item-service').value = specialtyId;
            if (therapistId) firstRow.querySelector('.item-therapist').value = therapistId;
            firstRow.querySelector('.item-qty').value = 1;
            if (price !== null) firstRow.querySelector('.item-price').value = price;
        }

        recalculateTotals();
    });

    discountInput.addEventListener('input', recalculateTotals);

    tbody.querySelectorAll('.pos-item-row').forEach(bindRowEvents);

    if (appointmentSelect.value) {
        appointmentSelect.dispatchEvent(new Event('change'));
    } else {
        recalculateTotals();
    }
});
</script>
@endsection