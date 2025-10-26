@extends('layouts.app')

@section('content')
<div class="container-fluid py-5">

    {{-- Header --}}
    <div class="text-center mb-5 bg-white p-4 rounded shadow-sm">
        <h1 class="display-4 text-primary fw-bold mb-2">
            <i class="bi bi-people-fill me-3"></i>Ranking de Empleados
        </h1>
        <p class="text-muted">Análisis de eficiencia basado en {{ number_format($totalRecords) }} tareas de {{ $totalEmployees }} empleados</p>
    </div>

    {{-- Stats Cards --}}
    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <div class="display-6 text-primary mb-2"><i class="bi bi-person-badge"></i></div>
                    <h3 class="display-5 fw-bold">{{ $totalEmployees }}</h3>
                    <p class="text-muted mb-0">Empleados Activos</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100 border-start border-success border-4">
                <div class="card-body text-center">
                    <div class="display-6 text-success mb-2"><i class="bi bi-trophy-fill"></i></div>
                    <h3 class="display-5 fw-bold">{{ $topPerformers->first()->employee_id }}</h3>
                    <p class="text-muted mb-0">Top Performer</p>
                    <small class="text-success fw-semibold">{{ $topPerformers->first()->accuracy_rate }}% accuracy</small>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <div class="display-6 text-info mb-2"><i class="bi bi-clipboard-check"></i></div>
                    <h3 class="display-5 fw-bold">{{ number_format($totalRecords) }}</h3>
                    <p class="text-muted mb-0">Tareas Completadas</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Charts Row --}}
    <div class="row g-4 mb-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0">
                    <h5 class="mb-0"><i class="bi bi-bar-chart-fill me-2 text-primary"></i>Top 10 Empleados - Velocidad de Empaque</h5>
                </div>
                <div class="card-body">
                    <canvas id="speedChart" height="300"></canvas>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0">
                    <h5 class="mb-0"><i class="bi bi-pie-chart-fill me-2 text-success"></i>Distribución de Precisión</h5>
                </div>
                <div class="card-body">
                    <canvas id="accuracyPieChart" height="300"></canvas>
                </div>
            </div>
        </div>
    </div>

    {{-- Ranking Table --}}
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="bi bi-list-ol me-2"></i>Ranking Completo de Empleados</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Posición</th>
                                    <th>Empleado</th>
                                    <th class="text-center">Tareas</th>
                                    <th class="text-center">Items Empacados</th>
                                    <th class="text-center">Velocidad (items/min)</th>
                                    <th class="text-center">Precisión</th>
                                    <th class="text-center">Retrabajos</th>
                                    <th class="text-center">Badge</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($ranking as $index => $employee)
                                <tr class="{{ $index < 3 ? 'table-success' : '' }}">
                                    <td class="fw-bold">
                                        @if($index === 0)
                                            <i class="bi bi-trophy-fill text-warning fs-5"></i> #1
                                        @elseif($index === 1)
                                            <i class="bi bi-trophy-fill text-secondary fs-5"></i> #2
                                        @elseif($index === 2)
                                            <i class="bi bi-trophy-fill text-danger fs-5"></i> #3
                                        @else
                                            #{{ $index + 1 }}
                                        @endif
                                    </td>
                                    <td><strong>{{ $employee->employee_id }}</strong></td>
                                    <td class="text-center">
                                        <span class="badge bg-dark">{{ $employee->total_tasks }}</span>
                                    </td>
                                    <td class="text-center">{{ number_format($employee->total_items) }}</td>
                                    <td class="text-center">
                                        <span class="badge bg-info">{{ round($employee->avg_speed, 2) }}</span>
                                    </td>
                                    <td class="text-center">
                                        @php
                                            $badgeClass = $employee->accuracy_rate >= 90 ? 'success' : ($employee->accuracy_rate >= 70 ? 'warning' : 'danger');
                                        @endphp
                                        <span class="badge bg-{{ $badgeClass }} px-3 py-2">{{ $employee->accuracy_rate }}%</span>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-{{ $employee->rework_count > 0 ? 'warning' : 'success' }}">
                                            {{ $employee->rework_count }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        @if($employee->accuracy_rate >= 95)
                                            <span class="badge bg-warning text-dark">
                                                <i class="bi bi-star-fill"></i> Elite
                                            </span>
                                        @elseif($employee->accuracy_rate >= 85)
                                            <span class="badge bg-primary">
                                                <i class="bi bi-award"></i> Pro
                                            </span>
                                        @elseif($employee->accuracy_rate >= 70)
                                            <span class="badge bg-success">
                                                <i class="bi bi-check-circle"></i> Good
                                            </span>
                                        @else
                                            <span class="badge bg-secondary">
                                                <i class="bi bi-mortarboard"></i> Training
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Speed Comparison Chart
    const speedCtx = document.getElementById('speedChart').getContext('2d');
    new Chart(speedCtx, {
        type: 'bar',
        data: {
            labels: [@foreach($topPerformers as $emp)'{{ $emp->employee_id }}',@endforeach],
            datasets: [{
                label: 'Velocidad (items/min)',
                data: [@foreach($topPerformers as $emp){{ round($emp->avg_speed, 2) }},@endforeach],
                backgroundColor: 'rgba(54, 162, 235, 0.8)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 2
            }, {
                label: 'Precisión (%)',
                data: [@foreach($topPerformers as $emp){{ $emp->accuracy_rate }},@endforeach],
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

    // Accuracy Distribution Pie Chart
    const accuracyPieCtx = document.getElementById('accuracyPieChart').getContext('2d');
    new Chart(accuracyPieCtx, {
        type: 'doughnut',
        data: {
            labels: [@foreach($accuracyDist as $dist)'{{ $dist->accuracy_score }}',@endforeach],
            datasets: [{
                data: [@foreach($accuracyDist as $dist){{ $dist->count }},@endforeach],
                backgroundColor: [
                    'rgba(75, 192, 192, 0.8)',
                    'rgba(255, 159, 64, 0.8)',
                    'rgba(255, 99, 132, 0.8)',
                ],
                borderColor: [
                    'rgba(75, 192, 192, 1)',
                    'rgba(255, 159, 64, 1)',
                    'rgba(255, 99, 132, 1)',
                ],
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'bottom' }
            }
        }
    });
});
</script>
@endsection
