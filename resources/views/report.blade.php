@extends('layouts.app')

@section('content')
<div class="container-fluid py-5" style="background: transparent;">

    <div class="text-center mb-5 bg-white p-4 rounded shadow-sm">
        <h1 class="display-4 text-primary fw-bold mb-2">
            <i class="bi bi-trophy-fill text-warning me-3"></i>Reporte de Eficiencia
        </h1>
        <h3 class="text-primary">Vuelo {{ $manifest->flight_number }}</h3>
        <span class="badge bg-success fs-5 px-4 py-2 rounded-pill mt-2">
            <i class="bi bi-check-circle-fill me-2"></i>COMPLETADO
        </span>
    </div>

    <!-- Métricas Principales -->
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white shadow h-100">
                <div class="card-body text-center">
                    <i class="bi bi-clock-fill display-4 mb-3"></i>
                    <h2 class="display-5 fw-bold">{{ $timeTaken }} min</h2>
                    <p class="mb-0">Tiempo Total</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white shadow h-100">
                <div class="card-body text-center">
                    <i class="bi bi-percent display-4 mb-3"></i>
                    <h2 class="display-5 fw-bold">{{ $accuracy }}%</h2>
                    <p class="mb-0">Precisión</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white shadow h-100">
                <div class="card-body text-center">
                    <i class="bi bi-boxes display-4 mb-3"></i>
                    <h2 class="display-5 fw-bold">{{ $totalScans }}</h2>
                    <p class="mb-0">Total Escaneos</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-danger text-white shadow h-100">
                <div class="card-body text-center">
                    <i class="bi bi-exclamation-triangle-fill display-4 mb-3"></i>
                    <h2 class="display-5 fw-bold">{{ $errorsDetected }}</h2>
                    <p class="mb-0">Errores Detectados</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Detalle de Rendimiento -->
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-primary text-white text-center">
                    <h4 class="mb-0"><i class="bi bi-graph-up me-2"></i>Evaluación de Rendimiento</h4>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between align-items-center fs-5">
                            <span><i class="bi bi-check-circle text-success me-2"></i>Escaneos Correctos:</span>
                            <span class="badge bg-success px-3 py-2">{{ $correctScans }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center fs-5">
                            <span><i class="bi bi-x-circle text-danger me-2"></i>Errores Corregidos por Sistema:</span>
                            <span class="badge bg-danger px-3 py-2">{{ $errorsDetected }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center fs-5">
                            <span><i class="bi bi-speedometer2 text-info me-2"></i>Velocidad Promedio:</span>
                            <span class="badge bg-info px-3 py-2">
                                @if($timeTaken > 0)
                                    {{ round($totalScans / $timeTaken, 1) }} items/min
                                @else
                                    N/A
                                @endif
                            </span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center fs-4 bg-light">
                            <span class="fw-bold"><i class="bi bi-award text-warning me-2"></i>Calificación Final:</span>
                            <span class="badge {{ $accuracy >= 90 ? 'bg-success' : ($accuracy >= 70 ? 'bg-warning' : 'bg-danger') }} px-4 py-3 fs-5">
                                @if($accuracy >= 90)
                                    EXCELENTE
                                @elseif($accuracy >= 70)
                                    BUENO
                                @else
                                    NECESITA MEJORAR
                                @endif
                            </span>
                        </li>
                    </ul>
                </div>
                <div class="card-footer text-center text-muted">
                    <i class="bi bi-info-circle me-2"></i>
                    Sistema de Real-Time Error Detection + Employee Efficiency Metrics
                </div>
            </div>
        </div>
    </div>

    <!-- Análisis de Beneficios -->
    <div class="row mt-5">
        <div class="col-lg-10 mx-auto">
            <div class="card border-primary">
                <div class="card-header bg-light">
                    <h5 class="mb-0"><i class="bi bi-lightbulb-fill text-warning me-2"></i>Beneficios del Sistema</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="text-primary"><i class="bi bi-shield-check me-2"></i>Real-Time Error Detection:</h6>
                            <ul>
                                <li>Detección de productos duplicados</li>
                                <li>Validación contra manifiesto de vuelo</li>
                                <li>Alertas visuales y sonoras inmediatas</li>
                                <li>Prevención de errores costosos</li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-success"><i class="bi bi-people-fill me-2"></i>Employee Efficiency:</h6>
                            <ul>
                                <li>Métricas objetivas de rendimiento</li>
                                <li>Reducción de curva de aprendizaje</li>
                                <li>Feedback en tiempo real</li>
                                <li>Gamificación para engagement</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="text-center mt-5">
        <a href="{{ route('dashboard') }}" class="btn btn-primary btn-lg shadow-lg px-5 py-3">
            <i class="bi bi-arrow-left me-2"></i>Volver al Dashboard
        </a>
    </div>
</div>
@endsection
