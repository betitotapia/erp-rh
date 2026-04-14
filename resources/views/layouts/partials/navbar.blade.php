<nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Botón hamburguesa -->
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#" role="button">
                <i class="fas fa-bars"></i>
            </a>
        </li>
        <li class="nav-item d-none d-sm-inline-block">
            <a href="{{ url('/') }}" class="nav-link">Inicio</a>
        </li>
    </ul>

    <!-- 🔹 Lado derecho (usuario logueado) -->
    <ul class="navbar-nav ml-auto">

        @auth
            <!-- Menú desplegable de usuario -->
            <li class="nav-item dropdown">

                <a class="nav-link" data-toggle="dropdown" href="#">
                    <!-- Avatar circular -->
                    <span class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center"
                          style="width: 32px; height: 32px;">
                        <i class="fas fa-user"></i>
                    </span>

                    <!-- Nombre -->
                    <span class="ml-2 d-none d-md-inline">
                        {{ auth()->user()->name }}
                    </span>
                </a>

                <div class="dropdown-menu dropdown-menu-right">

                    <h6 class="dropdown-header">
                        {{ auth()->user()->name }}<br>
                        <small>{{ auth()->user()->email }}</small>
                    </h6>

                    <div class="dropdown-divider"></div>

                    <!-- Ir al perfil -->
                    <a href="{{ route('profile.edit') }}" class="dropdown-item">
                        <i class="fas fa-id-badge mr-2"></i> Perfil
                    </a>

                    <div class="dropdown-divider"></div>

                    <!-- Logout -->
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="dropdown-item text-danger">
                            <i class="fas fa-sign-out-alt mr-2"></i> Salir
                        </button>
                    </form>

                </div>
            </li>
        @endauth

    </ul>
</nav>
