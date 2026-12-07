@extends('layouts.panel')

@section('content')
<div class="card shadow">
    <div class="card-header border-0 d-flex justify-content-between align-items-center">
        <div>
            <h3 class="mb-0">Servicios y Combinaciones</h3>
            <small class="text-muted">Catálogo reservable de tratamientos individuales y paquetes</small>
        </div>
        <a href="{{ route('services.create') }}" class="btn btn-sm btn-primary">
            <i class="ni ni-fat-add mr-1"></i> Nuevo servicio
        </a>
    </div>

    @if (session('status'))
        <div class="alert alert-success mx-4 mb-2" role="alert">
            {{ session('status') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger mx-4 mb-2" role="alert">
            <ul class="mb-0 pl-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="table-responsive">
        <table class="table align-items-center table-flush">
            <thead class="thead-light">
                <tr>
                    <th scope="col">Servicio / Combinación</th>
                    <th scope="col">Tipo</th>
                    <th scope="col">Incluye / Consultoras</th>
                    <th scope="col">Duración</th>
                    <th scope="col">Precio</th>
                    <th scope="col" class="text-right">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($services as $service)
                    <tr>
                        <td>
                            <div class="font-weight-bold">{{ $service->name }}</div>
                            @if ($service->description)
                                <small class="text-muted d-block">{{ \Illuminate\Support\Str::limit($service->description, 70) }}</small>
                            @endif
                            @if ($service->cabin_type)
                                <span class="badge badge-pill badge-light mt-1">{{ str_replace('_', ' ', $service->cabin_type) }}</span>
                            @endif
                        </td>
                        <td>
                            @if ($service->is_combo)
                                <span class="badge badge-info">Combinación</span>
                            @else
                                <span class="badge badge-secondary">Individual</span>
                            @endif
                        </td>
                        <td>
                            @if ($service->is_combo && $service->comboServices->isNotEmpty())
                                <div class="mb-1">
                                    <small class="text-muted font-weight-bold">Servicios base:</small>
                                    @foreach ($service->comboServices as $item)
                                        <span class="badge badge-outline-primary badge-pill">{{ $item->name }}</span>
                                    @endforeach
                                </div>
                            @endif

                            @if ($service->doctors->isNotEmpty())
                                <small class="text-muted d-block">
                                    Consultoras: {{ $service->doctors->pluck('name')->join(', ') }}
                                </small>
                            @else
                                <small class="text-muted d-block">Sin consultoras asignadas</small>
                            @endif
                        </td>
                        <td>{{ $service->duration_minutes ?? 60 }} min</td>
                        <td>
                            @if (!is_null($service->price))
                                ${{ number_format($service->price, 2) }}
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td class="text-right">
                            <a href="{{ route('services.edit', $service) }}" class="btn btn-sm btn-outline-primary">
                                Editar
                            </a>
                            <form action="{{ route('services.destroy', $service) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('¿Eliminar este servicio del catálogo?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    Eliminar
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">
                            Aún no hay servicios registrados. Crea el primero para comenzar.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection