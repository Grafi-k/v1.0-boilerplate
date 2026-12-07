<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Sale;
use App\Models\Specialty;
use App\Models\User;
use App\Services\PosSaleService;
use Illuminate\Http\Request;

class PosController extends Controller
{
    public function __construct(protected PosSaleService $posSaleService)
    {
    }

    public function index(Request $request)
    {
        $services = Specialty::with(['doctors', 'comboServices'])
            ->orderBy('is_combo')
            ->orderBy('name')
            ->get();

        $therapists = User::doctors()->orderBy('name')->get();
        $patients = User::patients()->orderBy('name')->get();

        $appointment = null;
        if ($request->filled('appointment_id')) {
            $appointment = Appointment::with(['specialty', 'doctor', 'patient'])
                ->find($request->integer('appointment_id'));
        }

        $selectedAppointmentId = $request->integer('appointment_id') ?: ($appointment?->id);

        $pendingAppointments = Appointment::with(['specialty', 'doctor', 'patient'])
            ->whereIn('status', ['Reservada', 'Confirmada', 'Atendida'])
            ->orderBy('scheduled_date')
            ->orderBy('scheduled_time')
            ->get();

        $recentSales = Sale::with(['items.doctor', 'patient'])
            ->latest('paid_at')
            ->limit(15)
            ->get();

        return view('pos.index', compact(
            'services',
            'therapists',
            'patients',
            'appointment',
            'selectedAppointmentId',
            'pendingAppointments',
            'recentSales'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'appointment_id' => ['nullable', 'integer', 'exists:appointments,id'],
            'patient_id' => ['nullable', 'integer', 'exists:users,id'],
            'payment_method' => ['required', 'string', 'max:40'],
            'notes' => ['nullable', 'string', 'max:500'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.specialty_id' => ['required', 'integer', 'exists:specialties,id'],
            'items.*.doctor_id' => ['nullable', 'integer', 'exists:users,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:50'],
            'items.*.unit_price' => ['nullable', 'numeric', 'min:0'],
        ]);

        $appointment = !empty($validated['appointment_id'])
            ? Appointment::find($validated['appointment_id'])
            : null;

        $sale = $appointment
            ? $this->posSaleService->createFromAppointment($appointment, $validated)
            : $this->posSaleService->createDirectSale($validated);

        return redirect()
            ->route('pos.index')
            ->with('status', "Cobro #{$sale->id} registrado por $" . number_format((float) $sale->total, 2) . '.');
    }

    public function commissions(Request $request)
    {
        $fromDate = $request->input('from_date', now()->startOfMonth()->toDateString());
        $toDate = $request->input('to_date', now()->toDateString());
        $doctorId = $request->filled('doctor_id') ? $request->integer('doctor_id') : null;

        $therapists = User::doctors()->orderBy('name')->get();
        $report = $this->posSaleService->getCommissionReport($fromDate, $toDate, $doctorId);

        return view('pos.commissions', compact(
            'therapists',
            'report',
            'fromDate',
            'toDate',
            'doctorId'
        ));
    }
}