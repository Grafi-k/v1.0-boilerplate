<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Specialty;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $user = $request->user();
        $today = Carbon::today()->toDateString();

        $baseQuery = Appointment::with(['specialty', 'doctor', 'patient']);

        if ($user->role === 'doctor') {
            $baseQuery->where('doctor_id', $user->id);
        } elseif ($user->role === 'patient') {
            $baseQuery->where('patient_id', $user->id);
        }

        $stats = [
            'today' => (clone $baseQuery)->where('status', '!=', 'Cancelada')->whereDate('scheduled_date', $today)->count(),
            'reserved' => (clone $baseQuery)->where('status', 'Reservada')->count(),
            'confirmed' => (clone $baseQuery)->where('status', 'Confirmada')->count(),
            'attended' => (clone $baseQuery)->where('status', 'Atendida')->count(),
            'canceled' => (clone $baseQuery)->where('status', 'Cancelada')->count(),
            'doctors' => User::doctors()->count(),
            'patients' => User::patients()->count(),
        ];

        $upcomingAppointments = (clone $baseQuery)
            ->where('status', '!=', 'Cancelada')
            ->whereDate('scheduled_date', '>=', $today)
            ->orderBy('scheduled_date')
            ->orderBy('scheduled_time')
            ->limit(6)
            ->get();

        // Top especialidades con conteo real de citas activas
        $totalNonCanceled = max(1, $stats['reserved'] + $stats['confirmed'] + $stats['attended']);
        $specialtiesBreakdown = Specialty::withCount(['appointments' => function ($q) use ($user) {
            $q->where('status', '!=', 'Cancelada');
            if ($user->role === 'doctor') {
                $q->where('doctor_id', $user->id);
            } elseif ($user->role === 'patient') {
                $q->where('patient_id', $user->id);
            }
        }])
            ->orderByDesc('appointments_count')
            ->limit(5)
            ->get()
            ->map(function ($specialty) use ($totalNonCanceled) {
                $specialty->percentage = (int) round(($specialty->appointments_count / $totalNonCanceled) * 100);
                return $specialty;
            });

        return view('home', compact('user', 'stats', 'upcomingAppointments', 'specialtiesBreakdown', 'today'));
    }
}