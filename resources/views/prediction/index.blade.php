@extends('layouts.app')

@section('content')
<div class="container-fluid py-5">

    {{-- Header --}}
    <div class="text-center mb-5 bg-white p-4 rounded shadow-sm">
        <h1 class="display-4 text-primary fw-bold mb-2">
            <i class="bi bi-graph-up-arrow me-3"></i>Predicción de Consumo
        </h1>
        <p class="text-muted">Análisis inteligente basado en {{ number_format($totalRecords) }} registros históricos de {{ $totalFlights }} vuelos</p>
    </div>

    {{-- Financial Impact Cards --}}
    <div class="row g-4 mb-5">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100 border-start border-danger border-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h6 class="text-muted text-uppercase mb-2">Desperdicio Total Detectado</h6>
                            <h2 class="display-4 fw-bold text-danger mb-0">${{ number_format($totalWasteCost, 2) }}</h2>
                            <p class="text-muted mb-0">Basado en productos no consumidos</p>
                        </div>
                        <div class="bg-danger bg-opacity-10 p-3 rounded">
                            <i class="bi bi-trash3 text-danger" style="font-size: 2rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100 border-start border-success border-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h6 class="text-muted text-uppercase mb-2">Ahorros Potenciales (70%)</h6>
                            <h2 class="display-4 fw-bold text-success mb-0">${{ number_format($potentialSavings, 2) }}</h2>
                            <p class="text-muted mb-0">Con predicciones optimizadas</p>
                        </div>
                        <div class="bg-success bg-opacity-10 p-3 rounded">
                            <i class="bi bi-piggy-bank text-success" style="font-size: 2rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Charts Row 1 --}}
    <div class="row g-4 mb-4">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0">
                    <h5 class="mb-0"><i class="bi bi-bar-chart-fill me-2 text-primary"></i>Consumo por Tipo de Vuelo</h5>
                </div>
                <div class="card-body">
                    <canvas id="flightTypeChart" height="300"></canvas>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0">
                    <h5 class="mb-0"><i class="bi bi-pie-chart-fill me-2 text-danger"></i>Desperdicio por Tipo de Vuelo</h5>
                </div>
                <div class="card-body">
                    <canvas id="wasteChart" height="300"></canvas>
                </div>
            </div>
        </div>
    </div>

    {{-- Charts Row 2 --}}
    <div class="row g-4 mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0">
                    <h5 class="mb-0"><i class="bi bi-trophy-fill me-2 text-warning"></i>Top 10 Productos Más Consumidos</h5>
                </div>
                <div class="card-body">
                    <canvas id="topConsumedChart" height="100"></canvas>
                </div>
            </div>
        </div>
    </div>

    {{-- Charts Row 3 --}}
    <div class="row g-4 mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-exclamation-triangle-fill me-2 text-danger"></i>Top 10 Productos con Mayor Desperdicio</h5>
                    <span class="badge bg-danger">Oportunidad de optimización</span>
                </div>
                <div class="card-body">
                    <canvas id="highWasteChart" height="100"></canvas>
                </div>
            </div>
        </div>
    </div>

    {{-- Predictor Tool --}}
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm bg-gradient" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                <div class="card-body text-black text-center py-5">
                    <h3 class="fw-bold mb-3">¿Necesitas generar un manifiesto optimizado?</h3>
                    <p class="mb-4">Usa nuestro predictor inteligente para obtener recomendaciones basadas en datos históricos</p>
                    <a href="{{ route('prediction.predict') }}" class="btn btn-dark btn-lg px-5">
                        <i class="bi bi-magic me-2"></i>Generar Predicción
                    </a>
                </div>
            </div>
        </div>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Flight Type Consumption Chart
    const flightTypeCtx = document.getElementById('flightTypeChart').getContext('2d');
    new Chart(flightTypeCtx, {
        type: 'bar',
        data: {
            labels: [@foreach($byFlightType as $type)'{{ ucfirst($type->flight_type) }}',@endforeach],
            datasets: [{
                label: 'Total Consumido',
                data: [@foreach($byFlightType as $type){{ $type->total_consumed }},@endforeach],
                backgroundColor: 'rgba(54, 162, 235, 0.8)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 2
            }, {
                label: 'Vuelos Registrados',
                data: [@foreach($byFlightType as $type){{ $type->flight_count * 100 }},@endforeach],
                backgroundColor: 'rgba(75, 192, 192, 0.8)',
                borderColor: 'rgba(75, 192, 192, 1)',
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'top' },
                title: { display: false }
            },
            scales: {
                y: { beginAtZero: true }
            }
        }
    });

    // Waste Pie Chart
    const wasteCtx = document.getElementById('wasteChart').getContext('2d');
    new Chart(wasteCtx, {
        type: 'doughnut',
        data: {
            labels: [@foreach($byFlightType as $type)'{{ ucfirst($type->flight_type) }}',@endforeach],
            datasets: [{
                label: 'Desperdicio',
                data: [@foreach($byFlightType as $type){{ $type->total_waste }},@endforeach],
                backgroundColor: [
                    'rgba(255, 99, 132, 0.8)',
                    'rgba(255, 159, 64, 0.8)',
                    'rgba(255, 205, 86, 0.8)',
                ],
                borderColor: [
                    'rgba(255, 99, 132, 1)',
                    'rgba(255, 159, 64, 1)',
                    'rgba(255, 205, 86, 1)',
                ],
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'right' },
                title: { display: false }
            }
        }
    });

    // Top Consumed Products Chart
    const topConsumedCtx = document.getElementById('topConsumedChart').getContext('2d');
    new Chart(topConsumedCtx, {
        type: 'bar',
        data: {
            labels: [@foreach($topConsumed as $product)'{{ $product->product_name }}',@endforeach],
            datasets: [{
                label: 'Total Consumido',
                data: [@foreach($topConsumed as $product){{ $product->total_consumed }},@endforeach],
                backgroundColor: 'rgba(75, 192, 192, 0.8)',
                borderColor: 'rgba(75, 192, 192, 1)',
                borderWidth: 2
            }]
        },
        options: {
            indexAxis: 'y',
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                title: { display: false }
            },
            scales: {
                x: { beginAtZero: true }
            }
        }
    });

    // High Waste Products Chart
    const highWasteCtx = document.getElementById('highWasteChart').getContext('2d');
    new Chart(highWasteCtx, {
        type: 'bar',
        data: {
            labels: [@foreach($highWaste as $product)'{{ $product->product_name }}',@endforeach],
            datasets: [{
                label: 'Unidades Desperdiciadas',
                data: [@foreach($highWaste as $product){{ $product->total_waste }},@endforeach],
                backgroundColor: 'rgba(255, 99, 132, 0.8)',
                borderColor: 'rgba(255, 99, 132, 1)',
                borderWidth: 2
            }, {
                label: 'Costo del Desperdicio ($)',
                data: [@foreach($highWaste as $product){{ $product->total_waste_cost }},@endforeach],
                backgroundColor: 'rgba(255, 159, 64, 0.8)',
                borderColor: 'rgba(255, 159, 64, 1)',
                borderWidth: 2
            }]
        },
        options: {
            indexAxis: 'y',
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'top' },
                title: { display: false }
            },
            scales: {
                x: { beginAtZero: true }
            }
        }
    });
});
</script>

<style>
.transition-hover {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.transition-hover:hover {
    transform: translateY(-5px);
    box-shadow: 0 1rem 3rem rgba(0,0,0,.175) !important;
}

.bg-gradient {
    position: relative;
    overflow: hidden;
}

.bg-gradient::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(135deg, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0) 100%);
    pointer-events: none;
}
</style>
@endsection
