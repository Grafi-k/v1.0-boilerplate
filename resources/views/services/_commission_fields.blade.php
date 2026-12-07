@php
    $selectedType = old('commission_type', $service->commission_type ?? 'percent');
    $commissionVal = old('commission_value', isset($service) ? number_format((float) $service->commission_value, 2, '.', '') : '0.00');
@endphp

<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label class="form-control-label" for="commission_type">Tipo de comisión para consultora</label>
            <select name="commission_type" id="commission_type" class="form-control @error('commission_type') is-invalid @enderror" required>
                <option value="percent" {{ $selectedType === 'percent' ? 'selected' : '' }}>
                    Porcentaje (%) sobre el cobro
                </option>
                <option value="fixed" {{ $selectedType === 'fixed' ? 'selected' : '' }}>
                    Monto fijo ($) por servicio/unidad
                </option>
            </select>
            @error('commission_type')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group">
            <label class="form-control-label" for="commission_value" id="commission_value_label">
                {{ $selectedType === 'fixed' ? 'Monto fijo de comisión ($)' : 'Porcentaje de comisión (%)' }}
            </label>
            <input
                type="number"
                step="0.01"
                min="0"
                {{ $selectedType === 'percent' ? 'max=100' : '' }}
                name="commission_value"
                id="commission_value"
                class="form-control @error('commission_value') is-invalid @enderror"
                value="{{ $commissionVal }}"
                placeholder="0.00"
                required
            >
            <small class="form-text text-muted" id="commission_value_help">
                {{ $selectedType === 'fixed'
                    ? 'Cantidad en pesos que recibe la consultora por cada unidad cobrada.'
                    : 'Porcentaje (ej. 20 para 20%) calculado sobre el importe de la partida.' }}
            </small>
            @error('commission_value')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const typeSelect = document.getElementById('commission_type');
    const valueInput = document.getElementById('commission_value');
    const valueLabel = document.getElementById('commission_value_label');
    const valueHelp = document.getElementById('commission_value_help');

    if (!typeSelect || !valueInput) return;

    function syncCommissionUi() {
        if (typeSelect.value === 'fixed') {
            valueLabel.textContent = 'Monto fijo de comisión ($)';
            valueInput.removeAttribute('max');
            valueHelp.textContent = 'Cantidad en pesos que recibe la consultora por cada unidad cobrada.';
        } else {
            valueLabel.textContent = 'Porcentaje de comisión (%)';
            valueInput.setAttribute('max', '100');
            valueHelp.textContent = 'Porcentaje (ej. 20 para 20%) calculado sobre el importe de la partida.';
        }
    }

    typeSelect.addEventListener('change', syncCommissionUi);
    syncCommissionUi();
});
</script>