<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Sistema de Citas') }} — Agenda tu cita en línea</title>

    <!-- Fonts & Bootstrap 4 / FontAwesome (alineado con Argon) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <style>
        body {
            font-family: 'Open Sans', sans-serif;
            color: #32325d;
            background-color: #f8f9fe;
        }
        .hero-section {
            background: linear-gradient(135deg, #5e72e4 0%, #825ee4 100%);
            color: #fff;
            padding: 5.5rem 0 6.5rem;
        }
        .specialty-card {
            border: 0;
            border-radius: 0.75rem;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .specialty-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 1rem 2rem rgba(50, 50, 93, 0.12) !important;
        }
        .icon-circle {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background-color: rgba(94, 114, 228, 0.12);
            color: #5e72e4;
            font-size: 1.2rem;
        }
        .step-badge {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: #5e72e4;
            color: #fff;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark" style="background-color: #5e72e4;">
        <div class="container">
            <a class="navbar-brand font-weight-bold" href="{{ url('/') }}">
                <i class="fas fa-calendar-check mr-2"></i>{{ config('app.name', 'AgendaPro') }}
            </a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#mainNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav ml-auto align-items-lg-center">
                    <li class="nav-item">
                        <a class="nav-link text-white" href="#especialidades">Especialidades</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white mr-lg-3" href="#como-funciona">¿Cómo funciona?</a>
                    </li>

                    @auth
                        <li class="nav-item">
                            <a href="{{ url('/appointments/create') }}" class="btn btn-light btn-sm font-weight-bold text-primary mr-2">
                                <i class="fas fa-plus mr-1"></i> Agendar Cita
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ url('/home') }}" class="btn btn-outline-light btn-sm">
                                Ir al Panel
                            </a>
                        </li>
                    @else
                        <li class="nav-item">
                            <a href="{{ route('login') }}" class="nav-link text-white font-weight-bold mr-lg-2">
                                Iniciar sesión
                            </a>
                        </li>
                        @if (Route::has('register'))
                            <li class="nav-item">
                                <a href="{{ route('register') }}" class="btn btn-light btn-sm font-weight-bold text-primary">
                                    Crear cuenta
                                </a>
                            </li>
                        @endif
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero -->
    <header class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <span class="badge badge-light text-primary px-3 py-2 mb-3">
                        Reservas en línea 24/7
                    </span>
                    <h1 class="display-4 font-weight-bold mb-3">
                        Agenda tu próxima cita sin llamadas ni esperas
                    </h1>
                    <p class="lead mb-4" style="opacity: 0.92;">
                        Elige la especialidad que necesitas, consulta la disponibilidad real de nuestros especialistas y confirma tu horario en segundos.
                    </p>
                    <div class="d-flex flex-wrap">
                        @auth
                            <a href="{{ url('/appointments/create') }}" class="btn btn-light btn-lg text-primary font-weight-bold mr-3 mb-2 shadow-sm">
                                <i class="fas fa-calendar-plus mr-2"></i>Reservar ahora
                            </a>
                            <a href="{{ url('/appointments') }}" class="btn btn-outline-light btn-lg mb-2">
                                Ver mis citas
                            </a>
                        @else
                            <a href="{{ route('register') }}" class="btn btn-light btn-lg text-primary font-weight-bold mr-3 mb-2 shadow-sm">
                                <i class="fas fa-calendar-plus mr-2"></i>Reservar mi cita
                            </a>
                            <a href="{{ route('login') }}" class="btn btn-outline-light btn-lg mb-2">
                                Ya tengo cuenta
                            </a>
                        @endauth
                    </div>
                </div>

                <div class="col-lg-5 mt-4 mt-lg-0">
                    <div class="card border-0 shadow-lg text-dark" style="border-radius: 1rem;">
                        <div class="card-body p-4">
                            <h5 class="font-weight-bold mb-3">
                                <i class="fas fa-bolt text-primary mr-2"></i>Resumen de atención
                            </h5>
                            <ul class="list-unstyled mb-0">
                                <li class="d-flex justify-content-between py-2 border-bottom">
                                    <span class="text-muted">Especialidades activas</span>
                                    <strong>{{ $specialties->count() }}</strong>
                                </li>
                                <li class="d-flex justify-content-between py-2 border-bottom">
                                    <span class="text-muted">Especialistas disponibles</span>
                                    <strong>{{ $doctorsCount }}</strong>
                                </li>
                                <li class="d-flex justify-content-between py-2">
                                    <span class="text-muted">Confirmación</span>
                                    <span class="badge badge-success">Inmediata</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Especialidades Dinámicas -->
    <section id="especialidades" class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="font-weight-bold">Nuestras Especialidades</h2>
                <p class="text-muted">Selecciona un área de atención para comenzar tu reserva</p>
            </div>

            <div class="row">
                @forelse ($specialties as $specialty)
                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="card specialty-card shadow-sm h-100">
                            <div class="card-body d-flex flex-column">
                                <div class="d-flex align-items-center mb-3">
                                    <div class="icon-circle mr-3">
                                        <i class="fas fa-stethoscope"></i>
                                    </div>
                                    <div>
                                        <h5 class="card-title font-weight-bold mb-0">{{ $specialty->name }}</h5>
                                        <small class="text-muted">
                                            {{ $specialty->doctors_count }} {{ $specialty->doctors_count === 1 ? 'especialista' : 'especialistas' }}
                                        </small>
                                    </div>
                                </div>

                                <p class="card-text text-muted flex-grow-1">
                                    {{ $specialty->description ?: 'Atención personalizada con especialistas certificados y horarios flexibles.' }}
                                </p>

                                <a href="{{ auth()->check() ? url('/appointments/create?specialty_id=' . $specialty->id) : route('login') }}" class="btn btn-outline-primary btn-sm mt-3">
                                    Agendar en {{ $specialty->name }} <i class="fas fa-arrow-right ml-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-4">
                        <p class="text-muted mb-0">Aún no hay especialidades publicadas. Inicia sesión como administrador para registrarlas.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Cómo funciona -->
    <section id="como-funciona" class="py-5 bg-white border-top">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="font-weight-bold">Agenda en 3 pasos</h2>
                <p class="text-muted">Rápido, claro y desde cualquier dispositivo</p>
            </div>

            <div class="row text-center">
                <div class="col-md-4 mb-4">
                    <div class="step-badge mb-3">1</div>
                    <h5 class="font-weight-bold">Crea tu cuenta o inicia sesión</h5>
                    <p class="text-muted">Registra tus datos una sola vez para gestionar todas tus citas.</p>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="step-badge mb-3">2</div>
                    <h5 class="font-weight-bold">Elige especialidad, médico y hora</h5>
                    <p class="text-muted">Consulta los turnos disponibles de cada especialista en tiempo real.</p>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="step-badge mb-3">3</div>
                    <h5 class="font-weight-bold">Recibe tu confirmación</h5>
                    <p class="text-muted">Revisa, reprograma o cancela tu cita desde tu panel personal.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="py-4 text-center text-muted border-top">
        <div class="container">
            <small>&copy; {{ date('Y') }} {{ config('app.name', 'AgendaPro') }}. Todos los derechos reservados.</small>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>