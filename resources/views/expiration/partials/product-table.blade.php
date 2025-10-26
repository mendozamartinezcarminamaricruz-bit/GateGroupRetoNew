@if($products->count() > 0)
<div class="table-responsive">
    <table class="table table-hover align-middle">
        <thead class="table-light">
            <tr>
                <th>ID Producto</th>
                <th>Nombre del Producto</th>
                <th>Peso/Volumen</th>
                <th>LOT</th>
                <th>SKU</th>
                <th>Fecha Caducidad</th>
                <th>Días Restantes</th>
                <th>Cantidad</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $product)
            <tr>
                <td><code class="text-dark fw-bold">{{ $product->product_id }}</code></td>
                <td>
                    <strong>{{ $product->product_name }}</strong>
                </td>
                <td>
                    @if($product->weight_or_volume)
                        <span class="badge bg-light text-dark border">{{ $product->weight_or_volume }}</span>
                    @else
                        <span class="text-muted">-</span>
                    @endif
                </td>
                <td><span class="badge bg-secondary">{{ $product->lot_number }}</span></td>
                <td>
                    @if($product->sku)
                        <code class="text-success">{{ $product->sku }}</code>
                    @else
                        <span class="text-muted">-</span>
                    @endif
                </td>
                <td>
                    <i class="bi bi-calendar3 me-1"></i>
                    {{ $product->expiry_date->format('d/m/Y') }}
                </td>
                <td>
                    @if($product->days_until_expiry !== null)
                        @if($product->days_until_expiry < 0)
                            <span class="badge bg-danger">
                                <i class="bi bi-x-circle-fill me-1"></i>
                                Vencido hace {{ abs($product->days_until_expiry) }} días
                            </span>
                        @else
                            <span class="badge bg-{{ $product->status_badge_class }} fs-6">
                                {{ $product->days_until_expiry }} días
                            </span>
                        @endif
                    @else
                        <span class="text-muted">-</span>
                    @endif
                </td>
                <td>
                    <span class="badge bg-dark rounded-pill px-3 py-2">
                        <i class="bi bi-box me-1"></i>
                        {{ $product->quantity }}
                    </span>
                </td>
                <td>
                    <span class="badge bg-{{ $product->status_badge_class }} text-uppercase px-3 py-2">
                        @if($product->status === 'vencido')
                            <i class="bi bi-x-circle-fill me-1"></i>
                        @elseif($product->status === 'critico')
                            <i class="bi bi-exclamation-triangle-fill me-1"></i>
                        @elseif($product->status === 'proximo_vencer')
                            <i class="bi bi-clock-fill me-1"></i>
                        @else
                            <i class="bi bi-check-circle-fill me-1"></i>
                        @endif
                        {{ $product->status_label }}
                    </span>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@else
<div class="text-center py-5">
    <i class="bi bi-inbox display-1 text-muted"></i>
    <h5 class="text-muted mt-3">No hay productos en esta categoría</h5>
</div>
@endif
