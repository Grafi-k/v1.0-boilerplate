<?php

namespace App\Http\Controllers;

use App\Models\Specialty;
use App\Models\User;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $doctors = User::doctors()->with('specialties')->get();
        return view('doctors.index', compact('doctors'));
    }

    public function create()
    {
        $specialties = Specialty::orderBy('name')->get();
        return view('doctors.create', compact('specialties'));
    }

    public function store(Request $request)
    {
        $rules = [
            'name' => 'required|min:3',
            'email' => 'required|email|unique:users,email',
            'cedula' => 'nullable|digits:8',
            'address' => 'nullable|min:5',
            'phone' => 'nullable|min:6',
            'password' => 'required|min:6',
            'specialties' => 'nullable|array',
            'specialties.*' => 'exists:specialties,id',
        ];

        $validated = $request->validate($rules);

        $doctor = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'cedula' => $validated['cedula'] ?? null,
            'address' => $validated['address'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'password' => $validated['password'],
            'role' => 'doctor',
        ]);

        // Asigna las especialidades seleccionadas en la tabla pivote specialty_user
        $doctor->specialties()->sync($validated['specialties'] ?? []);

        $notification = 'El médico se ha registrado correctamente.';
        return redirect('/doctors')->with(compact('notification'));
    }

    public function edit(string $id)
    {
        $doctor = User::doctors()->with('specialties')->findOrFail($id);
        $specialties = Specialty::orderBy('name')->get();
        $selectedSpecialtyIds = old('specialties', $doctor->specialties->pluck('id')->all());

        return view('doctors.edit', compact('doctor', 'specialties', 'selectedSpecialtyIds'));
    }

    public function update(Request $request, string $id)
    {
        $doctor = User::doctors()->findOrFail($id);

        $rules = [
            'name' => 'required|min:3',
            'email' => 'required|email|unique:users,email,' . $doctor->id,
            'cedula' => 'nullable|digits:8',
            'address' => 'nullable|min:5',
            'phone' => 'nullable|min:6',
            'password' => 'nullable|min:6',
            'specialties' => 'nullable|array',
            'specialties.*' => 'exists:specialties,id',
        ];

        $validated = $request->validate($rules);

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'cedula' => $validated['cedula'] ?? null,
            'address' => $validated['address'] ?? null,
            'phone' => $validated['phone'] ?? null,
        ];

        if ($request->filled('password')) {
            $data['password'] = $validated['password'];
        }

        $doctor->update($data);

        // Reemplaza/sincroniza especialidades en specialty_user
        $doctor->specialties()->sync($validated['specialties'] ?? []);

        $notification = 'La información del médico se ha actualizado correctamente.';
        return redirect('/doctors')->with(compact('notification'));
    }

    public function destroy(string $id)
    {
        $doctor = User::doctors()->findOrFail($id);
        $doctorName = $doctor->name;
        $doctor->delete();

        $notification = "El médico $doctorName se ha eliminado correctamente.";
        return redirect('/doctors')->with(compact('notification'));
    }
}