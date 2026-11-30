<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Seguimiento de Documento</title>

    <!-- 1. Estilos de AdminLTE y FontAwesome -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <!-- 2. Aquí se inyectan tus CSS adicionales (Select2, Livewire, etc.) -->
    @yield('css')
</head>

{{-- La clase 'layout-top-nav' le dice a AdminLTE que NO use sidebar --}}

<body class="hold-transition layout-top-nav">
    <div class="wrapper">

        <!-- Navbar simple superior -->
        <nav class="main-header navbar navbar-expand-md navbar-light navbar-white">
            <div class="container">
                <a href="{{ url('/') }}" class="navbar-brand">
                    <i class="fas fa-file-search text-primary"></i>
                    <span class="brand-text font-weight-light">Seguimiento Documentario</span>
                </a>
            </div>
        </nav>

        <!-- Contenido Principal -->
        <div class="content-wrapper">
            <div class="content-header">
                <div class="container">
                    @yield('content_header')
                </div>
            </div>

            <section class="content">
                <div class="container">
                    @yield('content')
                </div>
            </section>
        </div>

        <!-- Footer simple -->
        <footer class="main-footer">
            <div class="container">
                <div class="float-right d-none d-sm-block">
                    <b>Versión</b> 1.0
                </div>
                <strong>Sistema Documentario &copy; {{ date('Y') }}</strong>
            </div>
        </footer>
    </div>

    <!-- 3. SCRIPTS OBLIGATORIOS (En este orden exacto) -->
    <!-- jQuery (Requerido por Select2, Knob, SweetAlert y AdminLTE) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Bootstrap 4 Bundle (Requerido para el colapso de cards, modales, etc.) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- AdminLTE App -->
    <script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>

    <!-- 4. Aquí se inyectan tus scripts personalizados (Knob, Select2, Livewire, etc.) -->
    @yield('js')
</body>

</html>
