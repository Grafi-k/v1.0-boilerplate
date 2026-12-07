<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Schedule;
use App\Models\Specialty;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SpaDemoSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('SpaDemo2026!');

        // 1. Admin y consultoras/terapeutas (rol doctor)
        User::updateOrCreate(
            ['email' => 'admin@spareservas.test'],
            [
                'name' => 'Administración Spa',
                'password' => $password,
                'role' => 'admin',
                'phone' => '3310000001',
            ]
        );

        $therapistsData = [
            ['name' => 'Valeria Mendoza', 'email' => 'valeria@spareservas.test', 'phone' => '3310000101'],
            ['name' => 'Fernanda Castellanos', 'email' => 'fernanda@spareservas.test', 'phone' => '3310000102'],
            ['name' => 'Camila Navarro', 'email' => 'camila@spareservas.test', 'phone' => '3310000103'],
        ];

        $therapists = collect();
        foreach ($therapistsData as $data) {
            $therapists->push(
                User::updateOrCreate(
                    ['email' => $data['email']],
                    [
                        'name' => $data['name'],
                        'password' => $password,
                        'role' => 'doctor',
                        'phone' => $data['phone'],
                    ]
                )
            );
        }

        // 2. Clientas de ejemplo (rol patient)
        $clientsData = [
            ['name' => 'Sofía Guzmán', 'email' => 'sofia.clienta@spareservas.test', 'phone' => '3320000201'],
            ['name' => 'Mariana Robles', 'email' => 'mariana.clienta@spareservas.test', 'phone' => '3320000202'],
        ];

        $clients = collect();
        foreach ($clientsData as $data) {
            $clients->push(
                User::updateOrCreate(
                    ['email' => $data['email']],
                    [
                        'name' => $data['name'],
                        'password' => $password,
                        'role' => 'patient',
                        'phone' => $data['phone'],
                    ]
                )
            );
        }

        // 3. Servicios individuales con comisiones (percent / fixed) y área/cabina
        $servicesData = [
            [
                'name' => 'Masaje Relajante Aromaterapia',
                'description' => 'Masaje corporal completo con aceites esenciales para liberar tensión.',
                'is_combo' => false,
                'duration_minutes' => 60,
                'price' => 850.00,
                'cabin_type' => 'cabina_doble',
                'commission_type' => 'percent',
                'commission_value' => 25.00,
                'therapist_emails' => ['valeria@spareservas.test', 'fernanda@spareservas.test'],
            ],
            [
                'name' => 'Facial Hidratación Profunda',
                'description' => 'Limpieza suave, exfoliación e infusión hidratante para rostro.',
                'is_combo' => false,
                'duration_minutes' => 50,
                'price' => 750.00,
                'cabin_type' => 'cabina_doble',
                'commission_type' => 'fixed',
                'commission_value' => 180.00,
                'therapist_emails' => ['fernanda@spareservas.test', 'camila@spareservas.test'],
            ],
            [
                'name' => 'Ritual Spa Capilar Detox',
                'description' => 'Diagnóstico capilar, exfoliación del cuero cabelludo y mascarilla nutritiva.',
                'is_combo' => false,
                'duration_minutes' => 45,
                'price' => 690.00,
                'cabin_type' => 'spa_capilar',
                'commission_type' => 'percent',
                'commission_value' => 20.00,
                'therapist_emails' => ['camila@spareservas.test'],
            ],
            [
                'name' => 'Pedicura Spa Botánica',
                'description' => 'Inmersión herbal, exfoliación, cuidado de cutícula y masaje podal.',
                'is_combo' => false,
                'duration_minutes' => 60,
                'price' => 580.00,
                'cabin_type' => 'pedicura',
                'commission_type' => 'fixed',
                'commission_value' => 140.00,
                'therapist_emails' => ['valeria@spareservas.test', 'camila@spareservas.test'],
            ],
        ];

        $therapistsByEmail = $therapists->keyBy('email');
        $individualByName = collect();

        foreach ($servicesData as $item) {
            $service = Specialty::updateOrCreate(
                ['name' => $item['name']],
                [
                    'description' => $item['description'],
                    'is_combo' => $item['is_combo'],
                    'duration_minutes' => $item['duration_minutes'],
                    'price' => $item['price'],
                    'cabin_type' => $item['cabin_type'],
                    'commission_type' => $item['commission_type'],
                    'commission_value' => $item['commission_value'],
                ]
            );

            $assignedIds = collect($item['therapist_emails'])
                ->map(fn ($email) => $therapistsByEmail->get($email)?->id)
                ->filter()
                ->values()
                ->all();

            $service->doctors()->sync($assignedIds);
            $individualByName->put($item['name'], $service);
        }

        // 4. Combinaciones / paquetes de servicios
        $combosData = [
            [
                'name' => 'Combo Renovación Total',
                'description' => 'Masaje relajante en cabina doble más facial de hidratación profunda.',
                'duration_minutes' => 110,
                'price' => 1450.00,
                'cabin_type' => 'cabina_doble',
                'commission_type' => 'percent',
                'commission_value' => 25.00,
                'components' => ['Masaje Relajante Aromaterapia', 'Facial Hidratación Profunda'],
                'therapist_emails' => ['valeria@spareservas.test', 'fernanda@spareservas.test'],
            ],
            [
                'name' => 'Combo Consentida Capilar y Pies',
                'description' => 'Ritual spa capilar detox combinado con pedicura spa botánica.',
                'duration_minutes' => 105,
                'price' => 1120.00,
                'cabin_type' => 'spa_capilar',
                'commission_type' => 'fixed',
                'commission_value' => 280.00,
                'components' => ['Ritual Spa Capilar Detox', 'Pedicura Spa Botánica'],
                'therapist_emails' => ['camila@spareservas.test'],
            ],
        ];

        $combosByName = collect();
        foreach ($combosData as $comboData) {
            $combo = Specialty::updateOrCreate(
                ['name' => $comboData['name']],
                [
                    'description' => $comboData['description'],
                    'is_combo' => true,
                    'duration_minutes' => $comboData['duration_minutes'],
                    'price' => $comboData['price'],
                    'cabin_type' => $comboData['cabin_type'],
                    'commission_type' => $comboData['commission_type'],
                    'commission_value' => $comboData['commission_value'],
                ]
            );

            $componentIds = collect($comboData['components'])
                ->map(fn ($serviceName) => $individualByName->get($serviceName)?->id)
                ->filter()
                ->values()
                ->all();

            $combo->comboServices()->sync($componentIds);

            $assignedIds = collect($comboData['therapist_emails'])
                ->map(fn ($email) => $therapistsByEmail->get($email)?->id)
                ->filter()
                ->values()
                ->all();

            $combo->doctors()->sync($assignedIds);
            $combosByName->put($comboData['name'], $combo);
        }

        // 5. Horarios semanales (lunes a sábado = días 1 a 6; domingo = 0 inactivo)
        foreach ($therapists as $therapist) {
            for ($day = 0; $day <= 6; $day++) {
                $isActive = $day >= 1 && $day <= 6;

                Schedule::updateOrCreate(
                    [
                        'user_id' => $therapist->id,
                        'day' => $day,
                    ],
                    [
                        'active' => $isActive,
                        'morning_start' => $isActive ? '09:00:00' : '09:00:00',
                        'morning_end' => $isActive ? '13:00:00' : '13:00:00',
                        'afternoon_start' => $isActive ? '15:00:00' : '15:00:00',
                        'afternoon_end' => $isActive ? '19:00:00' : '19:00:00',
                    ]
                );
            }
        }

        // 6. Citas de prueba (próximos días hábiles para no chocar con domingos)
        $nextMonday = Carbon::now()->next(Carbon::MONDAY);
        $nextTuesday = (clone $nextMonday)->addDay();
        $nextWednesday = (clone $nextMonday)->addDays(2);

        $appointmentsData = [
            [
                'specialty_id' => $individualByName->get('Masaje Relajante Aromaterapia')->id,
                'doctor_id' => $therapistsByEmail->get('valeria@spareservas.test')->id,
                'patient_id' => $clients[0]->id,
                'scheduled_date' => $nextMonday->toDateString(),
                'scheduled_time' => '10:00:00',
                'type' => 'Presencial',
                'description' => 'Cita demo de masaje relajante',
                'status' => 'Confirmada',
            ],
            [
                'specialty_id' => $combosByName->get('Combo Renovación Total')->id,
                'doctor_id' => $therapistsByEmail->get('fernanda@spareservas.test')->id,
                'patient_id' => $clients[1]->id,
                'scheduled_date' => $nextTuesday->toDateString(),
                'scheduled_time' => '11:00:00',
                'type' => 'Presencial',
                'description' => 'Cita demo de combinación',
                'status' => 'Reservada',
            ],
            [
                'specialty_id' => $individualByName->get('Pedicura Spa Botánica')->id,
                'doctor_id' => $therapistsByEmail->get('camila@spareservas.test')->id,
                'patient_id' => $clients[0]->id,
                'scheduled_date' => $nextWednesday->toDateString(),
                'scheduled_time' => '16:00:00',
                'type' => 'Presencial',
                'description' => 'Cita demo de pedicura',
                'status' => 'Atendida',
            ],
        ];

        foreach ($appointmentsData as $appt) {
            Appointment::updateOrCreate(
                [
                    'doctor_id' => $appt['doctor_id'],
                    'scheduled_date' => $appt['scheduled_date'],
                    'scheduled_time' => $appt['scheduled_time'],
                ],
                $appt
            );
        }
    }
}