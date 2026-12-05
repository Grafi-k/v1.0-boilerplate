<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UsersTableSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'hola@graficadigitalweb.com'],
            [
                'name' => 'roolpalacios',
                'email_verified_at' => now(),
                'password' => '77778888', // Cast 'hashed' en User lo cifra automáticamente
                'cedula' => '22446688',
                'address' => '',
                'phone' => '',
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'doctor.prueba@boilerplate.test'],
            [
                'name' => 'Dr. Prueba',
                'email_verified_at' => now(),
                'password' => '77778888',
                'cedula' => '11223344',
                'address' => 'Consultorio 101',
                'phone' => '3311223344',
                'role' => 'doctor',
            ]
        );

        User::updateOrCreate(
            ['email' => 'paciente.prueba@boilerplate.test'],
            [
                'name' => 'Paciente Prueba',
                'email_verified_at' => now(),
                'password' => '77778888',
                'cedula' => null,
                'address' => 'Col. La Estancia',
                'phone' => '3399887766',
                'role' => 'patient',
            ]
        );

        User::factory()->count(50)->create();
    }
}