@extends('Layouts.Layout')
@section('title', 'Círculo - Cálculo de Área y Perímetro')
@section('content')
<div class="container">
    <div class="card shadow-lg border-0" style="border-radius: 20px; overflow: hidden;">
        <!-- Header con gradiente púrpura -->
        <div class="card-header text-white text-center py-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
            <div class="mb-3">
                <i class="bi bi-circle" style="font-size: 5rem;"></i>
            </div>
            <h2 class="mb-0 fw-bold">Círculo</h2>
            <p class="mb-0 mt-2">Calcula el área y perímetro de un círculo</p>
        </div>

        <div class="card-body p-5" style="background: linear-gradient(to bottom, #ffffff 0%, #f8f9fa 100%);">
            <form action="/Practica2/Circulo/{radio}" method="GET">
                @csrf

                <!-- Información de fórmulas -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="alert alert-primary d-flex align-items-center" role="alert">
                            <i class="bi bi-calculator me-2"></i>
                            <div>
                                <strong>Área:</strong> π × r²
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="alert alert-secondary d-flex align-items-center" role="alert">
                            <i class="bi bi-calculator me-2"></i>
                            <div>
                                <strong>Perímetro:</strong> 2 × π × r
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Input principal -->
                <div class="row justify-content-center">
                    <div class="col-md-6">
                        <div class="mb-4">
                            <label for="radio" class="form-label fw-semibold fs-5">
                                <i class="bi bi-rulers text-primary"></i> Radio del Círculo
                            </label>
                            <input type="number" id="radio" name="radio" step="0.01"
                                class="form-control form-control-lg shadow-sm"
                                placeholder="Ej: 5.5" required min="0.01" autofocus>
                            <small class="text-muted">Ingresa el radio en unidades (cm, m, etc.)</small>
                        </div>

                        <!-- Botones -->
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg shadow" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none;">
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
        <div class="col-md-6">
            <div class="card border-0 shadow-sm" style="border-radius: 15px;">
                <div class="card-body">
                    <h5 class="text-primary"><i class="bi bi-info-circle-fill"></i> ¿Qué es el Radio?</h5>
                    <p class="text-muted mb-0">El radio es la distancia desde el centro del círculo hasta cualquier punto de su circunferencia.</p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-0 shadow-sm" style="border-radius: 15px;">
                <div class="card-body">
                    <h5 class="text-primary"><i class="bi bi-lightbulb-fill"></i> Ejemplo</h5>
                    <p class="text-muted mb-0">Si el radio es 5, el área será aproximadamente 78.54 unidades cuadradas.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .form-control:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.25rem rgba(102, 126, 234, 0.25);
    }
</style>
@endsection