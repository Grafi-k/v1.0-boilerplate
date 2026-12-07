<!-- Navigation -->
@if (auth()->user()->role === 'admin')
    <h6 class="navbar-heading text-muted">Gestionar datos</h6>
@endif

<ul class="navbar-nav gfk-nav">
    <li class="nav-item">
        <a class="nav-link {{ request()->is('home') ? 'active' : '' }}" href="{{ url('/home') }}">
            <i class="ni ni-tv-2 text-primary"></i>
            <span class="nav-link-text">Dashboard</span>
        </a>
    </li>

    @if (auth()->user()->role === 'admin')
        <li class="nav-item">
            <a class="nav-link {{ request()->is('specialties*') ? 'active' : '' }}" href="{{ url('/specialties') }}">
                <i class="ni ni-planet text-blue"></i>
                <span class="nav-link-text">Especialidades</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->is('doctors*') ? 'active' : '' }}" href="{{ url('/doctors') }}">
                <i class="ni ni-single-02 text-orange"></i>
                <span class="nav-link-text">Médicos</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->is('patients*') ? 'active' : '' }}" href="{{ url('/patients') }}">
                <i class="ni ni-satisfied text-info"></i>
                <span class="nav-link-text">Pacientes</span>
            </a>
        </li>
         <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('services.*') ? 'active' : '' }}" href="{{ route('services.index') }}">
                <i class="ni ni-collection text-info"></i>
                <span class="nav-link-text">Servicios</span>
            </a>
        </li>
    @endif

    @if (auth()->user()->role === 'doctor')
        <li class="nav-item">
            <a class="nav-link {{ request()->is('schedule*') ? 'active' : '' }}" href="{{ url('/schedule') }}">
                <i class="ni ni-calendar-grid-58 text-green"></i>
                <span class="nav-link-text">Mis Horarios</span>
            </a>
        </li>
    @endif

    @if (auth()->user()->role === 'patient')
        <li class="nav-item">
            <a class="nav-link {{ request()->is('appointments/create') ? 'active' : '' }}" href="{{ url('/appointments/create') }}">
                <i class="ni ni-fat-add text-success"></i>
                <span class="nav-link-text">Reservar Cita</span>
            </a>
        </li>
    @endif

    <li class="nav-item">
        <a class="nav-link {{ (request()->is('appointments') || request()->is('appointments/*/edit')) ? 'active' : '' }}" href="{{ url('/appointments') }}">
            <i class="ni ni-time-alarm text-indigo"></i>
            <span class="nav-link-text">
                {{ auth()->user()->role === 'patient' ? 'Mis Citas' : 'Citas' }}
            </span>
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link {{ request()->is('appointments/calendar') ? 'active' : '' }}" href="{{ url('/appointments/calendar') }}">
            <i class="ni ni-calendar-grid-58 text-purple"></i>
            <span class="nav-link-text">Calendario</span>
        </a>
    </li>

    <li class="nav-item mt-2">
        <a class="nav-link" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('formLogout').submit();">
            <i class="ni ni-key-25 text-pink"></i>
            <span class="nav-link-text">Cerrar sesión</span>
        </a>
        <form action="{{ route('logout') }}" method="POST" style="display: none;" id="formLogout">
            @csrf
        </form>
    </li>
</ul>

@if (auth()->user()->role === 'admin')
    <!-- Divider -->
    <hr class="my-3">
    <!-- Heading -->
    <h6 class="navbar-heading text-muted">Reportes</h6>
    <!-- Navigation -->
    <ul class="navbar-nav gfk-nav mb-md-3">
        @if (auth()->user()->role === 'admin')
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('pos.index') ? 'active' : '' }}" href="{{ route('pos.index') }}">
            <i class="ni ni-cart text-primary"></i>
            <span class="nav-link-text">Caja / POS</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('pos.commissions') ? 'active' : '' }}" href="{{ route('pos.commissions') }}">
            <i class="ni ni-chart-bar-32 text-success"></i>
            <span class="nav-link-text">Ventas y Comisiones</span>
        </a>
    </li>
@endif
        <li class="nav-item">
            <a class="nav-link disabled" href="#" tabindex="-1" aria-disabled="true">
                <i class="ni ni-sound-wave text-yellow"></i>
                <span class="nav-link-text">Frecuencia de citas</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link disabled" href="#" tabindex="-1" aria-disabled="true">
                <i class="ni ni-spaceship text-red"></i>
                <span class="nav-link-text">Médicos más activos</span>
            </a>
        </li>

    </ul>
@endif

<style>
    .gfk-nav .nav-link {
        border-radius: 0.5rem;
        margin: 0.15rem 0.75rem;
        padding: 0.65rem 0.9rem;
        font-weight: 500;
        transition: all 0.15s ease;
    }
    .gfk-nav .nav-link:hover:not(.disabled) {
        background-color: rgba(94, 114, 228, 0.08);
    }
    .gfk-nav .nav-link.active {
        background-color: rgba(94, 114, 228, 0.14) !important;
        color: #5e72e4 !important;
        font-weight: 700 !important;
    }
    .gfk-nav .nav-link.disabled {
        opacity: 0.5;
        pointer-events: none;
    }
</style>