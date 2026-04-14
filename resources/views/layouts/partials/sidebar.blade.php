<aside class="main-sidebar sidebar-dark-navy elevation-4">

    {{-- Logo de la aplicación --}}

    <a href="{{ url('/') }}" class="brand-link">
        <span class="brand-text font-weight-light">ERP RH</span>
    </a>

    <div class="sidebar">
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">

                <li class="nav-item">
                    <a href="{{ route('departaments.index') }}"
                    class="nav-link {{ request()->routeIs('departaments.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-building"></i>
                        <p>Departamentos</p>
                    </a>
                </li>
                 <li class="nav-item">
                            <a href="{{ route('commissions.index') }}"
                            class="nav-link {{ request()->routeIs('commissions.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-briefcase"></i>
                                <p>Comisiones</p>
                            </a>
                        </li>
                               
                <li class="nav-item">
                    <a href="{{ route('positions.index') }}"
                    class="nav-link {{ request()->routeIs('positions.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-briefcase"></i>
                        <p>Puestos</p>
                    </a>
                </li>
                
               <li class="nav-item {{ request()->routeIs('employees.*') ? 'menu-open' : '' }}">
                        <a href="#" class="nav-link {{ request()->routeIs('employees.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-users"></i>
                            <p>
                                Empleados
                                <i class="right fas fa-angle-left"></i>
                            </p>
                        </a>

                        <ul class="nav nav-treeview">
                            {{-- Lista --}}
                            <li class="nav-item">
                                <a href="{{ route('employees.index') }}"
                                class="nav-link {{ request()->routeIs('employees.index') ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Lista</p>
                                </a>
                            </li>

                            {{-- Nuevo empleado --}}
                            <li class="nav-item">
                                <a href="{{ route('employees.create') }}"
                                class="nav-link {{ request()->routeIs('employees.create') ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Nuevo empleado</p>
                                </a>
                            </li>
                        </ul>
                    </li>
                    @can('viewAny', \App\Models\User::class)
                        {{-- si más adelante usas policies --}}
                        @endcan

                        <li class="nav-item">
                            <a href="{{ route('users.index') }}"
                            class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-user-cog"></i>
                                <p>Usuarios</p>
                            </a>
                        </li>
                        

                {{-- Más adelante: Empleados, Asistencias, Vacaciones, Nómina, etc. --}}
            </ul>
        </nav>
    </div>

</aside>
