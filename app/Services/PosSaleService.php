<?php

namespace App\Services;

use App\Models\Appointment;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Specialty;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PosSaleService
{
    public function createFromAppointment(Appointment $appointment, array $paymentData): Sale
    {
        $appointment->loadMissing(['specialty', 'doctor', 'patient']);

        if (!$appointment->specialty) {
            throw ValidationException::withMessages([
                'appointment_id' => 'La cita no tiene un servicio o combinación asociado.',
            ]);
        }

        return $this->createDirectSale([
            'appointment_id' => $appointment->id,
            'patient_id' => $appointment->patient_id,
            'payment_method' => $paymentData['payment_method'] ?? 'cash',
            'notes' => $paymentData['notes'] ?? "Cobro de cita #{$appointment->id}",
            'items' => [
                [
                    'specialty_id' => $appointment->specialty_id,
                    'doctor_id' => $appointment->doctor_id,
                    'quantity' => 1,
                ],
            ],
        ], $appointment);
    }

    public function createDirectSale(array $data, ?Appointment $linkedAppointment = null): Sale
    {
        return DB::transaction(function () use ($data, $linkedAppointment) {
            $rawItems = $data['items'] ?? [];
            if (empty($rawItems)) {
                throw ValidationException::withMessages([
                    'items' => 'Debes agregar al menos un servicio o combinación al cobro.',
                ]);
            }

            $specialtyIds = collect($rawItems)->pluck('specialty_id')->filter()->unique()->values();
            $specialties = Specialty::whereIn('id', $specialtyIds)->get()->keyBy('id');

            $subtotal = 0.0;
            $totalCommission = 0.0;
            $preparedItems = [];

            foreach ($rawItems as $row) {
                $specialty = $specialties->get((int) ($row['specialty_id'] ?? 0));
                if (!$specialty) {
                    continue;
                }

                $quantity = max(1, (int) ($row['quantity'] ?? 1));
                $unitPrice = isset($row['unit_price']) && $row['unit_price'] !== null
                    ? (float) $row['unit_price']
                    : (float) ($specialty->price ?? 0);

                $lineTotal = round($unitPrice * $quantity, 2);

                $unitCommission = method_exists($specialty, 'calculateCommission')
                    ? (float) $specialty->calculateCommission($unitPrice)
                    : $this->fallbackCommission($specialty, $unitPrice);

                $lineCommission = round($unitCommission * $quantity, 2);

                $subtotal += $lineTotal;
                $totalCommission += $lineCommission;

                $preparedItems[] = [
                    'specialty_id' => $specialty->id,
                    'doctor_id' => !empty($row['doctor_id']) ? (int) $row['doctor_id'] : null,
                    'service_name' => $specialty->name,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'line_total' => $lineTotal,
                    'commission_type' => $specialty->commission_type,
                    'commission_value' => $specialty->commission_value,
                    'commission_amount' => $lineCommission,
                ];
            }

            if (empty($preparedItems)) {
                throw ValidationException::withMessages([
                    'items' => 'No se encontraron servicios válidos para registrar la venta.',
                ]);
            }

            $subtotal = round($subtotal, 2);
            $totalCommission = round($totalCommission, 2);

            $sale = Sale::create([
                'appointment_id' => $linkedAppointment?->id ?? ($data['appointment_id'] ?? null),
                'patient_id' => $data['patient_id'] ?? null,
                'cashier_id' => auth()->id(),
                'payment_method' => $data['payment_method'] ?? 'cash',
                'status' => 'paid',
                'subtotal' => $subtotal,
                'total' => $subtotal,
                'total_commission' => $totalCommission,
                'notes' => $data['notes'] ?? null,
                'paid_at' => now(),
            ]);

            foreach ($preparedItems as $itemData) {
                $sale->items()->create($itemData);
            }

            if ($linkedAppointment && $linkedAppointment->status !== 'Atendida') {
                $linkedAppointment->update(['status' => 'Atendida']);
            }

            return $sale->load(['items.specialty', 'items.doctor', 'patient', 'appointment']);
        });
    }

    public function getCommissionReport(?string $fromDate = null, ?string $toDate = null, ?int $doctorId = null): array
    {
        $query = SaleItem::query()
            ->with(['sale', 'specialty', 'doctor'])
            ->whereHas('sale', function ($q) use ($fromDate, $toDate) {
                $q->where('status', 'paid');
                if ($fromDate) {
                    $q->whereDate('paid_at', '>=', $fromDate);
                }
                if ($toDate) {
                    $q->whereDate('paid_at', '<=', $toDate);
                }
            });

        if ($doctorId) {
            $query->where('doctor_id', $doctorId);
        }

        $items = $query->latest()->get();

        $byTherapist = $items->groupBy('doctor_id')->map(function ($group) {
            $doctor = $group->first()?->doctor;

            return [
                'doctor_id' => $doctor?->id,
                'doctor_name' => $doctor?->name ?? 'Sin consultora asignada',
                'services_count' => (int) $group->sum('quantity'),
                'sales_total' => round((float) $group->sum('line_total'), 2),
                'commission_total' => round((float) $group->sum('commission_amount'), 2),
            ];
        })->values();

        return [
            'items' => $items,
            'by_therapist' => $byTherapist,
            'grand_sales' => round((float) $items->sum('line_total'), 2),
            'grand_commission' => round((float) $items->sum('commission_amount'), 2),
        ];
    }

    protected function fallbackCommission(Specialty $specialty, float $unitPrice): float
    {
        if (!$specialty->commission_type || $specialty->commission_value === null) {
            return 0.0;
        }

        if ($specialty->commission_type === 'percent') {
            return round($unitPrice * ((float) $specialty->commission_value / 100), 2);
        }

        if ($specialty->commission_type === 'fixed') {
            return round((float) $specialty->commission_value, 2);
        }

        return 0.0;
    }
}