<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Specialty;
use App\Models\User;
use App\Services\AvailabilityService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LandingBookingController extends Controller
{
    public function store(Request $request, AvailabilityService $availabilityService)
    {
        $validated = $request->validate([
            'specialty_id' => ['required', 'integer', 'exists:specialties,id'],
            'doctor_id' => ['required', 'integer', 'exists:users,id'],
            'scheduled_date' => ['required', 'date', 'after_or_equal:today'],
            'scheduled_time' => ['required', 'string', 'max:20'],
            'client_name' => ['required', 'string', 'max:120'],
            'client_email' => ['required', 'email', 'max:150'],
            'client_phone' => ['required', 'string', 'max:30'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        $service = Specialty::findOrFail($validated['specialty_id']);
        $therapist = User::doctors()->findOrFail($validated['doctor_id']);

        // Verifica que la consultora atienda el servicio elegido
        $teachesService = $service->doctors()->where('users.id', $therapist->id)->exists();
        if (! $teachesService) {
            throw ValidationException::withMessages([
                'doctor_id' => 'La consultora seleccionada no atiende este servicio.',
            ]);
        }

        // Revalida disponibilidad real en servidor con AvailabilityService
        $availableSlots = collect($availabilityService->getAvailableSlots($therapist, $validated['scheduled_date']))
            ->map(fn ($slot) => trim((string) $slot));

        $requestedTime = trim((string) $validated['scheduled_time']);
        if (! $availableSlots->contains($requestedTime)) {
            throw ValidationException::withMessages([
                'scheduled_time' => 'El horario elegido ya no está disponible. Selecciona otro bloque.',
            ]);
        }

        $appointment = DB::transaction(function () use ($validated, $service, $therapist, $requestedTime) {
            $patient = User::firstOrCreate(
                ['email' => Str::lower(trim($validated['client_email']))],
                [
                    'name' => trim($validated['client_name']),
                    'phone' => trim($validated['client_phone']),
                    'password' => Hash::make(Str::random(24)),
                    'role' => 'patient',
                ]
            );

            // Actualiza teléfono o nombre si el cliente ya existía sin teléfono
            $updates = [];
            if (empty($patient->phone) && ! empty($validated['client_phone'])) {
                $updates['phone'] = trim($validated['client_phone']);
            }
            if (empty($patient->name) && ! empty($validated['client_name'])) {
                $updates['name'] = trim($validated['client_name']);
            }
            if (! empty($updates)) {
                $patient->update($updates);
            }

            return Appointment::create([
                'specialty_id' => $service->id,
                'doctor_id' => $therapist->id,
                'patient_id' => $patient->id,
                'scheduled_date' => $validated['scheduled_date'],
                'scheduled_time' => $requestedTime,
                'type' => $service->is_combo ? 'Combinación' : 'Individual',
                'description' => $validated['description'] ?? 'Reserva desde landing page',
                'status' => 'Reservada',
            ]);
        });

        return redirect()
            ->route('home.landing')
            ->with('booking_success', "Cita #{$appointment->id} registrada en estado Reservada para el {$appointment->scheduled_date} a las {$appointment->scheduled_time}.");
    }
}