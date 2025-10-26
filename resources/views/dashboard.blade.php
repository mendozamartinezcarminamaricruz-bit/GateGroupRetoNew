@extends('layouts.app')

@section('content')
<div class="container py-5">

    <div class="text-center mb-5 bg-white p-4 rounded shadow-sm">
        <h1 class="display-4 text-primary fw-bold mb-2">Smart Execution</h1>
        <div class="mt-3">
            <a href="{{ route('employees.index') }}" class="btn btn-outline-success me-2">
                <i class="bi bi-people-fill me-2"></i>Ranking de Empleados
            </a>
            <a href="{{ route('prediction.index') }}" class="btn btn-outline-primary me-2">
                <i class="bi bi-graph-up-arrow me-2"></i>Predicción de Consumo
            </a>
            <a href="{{ route('expiration.index') }}" class="btn btn-outline-danger me-2">
                <i class="bi bi-calendar-x-fill me-2"></i>Gestión de Caducidades
            </a>
            <a href="{{ route('skus.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-upc-scan me-2"></i>Historial de SKUs
            </a>
        </div>
    </div>

    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
        @forelse($manifests as $manifest)
        <div class="col">
            <div class="card h-100 shadow-sm border-0 transition-hover">
                <div class="card-body d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <h5 class="card-title text-dark">
                            <i class="bi bi-airplane-fill me-2 text-info"></i> Vuelo {{ $manifest->flight_number }}
                        </h5>
                        @php
                        $statusClass = [
                        'pendiente' => 'text-bg-warning',
                        'en progreso' => 'text-bg-info',
                        'completado' => 'text-bg-success',
                        ][$manifest->status] ?? 'text-bg-secondary';
                        @endphp
                        <span class="badge {{ $statusClass }} rounded-pill text-uppercase">
                            {{ ucfirst($manifest->status) }}
                        </span>
                    </div>

                    <p class="card-text text-muted small mb-4">
                        Manifiesto listo para ser procesado en la estación de empaque.
                    </p>

                    <div class="mt-auto">
                        <a href="{{ route('packing.station', $manifest) }}" class="btn btn-primary w-100">
                            <i class="bi bi-box-seam-fill me-2"></i> Iniciar
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="alert alert-info text-center shadow-sm" role="alert">
                <h4 class="alert-heading">¡No hay tareas pendientes!</h4>
                <p>No se encontraron manifiestos de vuelo disponibles para empaque asistido. Por favor, asegúrate de que el proceso de generación se haya ejecutado (¡Ejecuta el seeder!).</p>
            </div>
        </div>
        @endforelse
    </div>
</div>
@endsection