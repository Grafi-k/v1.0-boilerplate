<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Specialty;
use App\Models\User;
use App\Services\AvailabilityService;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $user = $request->user();

        $query = Appointment::with(['specialty', 'doctor', 'patient', 'sale' ])
            ->latest('scheduled_date')
            ->latest('scheduled_time');

        if ($user->role === 'doctor') {
            $query->where('doctor_id', $user->id);
        } elseif ($user->role === 'patient') {
            $query->where('patient_id', $user->id);
        }

        $appointments = $query->get();

        return view('appointments.index', compact('appointments'));
    }

    public function create(Request $request)
    {
        $specialties = Specialty::orderBy('name')->get();
        $selectedSpecialtyId = old('specialty_id', $request->query('specialty_id'));

        $doctors = $selectedSpecialtyId
            ? Specialty::find($selectedSpecialtyId)?->doctors()->orderBy('users.name')->get() ?? collect()
            : collect();

        $patients = $request->user()->role === 'admin'
            ? User::patients()->orderBy('name')->get()
            : collect();

        return view('appointments.create', compact('specialties', 'doctors', 'selectedSpecialtyId', 'patients'));
    }

    public function store(Request $request, AvailabilityService $availabilityService)
    {
        $user = $request->user();

        $rules = [
            'specialty_id' => ['required', 'exists:specialties,id'],
            'doctor_id' => ['required', 'exists:users,id'],
            'scheduled_date' => ['required', 'date'],
            'scheduled_time' => ['required', 'date_format:H:i'],
            'type' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:500'],
        ];

        if ($user->role === 'admin') {
            $rules['patient_id'] = ['nullable', 'exists:users,id'];
        }

        $validated = $request->validate($rules);

        // Verifica que el médico atienda la especialidad elegida
        $doctor = User::doctors()->findOrFail($validated['doctor_id']);
        if (!$doctor->specialties()->where('specialties.id', $validated['specialty_id'])->exists()) {
            return back()
                ->withErrors(['doctor_id' => 'El especialista seleccionado no atiende esa especialidad.'])
                ->withInput();
        }

        // Verifica disponibilidad real según su horario semanal y citas ocupadas
        $availableSlots = $availabilityService->getAvailableSlots($doctor->id, $validated['scheduled_date']);
        if (!in_array($validated['scheduled_time'], $availableSlots, true)) {
            return back()
                ->withErrors(['scheduled_time' => 'El horario seleccionado ya no está disponible para este especialista.'])
                ->withInput();
        }

        $patientId = ($user->role === 'admin' && !empty($validated['patient_id']))
            ? $validated['patient_id']
            : $user->id;

        Appointment::create([
            'specialty_id' => $validated['specialty_id'],
            'doctor_id' => $doctor->id,
            'patient_id' => $patientId,
            'scheduled_date' => $validated['scheduled_date'],
            'scheduled_time' => $validated['scheduled_time'],
            'type' => $validated['type'],
            'description' => $validated['description'] ?? null,
            'status' => 'Reservada',
        ]);

        $notification = 'La cita se ha registrado correctamente.';
        return redirect('/appointments')->with(compact('notification'));
    }

    public function edit(Request $request, Appointment $appointment)
    {
        $this->authorizeAppointmentAccess($request->user(), $appointment);

        $specialties = Specialty::orderBy('name')->get();
        $doctors = User::doctors()->orderBy('name')->get();

        return view('appointments.edit', compact('appointment', 'specialties', 'doctors'));
    }

    public function update(Request $request, Appointment $appointment)
    {
        $user = $request->user();
        $this->authorizeAppointmentAccess($user, $appointment);

        $rules = [
            'specialty_id' => ['required', 'exists:specialties,id'],
            'doctor_id' => ['required', 'exists:users,id'],
            'scheduled_date' => ['required', 'date', 'after_or_equal:today'],
            'scheduled_time' => ['required', 'date_format:H:i'],
            'type' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:500'],
        ];

        if (in_array($user->role, ['admin', 'doctor'], true)) {
            $rules['status'] = ['nullable', 'in:Reservada,Confirmada,Atendida'];
        }

        $validated = $request->validate($rules);

        $exists = Appointment::where('doctor_id', $validated['doctor_id'])
            ->where('scheduled_date', $validated['scheduled_date'])
            ->where('scheduled_time', $validated['scheduled_time'])
            ->where('status', '!=', 'Cancelada')
            ->where('id', '!=', $appointment->id)
            ->exists();

        if ($exists) {
            return back()
                ->withErrors(['scheduled_time' => 'Ese horario ya está ocupado con este médico.'])
                ->withInput();
        }

        $data = [
            'specialty_id' => $validated['specialty_id'],
            'doctor_id' => $validated['doctor_id'],
            'scheduled_date' => $validated['scheduled_date'],
            'scheduled_time' => $validated['scheduled_time'],
            'type' => $validated['type'],
            'description' => $validated['description'] ?? null,
        ];

        if (in_array($user->role, ['admin', 'doctor'], true) && !empty($validated['status'])) {
            $data['status'] = $validated['status'];
        }

        $appointment->update($data);

        $notification = 'La cita se ha actualizado correctamente.';
        return redirect('/appointments')->with(compact('notification'));
    }

    public function confirm(Request $request, Appointment $appointment)
    {
        $this->authorizeStaffAction($request->user(), $appointment);

        if ($appointment->status !== 'Reservada') {
            return redirect('/appointments')
                ->withErrors(['status' => 'Solo se pueden confirmar citas en estado Reservada.']);
        }

        $appointment->update(['status' => 'Confirmada']);

        $notification = 'La cita se ha confirmado correctamente.';
        return redirect('/appointments')->with(compact('notification'));
    }

    public function attend(Request $request, Appointment $appointment)
    {
        $this->authorizeStaffAction($request->user(), $appointment);

        if (!in_array($appointment->status, ['Reservada', 'Confirmada'], true)) {
            return redirect('/appointments')
                ->withErrors(['status' => 'Esta cita no se puede marcar como atendida.']);
        }

        $appointment->update(['status' => 'Atendida']);

        $notification = 'La cita se ha marcado como atendida.';
        return redirect('/appointments')->with(compact('notification'));
    }

    public function cancel(Request $request, Appointment $appointment)
    {
        $this->authorizeAppointmentAccess($request->user(), $appointment);

        $appointment->update(['status' => 'Cancelada']);

        $notification = 'La cita se ha cancelado correctamente.';
        return redirect('/appointments')->with(compact('notification'));
    }

    public function calendar()
    {
        return view('appointments.calendar');
    }

    public function events(Request $request)
    {
        $user = $request->user();

        $query = Appointment::with(['specialty', 'doctor', 'patient'])
            ->where('status', '!=', 'Cancelada');

        if ($user->role === 'doctor') {
            $query->where('doctor_id', $user->id);
        } elseif ($user->role === 'patient') {
            $query->where('patient_id', $user->id);
        }

        $events = $query->get()->map(function (Appointment $appointment) {
            $start = $appointment->scheduled_date . 'T' . substr($appointment->scheduled_time, 0, 8);

            $color = match ($appointment->status) {
                'Confirmada' => '#2dce89',
                'Atendida' => '#11cdef',
                default => '#fb6340',
            };

            return [
                'id' => $appointment->id,
                'title' => ($appointment->specialty->name ?? 'Cita') . ' — ' . ($appointment->doctor->name ?? ''),
                'start' => $start,
                'color' => $color,
            ];
        });

        return response()->json($events);
    }

    public function availability(Request $request, AvailabilityService $availabilityService)
    {
        $validated = $request->validate([
            'doctor_id' => ['required', 'integer', 'exists:users,id'],
            'date' => ['required', 'date'],
        ]);

        $slots = $availabilityService->getAvailableSlots(
            (int) $validated['doctor_id'],
            $validated['date']
        );

        return response()->json([
            'doctor_id' => (int) $validated['doctor_id'],
            'date' => $validated['date'],
            'slots' => $slots,
        ]);
    }

    public function doctorsBySpecialty(Specialty $specialty)
    {
        $doctors = $specialty->doctors()
            ->select('users.id', 'users.name')
            ->orderBy('users.name')
            ->get();

        return response()->json($doctors);
    }

    

    private function authorizeAppointmentAccess($user, Appointment $appointment): void
    {
        if ($user->role !== 'admin' && !in_array((int) $user->id, [(int) $appointment->doctor_id, (int) $appointment->patient_id], true)) {
            abort(403);
        }
    }

    private function authorizeStaffAction($user, Appointment $appointment): void
    {
        if ($user->role === 'admin') {
            return;
        }

        if ($user->role === 'doctor' && (int) $appointment->doctor_id === (int) $user->id) {
            return;
        }

        abort(403);
    }
}