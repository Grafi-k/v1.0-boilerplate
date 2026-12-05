<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PatientController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $patients = User::patients()->get();
        return view('patients.index', compact('patients'));
    }

    public function create()
    {
        return view('patients.create');
    }

    public function store(Request $request)
    {
        $rules = [
            'name' => 'required|min:3',
            'email' => 'required|email|unique:users,email',
            'address' => 'nullable|min:5',
            'phone' => 'nullable|min:6',
            'password' => 'nullable|min:6',
        ];

        $messages = [
            'name.required' => 'El nombre es obligatorio.',
            'name.min' => 'El nombre debe tener al menos 3 caracteres.',
            'email.required' => 'El correo electrónico es obligatorio.',
            'email.email' => 'Ingresa un correo electrónico válido.',
            'email.unique' => 'Este correo ya está registrado.',
            'password.min' => 'La contraseña debe tener al menos 6 caracteres.',
        ];

        $validated = $request->validate($rules, $messages);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'cedula' => null,
            'address' => $validated['address'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'password' => $validated['password'] ?? Str::random(8),
            'role' => 'patient',
        ]);

        $notification = 'El paciente se ha registrado correctamente.';
        return redirect('/patients')->with(compact('notification'));
    }

    public function edit(string $id)
    {
        $patient = User::patients()->findOrFail($id);
        return view('patients.edit', compact('patient'));
    }

    public function update(Request $request, string $id)
    {
        $patient = User::patients()->findOrFail($id);

        $rules = [
            'name' => 'required|min:3',
            'email' => 'required|email|unique:users,email,' . $patient->id,
            'address' => 'nullable|min:5',
            'phone' => 'nullable|min:6',
            'password' => 'nullable|min:6',
        ];

        $messages = [
            'name.required' => 'El nombre es obligatorio.',
            'name.min' => 'El nombre debe tener al menos 3 caracteres.',
            'email.required' => 'El correo electrónico es obligatorio.',
            'email.email' => 'Ingresa un correo electrónico válido.',
            'email.unique' => 'Este correo ya está registrado.',
            'password.min' => 'La contraseña debe tener al menos 6 caracteres.',
        ];

        $validated = $request->validate($rules, $messages);

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'address' => $validated['address'] ?? null,
            'phone' => $validated['phone'] ?? null,
        ];

        if ($request->filled('password')) {
            $data['password'] = $validated['password'];
        }

        $patient->update($data);

        $notification = 'La información del paciente se ha actualizado correctamente.';
        return redirect('/patients')->with(compact('notification'));
    }

    public function destroy(string $id)
    {
        $patient = User::patients()->findOrFail($id);
        $patientName = $patient->name;
        $patient->delete();

        $notification = "El paciente $patientName se ha eliminado correctamente.";
        return redirect('/patients')->with(compact('notification'));
    }
}