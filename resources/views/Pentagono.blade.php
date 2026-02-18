@extends('Layouts.Layout')
@section('title', 'Pentágono - Cálculo de Área y Perímetro')
@section('content')
<div class="container">
    <div class="card shadow-lg border-0" style="border-radius: 20px; overflow: hidden;">
        <!-- Header con gradiente verde -->
        <div class="card-header text-white text-center py-4" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);">
            <div class="mb-3">
                <i class="bi bi-pentagon" style="font-size: 5rem;"></i>
            </div>
            <h2 class="mb-0 fw-bold">Pentágono</h2>
            <p class="mb-0 mt-2">Calcula el área y perímetro de un pentágono regular</p>
        </div>

        <div class="card-body p-5" style="background: linear-gradient(to bottom, #ffffff 0%, #f0fdf4 100%);">
            <form action="/Practica2/Pentagono/{lado}/{apotema}" method="GET">
                @csrf

                <!-- Información de fórmulas -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="alert alert-success d-flex align-items-center" role="alert">
                            <i class="bi bi-calculator me-2"></i>
                            <div>
                                <strong>Área:</strong> (perímetro × apotema) / 2
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="alert alert-secondary d-flex align-items-center" role="alert">
                            <i class="bi bi-calculator me-2"></i>
                            <div>
                                <strong>Perímetro:</strong> 5 × lado
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Inputs principales -->
                <div class="row justify-content-center">
                    <div class="col-md-8">
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label for="lado" class="form-label fw-semibold fs-5">
                                    <i class="bi bi-pentagon-fill text-success"></i> Lado
                                </label>
                                <input type="number" id="lado" name="lado" step="0.01"
                                    class="form-control form-control-lg shadow-sm"
                                    placeholder="Ej: 6" required min="0.01" autofocus>
                                <small class="text-muted">Longitud de un lado</small>
                            </div>
                            <div class="col-md-6">
                                <label for="apotema" class="form-label fw-semibold fs-5">
                                    <i class="bi bi-arrows-collapse text-success"></i> Apotema
                                </label>
                                <input type="number" id="apotema" name="apotema" step="0.01"
                                    class="form-control form-control-lg shadow-sm"
                                    placeholder="Ej: 4.13" required min="0.01">
                                <small class="text-muted">Distancia centro-lado</small>
                            </div>
                        </div>

                        <!-- Botones -->
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-success btn-lg shadow" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); border: none;">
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
                    <i class="bi bi-info-circle-fill text-success" style="font-size: 2rem;"></i>
                    <h6 class="mt-2">¿Qué es la Apotema?</h6>
                    <p class="text-muted small mb-0">Es la distancia perpendicular desde el centro del pentágono hasta el punto medio de cualquier lado.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm" style="border-radius: 15px;">
                <div class="card-body text-center">
                    <i class="bi bi-lightbulb-fill text-warning" style="font-size: 2rem;"></i>
                    <h6 class="mt-2">Ejemplo</h6>
                    <p class="text-muted small mb-0">Lado = 6, Apotema = 4.13 → Área ≈ 61.95 unidades cuadradas.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm" style="border-radius: 15px;">
                <div class="card-body text-center">
                    <i class="bi bi-pentagon-fill text-primary" style="font-size: 2rem;"></i>
                    <h6 class="mt-2">Pentágono Regular</h6>
                    <p class="text-muted small mb-0">Todos los lados y ángulos son iguales en un pentágono regular.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .form-control:focus {
        border-color: #43e97b;
        box-shadow: 0 0 0 0.25rem rgba(67, 233, 123, 0.25);
    }
</style>
@endsection