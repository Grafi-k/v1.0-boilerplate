<?php

namespace Database\Seeders;

use App\Models\Specialty;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@boilerplate.test'],
            [
                'name' => 'Administrador General',
                'password' => 'password123', // Cast 'hashed' en User lo cifra automáticamente
                'cedula' => null,
                'address' => 'Av. Principal #100',
                'phone' => '3310000001',
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'doctor@boilerplate.test'],
            [
                'name' => 'Dr. Alejandro Vega',
                'password' => 'password123',
                'cedula' => '12345678',
                'address' => 'Consultorio 204',
                'phone' => '3310000002',
                'role' => 'doctor',
            ]
        );

        User::updateOrCreate(
            ['email' => 'paciente@boilerplate.test'],
            [
                'name' => 'María López',
                'password' => 'password123',
                'cedula' => null,
                'address' => 'Calle Reforma #45',
                'phone' => '3310000003',
                'role' => 'patient',
            ]
        );

        $specialties = [
            ['name' => 'Medicina General', 'description' => 'Consulta general y prevención'],
            ['name' => 'Dermatología', 'description' => 'Cuidado y tratamiento de la piel'],
            ['name' => 'Odontología', 'description' => 'Salud bucal y estética dental'],
        ];

        foreach ($specialties as $specialty) {
            Specialty::updateOrCreate(
                ['name' => $specialty['name']],
                ['description' => $specialty['description']]
            );
        }
    }
}