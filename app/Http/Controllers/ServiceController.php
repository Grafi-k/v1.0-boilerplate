<?php

namespace App\Http\Controllers;

use App\Models\Specialty;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Specialty::with(['doctors', 'comboServices'])
            ->orderBy('is_combo')
            ->orderBy('name')
            ->get();

        return view('services.index', compact('services'));
    }

    public function create()
    {
        $individualServices = Specialty::individual()->orderBy('name')->get();
        $therapists = User::doctors()->orderBy('name')->get();

        return view('services.create', compact('individualServices', 'therapists'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateService($request);

        DB::transaction(function () use ($request, $validated) {
            $service = Specialty::create($this->buildPayload($request, $validated));
            $this->syncRelations($service, $request, $validated);
        });

        return redirect()
            ->route('services.index')
            ->with('status', 'Servicio guardado correctamente.');
    }

    public function edit(Specialty $service)
    {
        $service->load(['doctors', 'comboServices']);
        $individualServices = Specialty::individual()
            ->where('id', '!=', $service->id)
            ->orderBy('name')
            ->get();
        $therapists = User::doctors()->orderBy('name')->get();

        return view('services.edit', compact('service', 'individualServices', 'therapists'));
    }

    public function update(Request $request, Specialty $service)
    {
        $validated = $this->validateService($request, $service->id);

        DB::transaction(function () use ($request, $service, $validated) {
            $service->update($this->buildPayload($request, $validated, $service));
            $this->syncRelations($service, $request, $validated);
        });

        return redirect()
            ->route('services.index')
            ->with('status', 'Servicio actualizado correctamente.');
    }

    public function destroy(Specialty $service)
    {
        if ($service->appointments()->exists()) {
            return redirect()
                ->route('services.index')
                ->withErrors(['service' => 'No se puede eliminar un servicio que ya tiene citas registradas.']);
        }

        $service->comboServices()->detach();
        $service->doctors()->detach();
        $service->delete();

        return redirect()
            ->route('services.index')
            ->with('status', 'Servicio eliminado correctamente.');
    }

    protected function validateService(Request $request, ?int $ignoreServiceId = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:500'],
            'is_combo' => ['nullable', 'boolean'],
            'duration_minutes' => ['nullable', 'integer', 'min:15', 'max:480'],
            'price' => ['nullable', 'numeric', 'min:0'],
            'cabin_type' => ['nullable', 'string', 'max:60'],
            'service_ids' => ['nullable', 'array'],
            'service_ids.*' => [
                'integer',
                Rule::exists('specialties', 'id')->where(function ($query) use ($ignoreServiceId) {
                    if ($ignoreServiceId) {
                        $query->where('id', '!=', $ignoreServiceId);
                    }
                }),
            ],
            'doctor_ids' => ['nullable', 'array'],
            'doctor_ids.*' => ['integer', 'exists:users,id'],
            'commission_type' => ['nullable', 'string', Rule::in(['percent', 'fixed'])],
            'commission_value' => ['nullable', 'numeric', 'min:0'],
        ]);
    }

    protected function buildPayload(Request $request, array $validated, ?Specialty $existing = null): array
    {
        $isCombo = $request->boolean('is_combo');
        $serviceIds = $isCombo
            ? collect($validated['service_ids'] ?? [])->unique()->values()
            : collect();

        $duration = $validated['duration_minutes'] ?? null;
        $price = $validated['price'] ?? null;

        if ($isCombo && $serviceIds->isNotEmpty()) {
            $components = Specialty::whereIn('id', $serviceIds)->get();

            if ($duration === null) {
                $duration = (int) $components->sum('duration_minutes') ?: 60;
            }

            if ($price === null && $components->whereNotNull('price')->isNotEmpty()) {
                $price = $components->sum('price');
            }
        }

        $commissionType = filled($validated['commission_type'] ?? null)
            ? $validated['commission_type']
            : null;

        $commissionValue = ($commissionType !== null && filled($validated['commission_value'] ?? null))
            ? (float) $validated['commission_value']
            : null;

        return [
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'is_combo' => $isCombo,
            'duration_minutes' => $duration ?? ($existing->duration_minutes ?? 60),
            'price' => $price ?? ($existing->price ?? null),
            'cabin_type' => $validated['cabin_type'] ?? null,
            'commission_type' => $commissionType,
            'commission_value' => $commissionValue,
        ];
    }

    protected function syncRelations(Specialty $service, Request $request, array $validated): void
    {
        $isCombo = $request->boolean('is_combo');
        $serviceIds = $isCombo
            ? collect($validated['service_ids'] ?? [])
                ->reject(fn ($id) => (int) $id === (int) $service->id)
                ->unique()
                ->values()
                ->all()
            : [];

        $service->comboServices()->sync($serviceIds);
        $service->doctors()->sync($validated['doctor_ids'] ?? []);
    }
}