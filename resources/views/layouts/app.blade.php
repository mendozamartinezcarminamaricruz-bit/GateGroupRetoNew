<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Gate Group Smart Execution</title>
    
    <!-- Bootstrap 5 CDN para diseño rápido -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" xintegrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Font Awesome para iconos (opcional, pero útil) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" xintegrity="sha512-SnH5qf70bWlq65uH5l5u0r+Lw5U5qX4mR0a5q+I1o3n3+w9+A7G+A4Hw3y+K4kQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Fuente elegante -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">

    <script src="https://unpkg.com/html5-qrcode"></script>

    <!-- Chart.js for data visualization -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

    <!-- Estilos de Livewire -->
    @livewireStyles
</head>
<body class="bg-light">

    <!-- Contenido inyectado por la vista específica (dashboard, packing-station, etc.) -->
    @yield('content') 

    <!-- Scripts de Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" xintegrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdhrA4Hw3Mv5k7Q1q6f" crossorigin="anonymous"></script>
    
    <!-- Scripts de Livewire -->
    @livewireScripts
</body>
</html>
