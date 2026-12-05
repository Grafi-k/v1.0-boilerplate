<?php

namespace App\Services;

use App\Models\Appointment;
use App\Models\Schedule;
use App\Models\User;
use Carbon\Carbon;
use Carbon\CarbonPeriod;

class AvailabilityService
{
    /**
     * Devuelve los horarios disponibles en formato ['09:00', '09:30', ...]
     * para un médico y fecha dados.
     */
    public function getAvailableSlots(int $doctorId, string $date, int $intervalMinutes = 30): array
    {
        $doctor = User::doctors()->findOrFail($doctorId);
        $carbonDate = Carbon::parse($date)->startOfDay();

        // En tu ScheduleController: 0 = Lunes ... 6 = Domingo
        // Carbon dayOfWeekIso devuelve 1 (Lunes) ... 7 (Domingo), así que restamos 1.
        $dayOfWeek = $carbonDate->dayOfWeekIso - 1;

        $schedule = Schedule::where('user_id', $doctor->id)
            ->where('day', $dayOfWeek)
            ->first();

        if (!$schedule || !$schedule->active) {
            return [];
        }

        $slots = collect()
            ->merge($this->generateRangeSlots($carbonDate, $schedule->morning_start, $schedule->morning_end, $intervalMinutes))
            ->merge($this->generateRangeSlots($carbonDate, $schedule->afternoon_start, $schedule->afternoon_end, $intervalMinutes))
            ->unique()
            ->values();

        // Horas ya ocupadas en esa fecha (excluyendo citas canceladas)
        $takenTimes = Appointment::where('doctor_id', $doctor->id)
            ->whereDate('scheduled_date', $carbonDate->toDateString())
            ->where('status', '!=', 'Cancelada')
            ->pluck('scheduled_time')
            ->map(fn ($time) => substr((string) $time, 0, 5))
            ->all();

        $now = Carbon::now();
        $isToday = $carbonDate->isSameDay($now);

        return $slots
            ->reject(function (string $slot) use ($takenTimes, $isToday, $now) {
                if (in_array($slot, $takenTimes, true)) {
                    return true;
                }

                if ($isToday) {
                    $slotTime = Carbon::createFromFormat('H:i', $slot, $now->timezone)
                        ->setDate($now->year, $now->month, $now->day);

                    return $slotTime->lte($now);
                }

                return false;
            })
            ->values()
            ->all();
    }

    private function generateRangeSlots(Carbon $date, ?string $startTime, ?string $endTime, int $intervalMinutes): array
    {
        if (!$startTime || !$endTime) {
            return [];
        }

        $start = Carbon::parse($date->toDateString() . ' ' . substr($startTime, 0, 8));
        $end = Carbon::parse($date->toDateString() . ' ' . substr($endTime, 0, 8));

        if ($end->lte($start)) {
            return [];
        }

        // Restamos el intervalo al fin para no agendar una cita que termine fuera del turno
        $lastStart = $end->copy()->subMinutes($intervalMinutes);

        if ($lastStart->lt($start)) {
            return [];
        }

        $period = CarbonPeriod::create($start, "{$intervalMinutes} minutes", $lastStart);
        $result = [];

        foreach ($period as $dt) {
            $result[] = $dt->format('H:i');
        }

        return $result;
    }
}