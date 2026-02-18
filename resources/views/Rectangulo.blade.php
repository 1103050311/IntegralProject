@extends('Layouts.Layout')
@section('title', 'Rectángulo - Cálculo de Área y Perímetro')
@section('content')
<div class="container">
    <div class="card shadow-lg border-0" style="border-radius: 20px; overflow: hidden;">
        <!-- Header con gradiente azul -->
        <div class="card-header text-white text-center py-4" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
            <div class="mb-3">
                <i class="bi bi-square" style="font-size: 5rem;"></i>
            </div>
            <h2 class="mb-0 fw-bold">Rectángulo</h2>
            <p class="mb-0 mt-2">Calcula el área y perímetro de un rectángulo</p>
        </div>

        <div class="card-body p-5" style="background: linear-gradient(to bottom, #ffffff 0%, #f0f9ff 100%);">
            <form action="/Practica2/Rectangulo/{base}/{altura}" method="GET">
                @csrf

                <!-- Información de fórmulas -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="alert alert-info d-flex align-items-center" role="alert">
                            <i class="bi bi-calculator me-2"></i>
                            <div>
                                <strong>Área:</strong> base × altura
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="alert alert-secondary d-flex align-items-center" role="alert">
                            <i class="bi bi-calculator me-2"></i>
                            <div>
                                <strong>Perímetro:</strong> 2 × (base + altura)
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Inputs principales -->
                <div class="row justify-content-center">
                    <div class="col-md-8">
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label for="base" class="form-label fw-semibold fs-5">
                                    <i class="bi bi-arrows-expand text-info"></i> Base
                                </label>
                                <input type="number" id="base" name="base" step="0.01"
                                    class="form-control form-control-lg shadow-sm"
                                    placeholder="Ej: 10" required min="0.01" autofocus>
                                <small class="text-muted">Ancho del rectángulo</small>
                            </div>
                            <div class="col-md-6">
                                <label for="altura" class="form-label fw-semibold fs-5">
                                    <i class="bi bi-arrows-vertical text-info"></i> Altura
                                </label>
                                <input type="number" id="altura" name="altura" step="0.01"
                                    class="form-control form-control-lg shadow-sm"
                                    placeholder="Ej: 5" required min="0.01">
                                <small class="text-muted">Alto del rectángulo</small>
                            </div>
                        </div>

                        <!-- Botones -->
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-info btn-lg shadow" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); border: none;">
                                <i class="bi bi-calculator-fill"></i> Calcular
                            </button>
                            <a href="/Practica2" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-left"></i> Volver a Figuras
                            </a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Info adicional -->
    <div class="row mt-4 g-3">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm" style="border-radius: 15px;">
                <div class="card-body text-center">
                    <i class="bi bi-info-circle-fill text-info" style="font-size: 2rem;"></i>
                    <h6 class="mt-2">Base y Altura</h6>
                    <p class="text-muted small mb-0">La base es el lado horizontal y la altura es el lado vertical del rectángulo.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm" style="border-radius: 15px;">
                <div class="card-body text-center">
                    <i class="bi bi-lightbulb-fill text-warning" style="font-size: 2rem;"></i>
                    <h6 class="mt-2">Ejemplo</h6>
                    <p class="text-muted small mb-0">Base = 10, Altura = 5 → Área = 50 unidades cuadradas.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm" style="border-radius: 15px;">
                <div class="card-body text-center">
                    <i class="bi bi-square-fill text-success" style="font-size: 2rem;"></i>
                    <h6 class="mt-2">Cuadrado</h6>
                    <p class="text-muted small mb-0">Si base = altura, tienes un cuadrado especial.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .form-control:focus {
        border-color: #4facfe;
        box-shadow: 0 0 0 0.25rem rgba(79, 172, 254, 0.25);
    }
</style>
@endsection