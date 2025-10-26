@extends('layouts.app')

@section('content')
<div class="container-fluid py-5" style="background: transparent;">

    <!-- Header -->
    <div class="text-center mb-5 bg-white p-4 rounded shadow-sm">
        <h1 class="display-4 text-primary fw-bold mb-2">
            <i class="bi bi-box-seam me-3"></i>SKUs Registrados
        </h1>
        <p class="lead mb-0">Lista de todos los productos escaneados y registrados en el sistema</p>
    </div>

    <!-- Estadísticas -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card bg-primary text-white shadow">
                <div class="card-body text-center">
                    <h3 class="display-4 fw-bold">{{ $packedItems->count() }}</h3>
                    <p class="mb-0"><i class="bi bi-boxes me-2"></i>Total de Productos</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-success text-white shadow">
                <div class="card-body text-center">
                    <h3 class="display-4 fw-bold">{{ $packedItems->where('fecha_caducidad', '>=', now())->count() }}</h3>
                    <p class="mb-0"><i class="bi bi-check-circle me-2"></i>Productos Vigentes</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-danger text-white shadow">
                <div class="card-body text-center">
                    <h3 class="display-4 fw-bold">{{ $packedItems->where('fecha_caducidad', '<', now())->count() }}</h3>
                    <p class="mb-0"><i class="bi bi-exclamation-triangle me-2"></i>Productos Caducados</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabla de SKUs -->
    <div class="card shadow-sm border-0">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0"><i class="bi bi-table me-2"></i>Detalle de Productos</h4>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th class="text-center">#</th>
                            <th><i class="bi bi-upc-scan me-2"></i>SKU</th>
                            <th><i class="bi bi-calendar-event me-2"></i>Fecha de Caducidad</th>
                            <th><i class="bi bi-calendar-plus me-2"></i>Fecha de Registro</th>
                            <th><i class="bi bi-person me-2"></i>Usuario</th>
                            <th><i class="bi bi-file-text me-2"></i>Descripción</th>
                            <th class="text-center"><i class="bi bi-flag me-2"></i>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($packedItems as $item)
                        <tr>
                            <td class="text-center fw-bold">{{ $loop->iteration }}</td>
                            <td class="fw-bold text-primary">{{ $item->sku }}</td>
                            <td>
                                @if($item->fecha_caducidad)
                                    {{ \Carbon\Carbon::parse($item->fecha_caducidad)->format('d/m/Y') }}
                                @else
                                    <span class="text-muted">No especificada</span>
                                @endif
                            </td>
                            <td>{{ $item->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                @if($item->user_id)
                                    <i class="bi bi-person-check-fill text-success me-1"></i>Usuario #{{ $item->user_id }}
                                @else
                                    <span class="text-muted"><i class="bi bi-person-x me-1"></i>No asignado</span>
                                @endif
                            </td>
                            <td>{{ $item->descripcion ?? '-' }}</td>
                            <td class="text-center">
                                @if($item->fecha_caducidad)
                                    @php
                                        $fechaCaducidad = \Carbon\Carbon::parse($item->fecha_caducidad);
                                        $hoy = \Carbon\Carbon::now();
                                        $diasRestantes = $hoy->diffInDays($fechaCaducidad, false);
                                    @endphp

                                    @if($diasRestantes < 0)
                                        <span class="badge bg-danger px-3 py-2">
                                            <i class="bi bi-x-circle me-1"></i>Caducado
                                        </span>
                                    @elseif($diasRestantes <= 7)
                                        <span class="badge bg-warning text-dark px-3 py-2">
                                            <i class="bi bi-exclamation-triangle me-1"></i>Por Vencer ({{ abs($diasRestantes) }} días)
                                        </span>
                                    @else
                                        <span class="badge bg-success px-3 py-2">
                                            <i class="bi bi-check-circle me-1"></i>Vigente ({{ $diasRestantes }} días)
                                        </span>
                                    @endif
                                @else
                                    <span class="badge bg-secondary px-3 py-2">Sin fecha</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <i class="bi bi-inbox display-1 text-muted"></i>
                                <p class="text-muted mt-3 fs-5">No hay productos registrados aún</p>
                                <a href="{{ route('dashboard') }}" class="btn btn-primary mt-3">
                                    <i class="bi bi-plus-circle me-2"></i>Ir a Escanear Productos
                                </a>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Botón de Volver -->
    <div class="text-center mt-5">
        <a href="{{ route('dashboard') }}" class="btn btn-outline-light btn-lg shadow-lg" style="background: rgba(255,255,255,0.1); border-color: white; color: black;">
            <i class="bi bi-arrow-left me-2"></i>Volver al Dashboard
        </a>
    </div>

</div>

<style>
.table-hover tbody tr:hover {
    background-color: rgba(0, 123, 255, 0.1);
}

.card {
    transition: transform 0.2s;
}

.card:hover {
    transform: translateY(-5px);
}
</style>
@endsection
