@extends('layouts.app')


@section('content')
<div class="container-fluid py-5" style="background: transparent;">

    <div class="text-center mb-5 bg-white p-4 rounded shadow-sm">
        <h1 class="display-4 text-primary fw-bold mb-2">Empaque</h1>
        <h3 class="fw-light mb-3">Vuelo: <span class="fw-bold text-warning">{{ $manifest->flight_number }}</span></h3>
        <p class="lead mb-0">Estado:
            @php
            $isComplete = $this->isManifestComplete();
            $statusText = $isComplete ? 'COMPLETADO' : 'EN PROGRESO';
            $statusClass = $isComplete ? 'bg-success' : 'bg-info';
            @endphp
            <span class="badge {{ $statusClass }} fs-5 px-4 py-2 rounded-pill">
                <i class="bi bi-check-circle-fill me-2"></i>{{ $statusText }}
            </span>
        </p>

    </div>

    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
        <!-- Guía Asistida Mejorada -->
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-body d-flex flex-column justify-content-center">
                    <h4 class="card-title mb-4 text-center text-success"><i class="bi bi-chat-dots-fill icon-large me-2"></i>Feedback</h4>

                    <div class="alert alert-{{ $feedbackStatus }} text-center p-4 fs-4 fw-bold feedback-alert" style="min-height: 250px; display: flex; align-items: center; justify-content: center; border-radius: 15px;">
                        <span class="d-block">
                            @if($feedbackStatus == 'success')
                            <i class="bi bi-check-circle-fill me-2 animate-icon"></i>
                            @elseif($feedbackStatus == 'danger')
                            <i class="bi bi-exclamation-triangle-fill me-2 animate-shake"></i>
                            @elseif($feedbackStatus == 'warning')
                            <i class="bi bi-lightbulb-fill me-2 animate-pulse"></i>
                            @else
                            <i class="bi bi-info-circle-fill me-2"></i>
                            @endif
                            {{ $feedbackMessage }}
                        </span>
                    </div>

                    @if($this->isManifestComplete())
                    <div class="alert alert-success mt-4 text-center p-3 rounded-3">
                        <i class="bi bi-trophy-fill fs-3 text-warning mb-2"></i><br>
                        ¡Empaque Finalizado!
                        <a href="{{ route('packing.report', $manifest) }}" class="btn btn-success btn-custom d-block mt-3 fw-bold">
                            <i class="bi bi-bar-chart-fill me-2"></i>Ver reporte
                        </a>
                    </div>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card h-100 shadow-sm border-0 transition-hover">
                <div class="card-body d-flex flex-column">

                    <h4 class="card-title mb-4 text-center text-primary"><i class="bi bi-upc-scan icon-large me-2"></i>Escaneo de Código de Barras / QR</h4>

                    <div id="reader-container" class="reader-container mb-4 p-4">
                        <div id="reader" style="width: 100%; max-width: 400px; margin: 0 auto;"></div>
                        <p id="resultado" class="text-muted mt-3 text-center"><i class="bi bi-eye me-2"></i>Esperando lectura...</p>
                        <script src="https://unpkg.com/html5-qrcode@2.3.8/minified/html5-qrcode.min.js"></script>
                        <script>
                            let currentSku = '';
                            let html5QrCodeScanner = null;

                            document.addEventListener('DOMContentLoaded', function() {
                                const resultElem = document.getElementById('resultado');
                                html5QrCodeScanner = new Html5Qrcode("reader");

                                Html5Qrcode.getCameras().then(cameras => {
                                    if (cameras && cameras.length) {
                                        const cameraId = cameras[0].id;
                                        console.log('Iniciando cámara:', cameras[0].label);

                                        html5QrCodeScanner.start(
                                            cameraId, {
                                                fps: 10,
                                                qrbox: {
                                                    width: 400,
                                                    height: 150
                                                },
                                                formatsToSupport: [
                                                    Html5QrcodeSupportedFormats.QR_CODE,
                                                    Html5QrcodeSupportedFormats.CODE_128,
                                                    Html5QrcodeSupportedFormats.CODE_39,
                                                    Html5QrcodeSupportedFormats.CODE_93,
                                                    Html5QrcodeSupportedFormats.EAN_13,
                                                    Html5QrcodeSupportedFormats.EAN_8,
                                                    Html5QrcodeSupportedFormats.UPC_A,
                                                    Html5QrcodeSupportedFormats.UPC_E,
                                                    Html5QrcodeSupportedFormats.ITF,
                                                    Html5QrcodeSupportedFormats.CODE_39_VIN
                                                ]
                                            },
                                            (decodedText, decodedResult) => {
                                                currentSku = decodedText;
                                                resultElem.innerHTML = `<i class='bi bi-check-circle-fill me-2'></i>SKU detectado: <b>${decodedText}</b>`;

                                                html5QrCodeScanner.stop();

                                                // Llamar a Livewire para procesar el SKU
                                                window.livewire.emit('processSku', decodedText);

                                                document.getElementById('skuDetectado').textContent = decodedText;
                                                const modal = new bootstrap.Modal(document.getElementById('fechaCaducidadModal'));
                                                modal.show();
                                            },
                                            (errorMessage) => {}
                                        ).catch(err => {
                                            resultElem.innerHTML = `<span class='text-danger'>Error al iniciar el escáner: ${err}</span>`;
                                            console.error('Error:', err);
                                        });
                                    } else {
                                        resultElem.innerHTML = `<span class='text-danger'>No se encontraron cámaras disponibles</span>`;
                                    }
                                }).catch(err => {
                                    resultElem.innerHTML = `<span class='text-danger'>Error al acceder a las cámaras: ${err}</span>`;
                                    console.error('Error al listar cámaras:', err);
                                });
                            });

                            function guardarSku() {
                                const fechaCaducidad = document.getElementById('fechaCaducidad').value;
                                const resultElem = document.getElementById('resultado');

                                if (!fechaCaducidad) {
                                    alert('Por favor ingrese la fecha de caducidad');
                                    return;
                                }

                                fetch('/guardar-sku', {
                                        method: 'POST',
                                        headers: {
                                            'Content-Type': 'application/json',
                                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                                        },
                                        body: JSON.stringify({
                                            sku: currentSku,
                                            fecha_caducidad: fechaCaducidad
                                        })
                                    })
                                    .then(response => response.json())
                                    .then(data => {
                                        if (data.success) {
                                            resultElem.innerHTML = `<i class='bi bi-check-circle-fill me-2 text-success'></i>SKU: <b>${currentSku}</b><br><span class='text-success'>Guardado correctamente</span>`;
                                            bootstrap.Modal.getInstance(document.getElementById('fechaCaducidadModal')).hide();
                                            document.getElementById('fechaCaducidad').value = '';
                                            setTimeout(() => {
                                                location.reload();
                                            }, 2000);
                                        } else {
                                            resultElem.innerHTML += `<br><span class='text-danger'>Error al guardar</span>`;
                                        }
                                    })
                                    .catch(() => {
                                        resultElem.innerHTML += `<br><span class='text-danger'>Error de red</span>`;
                                    });
                            }
                        </script>
                    </div>

                    <hr class="my-4" style="border-top: 2px solid #007bff;">

                    <h5 class="text-primary mb-3"><i class="bi bi-speedometer2 me-2"></i>Métricas de Eficiencia</h5>
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="card bg-info text-white text-center">
                                <div class="card-body p-2">
                                    <h3 class="mb-0">{{ $this->elapsedTime }}</h3>
                                    <small>Tiempo</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="card bg-success text-white text-center">
                                <div class="card-body p-2">
                                    <h3 class="mb-0">{{ $this->accuracy }}%</h3>
                                    <small>Precisión</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="card bg-primary text-white text-center">
                                <div class="card-body p-2">
                                    <h4 class="mb-0">{{ $totalScans }}</h4>
                                    <small>Total</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="card bg-success text-white text-center">
                                <div class="card-body p-2">
                                    <h4 class="mb-0">{{ $correctScans }}</h4>
                                    <small>Correctos</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="card bg-danger text-white text-center">
                                <div class="card-body p-2">
                                    <h4 class="mb-0">{{ $errorScans }}</h4>
                                    <small>Errores</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>



        <!-- Manifiesto Digital Mejorado -->
        <div class="col-lg-12">
            <div class="card h-100">
                <div class="card-body">
                    <h4 class="card-title mb-4 text-center text-info"><i class="bi bi-list-check icon-large me-2"></i>Manifiesto Digital</h4>
                    <ul class="list-group list-group-flush">
                        @foreach($requiredItems as $item => $required)
                        @php
                        $packed = $packedItems[$item] ?? 0;
                        $isComplete = $packed >= $required;
                        $statusClass = $isComplete ? 'list-group-item-success' : 'list-group-item-light';
                        $badgeClass = $isComplete ? 'bg-success' : 'bg-secondary';
                        $icon = $isComplete ? 'bi-check-circle-fill' : 'bi-circle';
                        @endphp
                        <li class="list-group-item d-flex justify-content-between align-items-center {{ $statusClass }} rounded-3">
                            <span class="fw-medium"><i class="bi {{ $icon }} me-2"></i>{{ ucwords(str_replace('_', ' ', $item)) }}</span>
                            <span class="badge {{ $badgeClass }} rounded-pill fs-6 px-3 py-2">
                                {{ $packed }} / {{ $required }}
                            </span>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Botones de Navegación -->
    <div class="text-center mt-5">
        <a href="{{ route('skus.index') }}" class="btn btn-success btn-lg shadow-lg me-3">
            <i class="bi bi-table me-2"></i>Ver SKUs Registrados
        </a>
        <a href="{{ route('dashboard') }}" class="btn btn-outline-light btn-lg btn-custom shadow-lg" style="background: rgba(255,255,255,0.1); border-color: white; color: black;">
            <i class="bi bi-arrow-left me-2"></i>Volver al Dashboard
        </a>
    </div>

</div>

<!-- Sistema de Sonidos para Feedback -->
<script>
    // Sonidos de feedback (usando Web Audio API)
    const audioContext = new(window.AudioContext || window.webkitAudioContext)();

    function playSuccessSound() {
        const oscillator = audioContext.createOscillator();
        const gainNode = audioContext.createGain();

        oscillator.connect(gainNode);
        gainNode.connect(audioContext.destination);

        oscillator.frequency.value = 800;
        oscillator.type = 'sine';

        gainNode.gain.setValueAtTime(0.3, audioContext.currentTime);
        gainNode.gain.exponentialRampToValueAtTime(0.01, audioContext.currentTime + 0.2);

        oscillator.start(audioContext.currentTime);
        oscillator.stop(audioContext.currentTime + 0.2);
    }

    function playErrorSound() {
        const oscillator = audioContext.createOscillator();
        const gainNode = audioContext.createGain();

        oscillator.connect(gainNode);
        gainNode.connect(audioContext.destination);

        oscillator.frequency.value = 200;
        oscillator.type = 'sawtooth';

        gainNode.gain.setValueAtTime(0.5, audioContext.currentTime);
        gainNode.gain.exponentialRampToValueAtTime(0.01, audioContext.currentTime + 0.5);

        oscillator.start(audioContext.currentTime);
        oscillator.stop(audioContext.currentTime + 0.5);
    }

    // Escuchar eventos de Livewire
    window.addEventListener('playSuccessSound', event => {
        playSuccessSound();
    });

    window.addEventListener('playErrorSound', event => {
        playErrorSound();
    });
</script>

<!-- Modal para Fecha de Caducidad -->
<div class="modal fade" id="fechaCaducidadModal" tabindex="-1" aria-labelledby="fechaCaducidadModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="fechaCaducidadModalLabel">
                    <i class="bi bi-calendar-check me-2"></i>Fecha de Caducidad
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-info">
                    <i class="bi bi-info-circle me-2"></i>
                    SKU detectado: <strong id="skuDetectado"></strong>
                </div>
                <div class="mb-3">
                    <label for="fechaCaducidad" class="form-label fw-bold">
                        <i class="bi bi-calendar3 me-2"></i>Ingrese la fecha de caducidad:
                    </label>
                    <input type="date" class="form-control form-control-lg" id="fechaCaducidad" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x-circle me-2"></i>Cancelar
                </button>
                <button type="button" class="btn btn-primary" onclick="guardarSku()">
                    <i class="bi bi-save me-2"></i>Guardar
                </button>
            </div>
        </div>
    </div>
</div>

<style>
    /* Animaciones para Feedback Visual */
    @keyframes shake {

        0%,
        100% {
            transform: translateX(0);
        }

        10%,
        30%,
        50%,
        70%,
        90% {
            transform: translateX(-5px);
        }

        20%,
        40%,
        60%,
        80% {
            transform: translateX(5px);
        }
    }

    @keyframes pulse {

        0%,
        100% {
            opacity: 1;
        }

        50% {
            opacity: 0.5;
        }
    }

    @keyframes popIn {
        0% {
            transform: scale(0.8);
            opacity: 0;
        }

        50% {
            transform: scale(1.05);
        }

        100% {
            transform: scale(1);
            opacity: 1;
        }
    }

    .animate-shake {
        animation: shake 0.5s;
    }

    .animate-pulse {
        animation: pulse 1s infinite;
    }

    .animate-icon {
        animation: popIn 0.3s;
    }

    .feedback-alert {
        transition: all 0.3s ease-in-out;
    }

    /* Efecto hover en las tarjetas de métricas */
    .card {
        transition: transform 0.2s;
    }

    .card:hover {
        transform: translateY(-3px);
    }
</style>

@endsection