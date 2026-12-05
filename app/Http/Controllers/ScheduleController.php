<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use App\Models\User;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    private array $days = [
        0 => 'Lunes',
        1 => 'Martes',
        2 => 'Miércoles',
        3 => 'Jueves',
        4 => 'Viernes',
        5 => 'Sábado',
        6 => 'Domingo',
    ];

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function edit(Request $request)
    {
        $user = $request->user();
        $doctors = collect();

        if ($user->role === 'admin') {
            $doctors = User::doctors()->orderBy('name')->get();
            $selectedDoctorId = (int) ($request->input('doctor_id') ?? $doctors->first()?->id ?? $user->id);
            $doctor = User::doctors()->findOrFail($selectedDoctorId);
        } else {
            $doctor = $user;
        }

        $schedules = $this->ensureDoctorSchedules($doctor);
        $days = $this->days;

        return view('schedules.edit', compact('doctor', 'doctors', 'schedules', 'days'));
    }

    public function update(Request $request)
    {
        $user = $request->user();

        if ($user->role === 'admin' && $request->filled('doctor_id')) {
            $doctor = User::doctors()->findOrFail((int) $request->input('doctor_id'));
        } else {
            $doctor = $user;
        }

        $validated = $request->validate([
            'active' => ['nullable', 'array'],
            'morning_start' => ['required', 'array'],
            'morning_start.*' => ['required', 'date_format:H:i'],
            'morning_end' => ['required', 'array'],
            'morning_end.*' => ['required', 'date_format:H:i'],
            'afternoon_start' => ['required', 'array'],
            'afternoon_start.*' => ['required', 'date_format:H:i'],
            'afternoon_end' => ['required', 'array'],
            'afternoon_end.*' => ['required', 'date_format:H:i'],
        ]);

        $errors = [];

        foreach ($this->days as $dayIndex => $dayName) {
            $mStart = $validated['morning_start'][$dayIndex] ?? '09:00';
            $mEnd = $validated['morning_end'][$dayIndex] ?? '13:00';
            $aStart = $validated['afternoon_start'][$dayIndex] ?? '15:00';
            $aEnd = $validated['afternoon_end'][$dayIndex] ?? '19:00';

            if ($mStart > $mEnd) {
                $errors["morning_end.$dayIndex"] = "En $dayName, la hora de fin de la mañana debe ser mayor o igual a la de inicio.";
            }

            if ($aStart > $aEnd) {
                $errors["afternoon_end.$dayIndex"] = "En $dayName, la hora de fin de la tarde debe ser mayor o igual a la de inicio.";
            }
        }

        if (!empty($errors)) {
            return back()->withErrors($errors)->withInput();
        }

        $activeDays = array_map('intval', $validated['active'] ?? []);

        foreach ($this->days as $dayIndex => $dayName) {
            Schedule::updateOrCreate(
                [
                    'user_id' => $doctor->id,
                    'day' => $dayIndex,
                ],
                [
                    'active' => in_array($dayIndex, $activeDays, true),
                    'morning_start' => $validated['morning_start'][$dayIndex],
                    'morning_end' => $validated['morning_end'][$dayIndex],
                    'afternoon_start' => $validated['afternoon_start'][$dayIndex],
                    'afternoon_end' => $validated['afternoon_end'][$dayIndex],
                ]
            );
        }

        $notification = 'Los horarios de atención se han actualizado correctamente.';

        return redirect('/schedule?doctor_id=' . $doctor->id)
            ->with(compact('notification'));
    }

    private function ensureDoctorSchedules(User $doctor)
    {
        foreach ($this->days as $dayIndex => $dayName) {
            Schedule::firstOrCreate(
                [
                    'user_id' => $doctor->id,
                    'day' => $dayIndex,
                ],
                [
                    'active' => $dayIndex < 5, // Lunes a viernes activos por defecto
                    'morning_start' => '09:00:00',
                    'morning_end' => '13:00:00',
                    'afternoon_start' => '15:00:00',
                    'afternoon_end' => '19:00:00',
                ]
            );
        }

        return Schedule::where('user_id', $doctor->id)
            ->orderBy('day')
            ->get()
            ->keyBy('day');
    }
}