@extends('layouts.app')

@section('content')
<div class="container py-5">

    {{-- Header --}}
    <div class="text-center mb-5">
        <h1 class="display-4 text-primary fw-bold mb-2">
            <i class="bi bi-magic me-3"></i>Predictor Inteligente de Manifiestos
        </h1>
        <p class="text-muted">Genera recomendaciones basadas en datos históricos</p>
    </div>

    {{-- Form --}}
    <div class="row justify-content-center mb-5">
        <div class="col-lg-6">
            <div class="card border-0 shadow">
                <div class="card-body p-4">
                    <form method="GET" action="{{ route('prediction.predict') }}">
                        <div class="mb-4">
                            <label for="flight_type" class="form-label fw-bold">Tipo de Vuelo</label>
                            <select name="flight_type" id="flight_type" class="form-select form-select-lg" required>
                                <option value="short-haul" {{ $flightType == 'short-haul' ? 'selected' : '' }}>Short-Haul (Corta Distancia)</option>
                                <option value="medium-haul" {{ $flightType == 'medium-haul' ? 'selected' : '' }}>Medium-Haul (Media Distancia)</option>
                                <option value="long-haul" {{ $flightType == 'long-haul' ? 'selected' : '' }}>Long-Haul (Larga Distancia)</option>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label for="passenger_count" class="form-label fw-bold">Número de Pasajeros (Opcional)</label>
                            <input type="number" name="passenger_count" id="passenger_count" class="form-control form-control-lg"
                                   placeholder="Ej: 250" value="{{ $passengerCount }}">
                            <small class="text-muted">Si lo proporcionas, ajustaremos la predicción proporcionalmente</small>
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg w-100">
                            <i class="bi bi-calculator me-2"></i>Generar Predicción
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @if($predictions && $predictions->count() > 0)
    {{-- Results --}}
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-lg">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">
                        <i class="bi bi-check-circle-fill me-2"></i>
                        Predicción para {{ ucfirst(str_replace('-', ' ', $flightType)) }}
                        @if($passengerCount)
                            - {{ $passengerCount }} pasajeros
                        @endif
                    </h4>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Producto</th>
                                    <th>ID Producto</th>
                                    <th class="text-center">Cantidad Recomendada</th>
                                    <th class="text-center">Nivel de Confianza</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($predictions as $prediction)
                                <tr>
                                    <td>
                                        <strong>{{ $prediction['product_name'] }}</strong>
                                    </td>
                                    <td>
                                        <code class="text-primary">{{ $prediction['product_id'] }}</code>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-dark fs-5 px-3 py-2">
                                            {{ $prediction['predicted_qty'] }} unidades
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        @php
                                            $confidenceClass = [
                                                'high' => 'success',
                                                'medium' => 'warning',
                                                'low' => 'secondary'
                                            ][$prediction['confidence']] ?? 'secondary';

                                            $confidenceLabel = [
                                                'high' => 'Alta (10+ vuelos)',
                                                'medium' => 'Media (5-9 vuelos)',
                                                'low' => 'Baja (<5 vuelos)'
                                            ][$prediction['confidence']] ?? 'Desconocido';
                                        @endphp
                                        <span class="badge bg-{{ $confidenceClass }} text-uppercase px-3 py-2">
                                            <i class="bi bi-{{ $prediction['confidence'] == 'high' ? 'check-circle-fill' : ($prediction['confidence'] == 'medium' ? 'dash-circle' : 'question-circle') }} me-1"></i>
                                            {{ $confidenceLabel }}
                                        </span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="table-light">
                                <tr>
                                    <th colspan="2" class="text-end">TOTAL:</th>
                                    <th class="text-center">
                                        <span class="badge bg-primary fs-5 px-3 py-2">
                                            {{ $predictions->sum('predicted_qty') }} items
                                        </span>
                                    </th>
                                    <th></th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>

            {{-- Action Buttons --}}
            <div class="mt-4 text-center">
                <a href="{{ route('prediction.index') }}" class="btn btn-outline-secondary me-2">
                    <i class="bi bi-arrow-left me-2"></i>Volver al Dashboard
                </a>
                <button class="btn btn-success" onclick="window.print()">
                    <i class="bi bi-printer me-2"></i>Imprimir Manifiesto
                </button>
            </div>
        </div>
    </div>
    @endif

</div>

<style>
@media print {
    .btn, .card-header { display: none; }
    .card { box-shadow: none !important; border: 1px solid #000 !important; }
}
</style>
@endsection
