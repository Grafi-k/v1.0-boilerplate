<?php

use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\LandingBookingController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\SpecialtyController;
use App\Http\Controllers\ServiceController;
use App\Models\Specialty;
use App\Models\User;
use App\Services\AvailabilityService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PosController;


Route::get('/', function () {
    $specialties = Specialty::withCount('doctors')
        ->orderBy('name')
        ->get();

    $doctorsCount = User::where('role', 'doctor')->count();

    $services = Specialty::orderBy('is_combo')
        ->orderBy('name')
        ->get();

    return view('welcome', compact('specialties', 'doctorsCount', 'services'));
})->name('home.landing');

Route::get('/booking/therapists/{specialty}', function (Specialty $specialty) {
    $therapists = $specialty->doctors()
        ->select('users.id', 'users.name')
        ->orderBy('users.name')
        ->get();

    return response()->json($therapists);
})->name('booking.therapists');

Route::get('/booking/availability', function (Request $request, AvailabilityService $availabilityService) {
    $validated = $request->validate([
        'doctor_id' => ['required', 'integer', 'exists:users,id'],
        'date' => ['required', 'date'],
    ]);

    $doctor = User::doctors()->findOrFail($validated['doctor_id']);
    $slots = $availabilityService->getAvailableSlots($doctor, $validated['date']);

    return response()->json([
        'slots' => array_values($slots),
    ]);
})->name('booking.availability');

Route::post('/booking', [LandingBookingController::class, 'store'])
    ->middleware('throttle:20,1')
    ->name('booking.store');

Auth::routes();

Route::middleware('auth')->group(function () {
    Route::get('/home', [HomeController::class, 'index'])->name('home');

    // Appointments
    Route::get('/appointments', [AppointmentController::class, 'index'])->name('appointments.index');
    Route::get('/appointments/create', [AppointmentController::class, 'create'])->name('appointments.create');
    Route::post('/appointments', [AppointmentController::class, 'store'])->name('appointments.store');
    Route::get('/appointments/availability', [AppointmentController::class, 'availability'])->name('appointments.availability');
    Route::get('/appointments/calendar', [AppointmentController::class, 'calendar'])->name('appointments.calendar');
    Route::get('/appointments/events', [AppointmentController::class, 'events'])->name('appointments.events');
    Route::get('/appointments/{appointment}/edit', [AppointmentController::class, 'edit'])->name('appointments.edit');
    Route::put('/appointments/{appointment}', [AppointmentController::class, 'update'])->name('appointments.update');
    Route::post('/appointments/{appointment}/confirm', [AppointmentController::class, 'confirm'])->name('appointments.confirm');
    Route::post('/appointments/{appointment}/attend', [AppointmentController::class, 'attend'])->name('appointments.attend');
    Route::post('/appointments/{appointment}/cancel', [AppointmentController::class, 'cancel'])->name('appointments.cancel');

    // Doctors by specialty
    Route::get('/specialties/{specialty}/doctors', [AppointmentController::class, 'doctorsBySpecialty'])
        ->name('specialties.doctors');
});

Route::middleware(['auth', 'role:admin|doctor'])->group(function () {
    Route::get('/schedule', [ScheduleController::class, 'edit'])->name('schedule.edit');
    Route::post('/schedule', [ScheduleController::class, 'update'])->name('schedule.update');
    Route::middleware(['auth', 'role:admin'])->prefix('pos')->name('pos.')->group(function () {
    Route::get('/', [PosController::class, 'index'])->name('index');
    Route::post('/sales', [PosController::class, 'store'])->name('sales.store');
    Route::get('/commissions', [PosController::class, 'commissions'])->name('commissions');
});
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    // Specialties
    Route::get('/specialties', [SpecialtyController::class, 'index'])->name('specialties.index');
    Route::get('/specialties/create', [SpecialtyController::class, 'create'])->name('specialties.create');
    Route::get('/specialties/{specialty}/edit', [SpecialtyController::class, 'edit'])->name('specialties.edit');
    Route::post('/specialties', [SpecialtyController::class, 'store'])->name('specialties.store');
    Route::put('/specialties/{specialty}', [SpecialtyController::class, 'update'])->name('specialties.update');
    Route::delete('/specialties/{specialty}', [SpecialtyController::class, 'destroy'])->name('specialties.destroy');
    Route::resource('services', ServiceController::class);
    // Doctors & Patients
    Route::resource('doctors', DoctorController::class);
    Route::resource('patients', PatientController::class);
});