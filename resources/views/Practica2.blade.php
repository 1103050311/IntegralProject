@extends('Layouts.Layout')
@section('title', 'Práctica 2 - Figuras Geométricas')
@section('content')
<div class="container">
    <!-- Header -->
    <div class="text-center mb-4">
        <h1 class="display-4 fw-bold" style="color: #00BCD4;">
            <i class="bi bi-grid-3x3-gap-fill"></i> Figuras Geométricas
        </h1>
        <p class="lead text-muted">Selecciona una figura para calcular su área y perímetro</p>
    </div>

    <!-- Cards de Figuras -->
    <div class="row g-4 justify-content-center">
        <!-- Círculo -->
        <div class="col-md-4">
            <a href="/Practica2/Circulo" class="text-decoration-none">
                <div class="card h-100 border-0 shadow hover-card" style="border-radius: 20px; transition: all 0.3s;">
                    <div class="card-header text-white text-center py-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                        <i class="bi bi-circle" style="font-size: 4rem;"></i>
                        <h3 class="mt-3 mb-0 fw-bold">Círculo</h3>
                    </div>
                    <div class="card-body p-4">
                        <h5 class="text-center mb-3" style="color: #667eea;">Fórmulas</h5>
                        <div class="mb-3">
                            <strong>Área:</strong>
                            <span class="badge bg-primary ms-2">π × r²</span>
                        </div>
                        <div class="mb-3">
                            <strong>Perímetro:</strong>
                            <span class="badge bg-secondary ms-2">2 × π × r</span>
                        </div>
                        <hr>
                        <p class="text-muted small mb-0">
                            <i class="bi bi-info-circle"></i> Solo necesitas el radio
                        </p>
                    </div>
                    <div class="card-footer bg-light text-center">
                        <span class="text-primary fw-bold">Clic para calcular <i class="bi bi-arrow-right"></i></span>
                    </div>
                </div>
            </a>
        </div>

        <!-- Rectángulo -->
        <div class="col-md-4">
            <a href="/Practica2/Rectangulo" class="text-decoration-none">
                <div class="card h-100 border-0 shadow hover-card" style="border-radius: 20px; transition: all 0.3s;">
                    <div class="card-header text-white text-center py-4" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                        <i class="bi bi-square" style="font-size: 4rem;"></i>
                        <h3 class="mt-3 mb-0 fw-bold">Rectángulo</h3>
                    </div>
                    <div class="card-body p-4">
                        <h5 class="text-center mb-3" style="color: #4facfe;">Fórmulas</h5>
                        <div class="mb-3">
                            <strong>Área:</strong>
                            <span class="badge bg-info ms-2">base × altura</span>
                        </div>
                        <div class="mb-3">
                            <strong>Perímetro:</strong>
                            <span class="badge bg-secondary ms-2">2 × (base + altura)</span>
                        </div>
                        <hr>
                        <p class="text-muted small mb-0">
                            <i class="bi bi-info-circle"></i> Requiere base y altura
                        </p>
                    </div>
                    <div class="card-footer bg-light text-center">
                        <span class="text-info fw-bold">Clic para calcular <i class="bi bi-arrow-right"></i></span>
                    </div>
                </div>
            </a>
        </div>

        <!-- Pentágono -->
        <div class="col-md-4">
            <a href="/Practica2/Pentagono" class="text-decoration-none">
                <div class="card h-100 border-0 shadow hover-card" style="border-radius: 20px; transition: all 0.3s;">
                    <div class="card-header text-white text-center py-4" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);">
                        <i class="bi bi-pentagon" style="font-size: 4rem;"></i>
                        <h3 class="mt-3 mb-0 fw-bold">Pentágono</h3>
                    </div>
                    <div class="card-body p-4">
                        <h5 class="text-center mb-3" style="color: #43e97b;">Fórmulas</h5>
                        <div class="mb-3">
                            <strong>Área:</strong>
                            <span class="badge bg-success ms-2">(perímetro × apotema) / 2</span>
                        </div>
                        <div class="mb-3">
                            <strong>Perímetro:</strong>
                            <span class="badge bg-secondary ms-2">5 × lado</span>
                        </div>
                        <hr>
                        <p class="text-muted small mb-0">
                            <i class="bi bi-info-circle"></i> Requiere lado y apotema
                        </p>
                    </div>
                    <div class="card-footer bg-light text-center">
                        <span class="text-success fw-bold">Clic para calcular <i class="bi bi-arrow-right"></i></span>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <!-- Info adicional -->
    <div class="alert alert-primary mt-5 d-flex align-items-center" role="alert">
        <i class="bi bi-lightbulb-fill me-2 fs-4"></i>
        <div>
            <strong>Tip:</strong> Haz clic en cualquier figura para acceder a la calculadora específica y obtener resultados instantáneos.
        </div>
    </div>

    <!-- Botón volver -->
    <div class="text-center mt-4">
        <a href="/" class="btn btn-outline-secondary btn-lg">
            <i class="bi bi-house"></i> Volver al Inicio
        </a>
    </div>
</div>

<style>
    .hover-card {
        transform: translateY(0);
    }

    .hover-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2) !important;
    }
</style>
@endsection