<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Spa Reservas') }} — Agenda tu cita en línea</title>

    <!-- Fonts & Bootstrap 4 / FontAwesome (alineado con Argon) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <style>
        :root {
            --spa-primary: #4f5bd5;
            --spa-secondary: #764ba2;
            --spa-accent: #2dce89;
            --spa-bg: #f6f7fb;
            --spa-ink: #2b2d42;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Open Sans', sans-serif;
            color: var(--spa-ink);
            background-color: var(--spa-bg);
        }

        .spa-navbar {
            background: rgba(43, 45, 66, 0.92);
            backdrop-filter: blur(8px);
        }

        .hero-section {
            background: linear-gradient(135deg, #3b4998 0%, #6b4c9a 55%, #8e54e9 100%);
            color: #fff;
            padding: 5rem 0 6rem;
        }

        .hero-pill {
            background: rgba(255, 255, 255, 0.16);
            color: #fff;
            border: 1px solid rgba(255, 255, 255, 0.25);
            font-weight: 600;
            letter-spacing: 0.02em;
        }

        .specialty-card {
            border: 1px solid rgba(43, 45, 66, 0.06);
            border-radius: 1rem;
            background: #fff;
            transition: transform 0.22s ease, box-shadow 0.22s ease;
        }

        .specialty-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 1.25rem 2.25rem rgba(43, 45, 66, 0.10) !important;
        }

        .icon-circle {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background-color: rgba(79, 91, 213, 0.10);
            color: var(--spa-primary);
            font-size: 1.15rem;
            flex-shrink: 0;
        }

        .step-card {
            background: #fff;
            border-radius: 1rem;
            padding: 1.75rem;
            height: 100%;
            border: 1px solid rgba(43, 45, 66, 0.06);
        }

        .step-badge {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--spa-primary), var(--spa-secondary));
            color: #fff;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .booking-card {
            border: 0;
            border-radius: 1.25rem;
            overflow: hidden;
            background: #fff;
        }

        .booking-header-strip {
            background: linear-gradient(135deg, #3b4998 0%, #6b4c9a 100%);
            color: #fff;
            padding: 1.75rem 2rem;
        }

        .form-control {
            border-radius: 0.6rem;
            padding: 0.6rem 0.85rem;
            height: auto;
            border-color: #dce1ec;
        }

        .form-control:focus {
            border-color: var(--spa-primary);
            box-shadow: 0 0 0 0.2rem rgba(79, 91, 213, 0.15);
        }

        .btn-spa-primary {
            background: linear-gradient(135deg, var(--spa-primary), var(--spa-secondary));
            border: 0;
            color: #fff;
            font-weight: 600;
            border-radius: 0.65rem;
            padding: 0.75rem 1.5rem;
        }

        .btn-spa-primary:hover {
            color: #fff;
            opacity: 0.95;
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark spa-navbar sticky-top shadow-sm">
        <div class="container">
            <a class="navbar-brand font-weight-bold" href="{{ url('/') }}">
                <i class="fas fa-spa mr-2 text-warning"></i>{{ config('app.name', 'Spa Reservas') }}
            </a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#mainNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav ml-auto align-items-lg-center">
                    <li class="nav-item">
                        <a class="nav-link text-white" href="#especialidades">Servicios</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="#como-funciona">¿Cómo funciona?</a>
                    </li>
                    <li class="nav-item mr-lg-2">
                        <a class="nav-link text-white font-weight-bold" href="#reservar-cita">Reservar ahora</a>
                    </li>

                    @auth
                        <li class="nav-item">
                            <a href="{{ url('/home') }}" class="btn btn-light btn-sm font-weight-bold text-dark px-3">
                                <i class="fas fa-th-large mr-1"></i> Ir al Panel
                            </a>
                        </li>
                    @else
                        <li class="nav-item">
                            <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm px-3">
                                <i class="fas fa-sign-in-alt mr-1"></i> Acceso equipo
                            </a>
                        </li>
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
                    <span class="badge hero-pill px-3 py-2 mb-3 rounded-pill">
                        <i class="fas fa-sparkles mr-1"></i> Disponibilidad en tiempo real
                    </span>
                    <h1 class="display-4 font-weight-bold mb-3">
                        Tu momento de descanso, listo en segundos
                    </h1>
                    <p class="lead mb-4" style="opacity: 0.92;">
                        Elige tu tratamiento o combinación, revisa los horarios libres de nuestras consultoras y aparta tu espacio sin llamadas.
                    </p>
                    <div class="d-flex flex-wrap">
                        <a href="#reservar-cita" class="btn btn-light btn-lg font-weight-bold mr-3 mb-2 shadow-sm" style="color: #3b4998;">
                            <i class="fas fa-calendar-check mr-2"></i>Reservar mi cita
                        </a>
                        <a href="#especialidades" class="btn btn-outline-light btn-lg mb-2">
                            Ver servicios
                        </a>
                    </div>
                </div>

                <div class="col-lg-5 mt-4 mt-lg-0">
                    <div class="card border-0 shadow-lg text-dark" style="border-radius: 1.15rem;">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <h5 class="font-weight-bold mb-0">
                                    <i class="fas fa-concierge-bell text-primary mr-2"></i>Resumen de atención
                                </h5>
                                <span class="badge badge-success px-2 py-1">En línea</span>
                            </div>
                            <ul class="list-unstyled mb-0">
                                <li class="d-flex justify-content-between align-items-center py-2 border-bottom">
                                    <span class="text-muted">Servicios y combinaciones</span>
                                    <strong class="h6 mb-0">{{ ($services ?? $specialties)->count() }}</strong>
                                </li>
                                <li class="d-flex justify-content-between align-items-center py-2 border-bottom">
                                    <span class="text-muted">Consultoras disponibles</span>
                                    <strong class="h6 mb-0">{{ $doctorsCount }}</strong>
                                </li>
                                <li class="d-flex justify-content-between align-items-center py-2">
                                    <span class="text-muted">Estado inicial</span>
                                    <span class="badge badge-info">Reservada al instante</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Servicios y Especialidades Dinámicas -->
    <section id="especialidades" class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <span class="text-uppercase small font-weight-bold text-primary">Catálogo</span>
                <h2 class="font-weight-bold mt-1">Servicios y Especialidades</h2>
                <p class="text-muted mb-0">Selecciona una opción para cargarla directo en tu reserva</p>
            </div>

            <div class="row">
                @forelse ($specialties as $specialty)
                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="card specialty-card shadow-sm h-100">
                            <div class="card-body d-flex flex-column p-4">
                                <div class="d-flex align-items-start justify-content-between mb-3">
                                    <div class="d-flex align-items-center">
                                        <div class="icon-circle mr-3">
                                            <i class="fas fa-leaf"></i>
                                        </div>
                                        <div>
                                            <h5 class="card-title font-weight-bold mb-0">{{ $specialty->name }}</h5>
                                            <small class="text-muted">
                                                {{ $specialty->doctors_count }} {{ $specialty->doctors_count === 1 ? 'consultora' : 'consultoras' }}
                                            </small>
                                        </div>
                                    </div>
                                    @if (!empty($specialty->is_combo))
                                        <span class="badge badge-pill badge-info">Combo</span>
                                    @endif
                                </div>

                                <p class="card-text text-muted flex-grow-1 small">
                                    {{ $specialty->description ?: 'Atención personalizada con especialistas y horarios flexibles.' }}
                                </p>

                                @if (!is_null($specialty->price ?? null) || !empty($specialty->duration_minutes))
                                    <div class="d-flex justify-content-between align-items-center pt-2 mt-2 border-top small">
                                        <span class="text-muted">
                                            <i class="far fa-clock mr-1"></i>{{ $specialty->duration_minutes ?? 60 }} min
                                        </span>
                                        @if (!is_null($specialty->price ?? null))
                                            <strong class="text-dark">${{ number_format($specialty->price, 2) }}</strong>
                                        @endif
                                    </div>
                                @endif

                                <button type="button"
                                        class="btn btn-outline-primary btn-sm mt-3 font-weight-bold js-select-service"
                                        data-service-id="{{ $specialty->id }}">
                                    Elegir para reservar <i class="fas fa-arrow-down ml-1"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-4">
                        <div class="card border-0 shadow-sm p-4">
                            <p class="text-muted mb-0">Aún no hay servicios publicados. Inicia sesión para registrarlos.</p>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Cómo funciona -->
    <section id="como-funciona" class="py-5 bg-white border-top border-bottom">
        <div class="container">
            <div class="text-center mb-5">
                <span class="text-uppercase small font-weight-bold text-primary">Proceso simple</span>
                <h2 class="font-weight-bold mt-1">Agenda en 3 pasos</h2>
                <p class="text-muted mb-0">Sin registro previo obligatorio para solicitar tu espacio</p>
            </div>

            <div class="row">
                <div class="col-md-4 mb-4 mb-md-0">
                    <div class="step-card text-center shadow-sm">
                        <div class="step-badge mb-3">1</div>
                        <h5 class="font-weight-bold">Elige tu servicio</h5>
                        <p class="text-muted small mb-0">Selecciona un tratamiento individual o combinación y a tu consultora.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4 mb-md-0">
                    <div class="step-card text-center shadow-sm">
                        <div class="step-badge mb-3">2</div>
                        <h5 class="font-weight-bold">Selecciona fecha y hora libre</h5>
                        <p class="text-muted small mb-0">Consulta únicamente horarios disponibles según agenda real.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="step-card text-center shadow-sm">
                        <div class="step-badge mb-3">3</div>
                        <h5 class="font-weight-bold">Confirma tus datos</h5>
                        <p class="text-muted small mb-0">Deja tu nombre, correo y teléfono para registrar tu reserva.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Formulario de Reserva Directa -->
    <section id="reservar-cita" class="py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="card booking-card shadow-lg">
                        <div class="booking-header-strip">
                            <h3 class="font-weight-bold mb-1">
                                <i class="far fa-calendar-alt mr-2"></i>Agenda tu Cita
                            </h3>
                            <p class="mb-0 small" style="opacity: 0.9;">
                                Completa los datos y elige uno de los horarios disponibles al instante.
                            </p>
                        </div>

                        <div class="card-body p-4 p-md-5">
                            @if (session('booking_success'))
                                <div class="alert alert-success rounded" role="alert">
                                    <i class="fas fa-check-circle mr-1"></i> {{ session('booking_success') }}
                                </div>
                            @endif

                            @if ($errors->any())
                                <div class="alert alert-danger rounded" role="alert">
                                    <strong>Revisa los siguientes datos:</strong>
                                    <ul class="mb-0 mt-1 pl-3">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <form id="landing-booking-form" action="{{ route('booking.store') }}" method="POST">
                                @csrf

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="booking_service" class="font-weight-bold small text-uppercase text-muted">
                                            Servicio o combinación
                                        </label>
                                        <select id="booking_service" name="specialty_id" class="form-control" required>
                                            <option value="">Selecciona una opción...</option>
                                            @foreach (($services ?? $specialties) as $service)
                                                <option value="{{ $service->id }}" {{ old('specialty_id') == $service->id ? 'selected' : '' }}>
                                                    {{ $service->name }}
                                                    {{ !empty($service->is_combo) ? '(Combinación)' : '' }}
                                                    @if (!is_null($service->price ?? null))
                                                        — ${{ number_format($service->price, 2) }}
                                                    @endif
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="booking_therapist" class="font-weight-bold small text-uppercase text-muted">
                                            Consultora / Terapeuta
                                        </label>
                                        <select id="booking_therapist" name="doctor_id" class="form-control"
                                                data-old="{{ old('doctor_id') }}" required disabled>
                                            <option value="">Primero elige un servicio...</option>
                                        </select>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="booking_date" class="font-weight-bold small text-uppercase text-muted">
                                            Fecha
                                        </label>
                                        <input type="date" id="booking_date" name="scheduled_date" class="form-control"
                                               min="{{ now()->toDateString() }}"
                                               value="{{ old('scheduled_date', now()->toDateString()) }}" required>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="booking_time" class="font-weight-bold small text-uppercase text-muted">
                                            Horario disponible
                                        </label>
                                        <select id="booking_time" name="scheduled_time" class="form-control"
                                                data-old="{{ old('scheduled_time') }}" required disabled>
                                            <option value="">Selecciona consultora y fecha...</option>
                                        </select>
                                    </div>

                                    <div class="col-12"><hr class="my-3"></div>

                                    <div class="col-md-4 mb-3">
                                        <label for="client_name" class="font-weight-bold small text-uppercase text-muted">
                                            Tu nombre
                                        </label>
                                        <input type="text" id="client_name" name="client_name" class="form-control"
                                               value="{{ old('client_name') }}" placeholder="Nombre completo" required>
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <label for="client_email" class="font-weight-bold small text-uppercase text-muted">
                                            Correo electrónico
                                        </label>
                                        <input type="email" id="client_email" name="client_email" class="form-control"
                                               value="{{ old('client_email') }}" placeholder="correo@ejemplo.com" required>
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <label for="client_phone" class="font-weight-bold small text-uppercase text-muted">
                                            Teléfono / WhatsApp
                                        </label>
                                        <input type="text" id="client_phone" name="client_phone" class="form-control"
                                               value="{{ old('client_phone') }}" placeholder="10 dígitos" required>
                                    </div>

                                    <div class="col-12 mb-4">
                                        <label for="booking_description" class="font-weight-bold small text-uppercase text-muted">
                                            Notas o preferencias (opcional)
                                        </label>
                                        <textarea id="booking_description" name="description" rows="2" class="form-control"
                                                  placeholder="¿Alguna preferencia de cabina, presión o comentario?">{{ old('description') }}</textarea>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-end">
                                    <button type="submit" class="btn btn-spa-primary">
                                        <i class="fas fa-check mr-2"></i>Reservar cita
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="py-4 text-center text-muted bg-white border-top">
        <div class="container">
            <small>&copy; {{ date('Y') }} {{ config('app.name', 'Spa Reservas') }}. Todos los derechos reservados.</small>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const serviceSelect = document.getElementById('booking_service');
        const therapistSelect = document.getElementById('booking_therapist');
        const dateInput = document.getElementById('booking_date');
        const timeSelect = document.getElementById('booking_time');
        const bookingSection = document.getElementById('reservar-cita');

        const oldTherapistId = therapistSelect?.dataset.old || '';
        const oldTimeValue = timeSelect?.dataset.old || '';

        async function loadTherapists(preselectId = '') {
            const serviceId = serviceSelect.value;
            therapistSelect.innerHTML = '<option value="">Cargando consultoras...</option>';
            therapistSelect.disabled = true;
            resetSlots('Selecciona consultora y fecha...');

            if (!serviceId) {
                therapistSelect.innerHTML = '<option value="">Primero elige un servicio...</option>';
                return;
            }

            const res = await fetch(`/booking/therapists/${encodeURIComponent(serviceId)}`, {
                headers: { 'Accept': 'application/json' }
            });
            const therapists = await res.json();

            therapistSelect.innerHTML = '<option value="">Elige una consultora...</option>';
            therapists.forEach(t => {
                const opt = document.createElement('option');
                opt.value = t.id;
                opt.textContent = t.name;
                if (String(t.id) === String(preselectId)) {
                    opt.selected = true;
                }
                therapistSelect.appendChild(opt);
            });

            therapistSelect.disabled = therapists.length === 0;
            if (therapists.length === 0) {
                therapistSelect.innerHTML = '<option value="">Sin consultoras asignadas</option>';
            } else if (therapistSelect.value) {
                await loadSlots(oldTimeValue);
            }
        }

        function resetSlots(message) {
            timeSelect.innerHTML = `<option value="">${message}</option>`;
            timeSelect.disabled = true;
        }

        async function loadSlots(preselectSlot = '') {
            const doctorId = therapistSelect.value;
            const dateVal = dateInput.value;

            if (!doctorId || !dateVal) {
                resetSlots('Selecciona consultora y fecha...');
                return;
            }

            resetSlots('Consultando horarios libres...');
            const params = new URLSearchParams({ doctor_id: doctorId, date: dateVal });
            const res = await fetch(`/booking/availability?${params.toString()}`, {
                headers: { 'Accept': 'application/json' }
            });
            const data = await res.json();
            const slots = Array.isArray(data.slots) ? data.slots : [];

            if (slots.length === 0) {
                resetSlots('Sin horarios disponibles ese día');
                return;
            }

            timeSelect.innerHTML = '<option value="">Elige un horario...</option>';
            slots.forEach(slot => {
                const opt = document.createElement('option');
                opt.value = slot;
                opt.textContent = slot;
                if (String(slot) === String(preselectSlot)) {
                    opt.selected = true;
                }
                timeSelect.appendChild(opt);
            });
            timeSelect.disabled = false;
        }

        document.querySelectorAll('.js-select-service').forEach(btn => {
            btn.addEventListener('click', async function () {
                const serviceId = this.dataset.serviceId;
                if (!serviceId || !serviceSelect) return;
                serviceSelect.value = serviceId;
                await loadTherapists('');
                bookingSection?.scrollIntoView({ behavior: 'smooth', block: 'start' });
            });
        });

        serviceSelect?.addEventListener('change', () => loadTherapists(''));
        therapistSelect?.addEventListener('change', () => loadSlots(''));
        dateInput?.addEventListener('change', () => loadSlots(''));

        if (serviceSelect?.value) {
            loadTherapists(oldTherapistId);
        }
    });
    </script>
</body>
</html>