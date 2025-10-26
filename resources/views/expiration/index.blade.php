@extends('layouts.app')

@section('content')
<div class="container py-5">

    {{-- Header --}}
    <div class="text-center mb-5 bg-white p-4 rounded shadow-sm">
        <h1 class="display-4 text-primary fw-bold mb-2">
            <i class="bi bi-calendar-x me-3"></i>Gestión de Caducidades
        </h1>
        <p class="text-muted">Monitoreo en tiempo real de fechas de expiración de productos</p>
    </div>

    {{-- Statistics Cards --}}
    <div class="row g-4 mb-5">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <div class="display-6 text-secondary mb-2">
                        <i class="bi bi-box-seam"></i>
                    </div>
                    <h3 class="display-5 fw-bold text-dark">{{ $stats['total'] }}</h3>
                    <p class="text-muted mb-0">Total Productos</p>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100 border-start border-danger border-4">
                <div class="card-body text-center">
                    <div class="display-6 text-danger mb-2">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                    </div>
                    <h3 class="display-5 fw-bold text-danger">{{ $stats['expired'] }}</h3>
                    <p class="text-muted mb-1">Productos Vencidos</p>
                    <small class="text-danger fw-semibold">{{ $stats['total_quantity_expired'] }} unidades</small>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100 border-start border-warning border-4">
                <div class="card-body text-center">
                    <div class="display-6 text-warning mb-2">
                        <i class="bi bi-hourglass-split"></i>
                    </div>
                    <h3 class="display-5 fw-bold text-warning">{{ $stats['critical'] }}</h3>
                    <p class="text-muted mb-1">Críticos (1-3 días)</p>
                    <small class="text-warning fw-semibold">{{ $stats['total_quantity_critical'] }} unidades</small>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100 border-start border-info border-4">
                <div class="card-body text-center">
                    <div class="display-6 text-info mb-2">
                        <i class="bi bi-clock-history"></i>
                    </div>
                    <h3 class="display-5 fw-bold text-info">{{ $stats['soon_to_expire'] }}</h3>
                    <p class="text-muted mb-0">Próximos a Vencer</p>
                    <small class="text-info">(4-7 días)</small>
                </div>
            </div>
        </div>
    </div>

    {{-- Alert for products needing attention --}}
    @if($stats['needs_attention'] > 0)
    <div class="alert alert-warning shadow-sm border-0 mb-5" role="alert">
        <div class="d-flex align-items-center">
            <i class="bi bi-exclamation-circle-fill fs-2 me-3"></i>
            <div>
                <h5 class="alert-heading mb-1">¡Acción Requerida!</h5>
                <p class="mb-0">Hay <strong>{{ $stats['needs_attention'] }} productos</strong> que requieren atención inmediata (vencidos, críticos o próximos a vencer).</p>
            </div>
        </div>
    </div>
    @endif

    {{-- Products Needing Attention Table --}}
    @if($needsAttention->count() > 0)
    <div class="card border-0 shadow-sm mb-5">
        <div class="card-header bg-danger text-white">
            <h5 class="mb-0">
                <i class="bi bi-alarm-fill me-2"></i>Productos que Requieren Atención Inmediata
            </h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>ID Producto</th>
                            <th>Nombre</th>
                            <th>LOT</th>
                            <th>Fecha Caducidad</th>
                            <th>Días Restantes</th>
                            <th>Cantidad</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($needsAttention as $product)
                        <tr class="align-middle">
                            <td><code class="text-dark">{{ $product->product_id }}</code></td>
                            <td>
                                <strong>{{ $product->product_name }}</strong>
                                @if($product->weight_or_volume)
                                <br><small class="text-muted">{{ $product->weight_or_volume }}</small>
                                @endif
                            </td>
                            <td><span class="badge bg-secondary">{{ $product->lot_number }}</span></td>
                            <td>{{ $product->expiry_date->format('d/m/Y') }}</td>
                            <td>
                                @if($product->days_until_expiry < 0)
                                    <span class="badge bg-danger">Vencido hace {{ abs($product->days_until_expiry) }} días</span>
                                @else
                                    <span class="badge bg-{{ $product->status_badge_class }}">{{ $product->days_until_expiry }} días</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-dark fs-6">{{ $product->quantity }} unidades</span>
                            </td>
                            <td>
                                <span class="badge bg-{{ $product->status_badge_class }} text-uppercase px-3 py-2">
                                    {{ $product->status_label }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif

    {{-- Tabs for product categories --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white">
            <ul class="nav nav-tabs card-header-tabs" id="productTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="all-tab" data-bs-toggle="tab" data-bs-target="#all" type="button">
                        Todos ({{ $stats['total'] }})
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link text-danger" id="expired-tab" data-bs-toggle="tab" data-bs-target="#expired" type="button">
                        <i class="bi bi-x-circle-fill"></i> Vencidos ({{ $stats['expired'] }})
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link text-warning" id="critical-tab" data-bs-toggle="tab" data-bs-target="#critical" type="button">
                        <i class="bi bi-exclamation-triangle-fill"></i> Críticos ({{ $stats['critical'] }})
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link text-info" id="soon-tab" data-bs-toggle="tab" data-bs-target="#soon" type="button">
                        <i class="bi bi-clock"></i> Próximos ({{ $stats['soon_to_expire'] }})
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link text-success" id="valid-tab" data-bs-toggle="tab" data-bs-target="#valid" type="button">
                        <i class="bi bi-check-circle-fill"></i> Vigentes ({{ $stats['valid'] }})
                    </button>
                </li>
            </ul>
        </div>
        <div class="card-body">
            <div class="tab-content" id="productTabsContent">
                {{-- All Products Tab --}}
                <div class="tab-pane fade show active" id="all" role="tabpanel">
                    @include('expiration.partials.product-table', ['products' => $expiredProducts->concat($criticalProducts)->concat($soonToExpireProducts)->concat($validProducts)])
                </div>

                {{-- Expired Products Tab --}}
                <div class="tab-pane fade" id="expired" role="tabpanel">
                    @include('expiration.partials.product-table', ['products' => $expiredProducts])
                </div>

                {{-- Critical Products Tab --}}
                <div class="tab-pane fade" id="critical" role="tabpanel">
                    @include('expiration.partials.product-table', ['products' => $criticalProducts])
                </div>

                {{-- Soon to Expire Tab --}}
                <div class="tab-pane fade" id="soon" role="tabpanel">
                    @include('expiration.partials.product-table', ['products' => $soonToExpireProducts])
                </div>

                {{-- Valid Products Tab --}}
                <div class="tab-pane fade" id="valid" role="tabpanel">
                    @include('expiration.partials.product-table', ['products' => $validProducts])
                </div>
            </div>
        </div>
    </div>

</div>

<style>
    .nav-tabs .nav-link {
        color: #6c757d;
        border: none;
        border-bottom: 3px solid transparent;
        transition: all 0.3s ease;
    }

    .nav-tabs .nav-link:hover {
        border-bottom: 3px solid #dee2e6;
    }

    .nav-tabs .nav-link.active {
        color: #0d6efd;
        border-bottom: 3px solid #0d6efd;
        background-color: transparent;
    }

    .card {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .card:hover {
        transform: translateY(-2px);
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
    }
</style>
@endsection
