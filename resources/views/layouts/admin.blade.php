<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'ERP RH')</title>

    {{-- CSS de AdminLTE y FontAwesome --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@5.15.4/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">

    {{-- Tus assets de Vite (Tailwind, Alpine, etc.) --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
<style>
    /* Fondo del sidebar */
    .main-sidebar {
        background-color: #0762ebff !important;  /* el azul que quieras */
    }

    /* Para que el texto se vea blanco y los íconos también */
    .main-sidebar .nav-link,
    .main-sidebar .brand-text,
    .main-sidebar .nav-icon {
        color: #ffffffff !important;
        font-size: 1.3em;
    }

    /* En hover un poco más claro */
    .main-sidebar .nav-link:hover {
        background-color: rgba(3, 53, 99, 0.97) !important;
    }

    /* Item activo más oscuro */
    .nav-sidebar .nav-link.active {
        background-color: #053986ff !important;
        color: #ffffffff !important;
    }
</style>

</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">

    {{-- NAVBAR --}}
    @include('layouts.partials.navbar')

    {{-- SIDEBAR --}}
    @include('layouts.partials.sidebar')

    {{-- CONTENIDO PRINCIPAL --}}
   <div class="content-wrapper">
    <section class="content pt-3">
        <div class="container-fluid">
            <div class="row justify-content-center">
                <div class="col-12 col-xl-11">
                    @yield('content')
                </div>
            </div>
        </div>
    </section>
</div>
</div>
    </div> {{-- cierre de .wrapper --}}
    @stack('scripts')

    {{-- JS de jQuery, Bootstrap y AdminLTE --}}
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>

</body>
</html>
