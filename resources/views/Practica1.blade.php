@extends('Layouts.Layout')
@section('title', 'Práctica 1 - Tablas de Multiplicar')
@section('content')
<div class="container">
    <div class="card shadow-lg border-0" style="border-radius: 20px; overflow: hidden;">
        <!-- Header del formulario con gradiente rosa -->
        <div class="card-header text-white text-center py-4" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
            <h2 class="mb-0 fw-bold">
                <i class="bi bi-calculator-fill"></i> Tablas de Multiplicar
            </h2>
            <p class="mb-0 mt-2">Calcula cualquier tabla de multiplicar del 1 al 100</p>
        </div>

        <div class="card-body p-5" style="background: linear-gradient(to bottom, #ffffff 0%, #fff5f7 100%);">
            <form action="/Practica1/{number}" method="GET">
                @csrf

                <div class="row justify-content-center">
                    <div class="col-md-6">
                        <!-- Info Box -->
                        <div class="alert alert-info d-flex align-items-center mb-4" role="alert">
                            <i class="bi bi-info-circle-fill me-2"></i>
                            <div>
                                <strong>¿Cómo funciona?</strong> Ingresa un número del 1 al 100 y obtendrás su tabla de multiplicar completa.
                            </div>
                        </div>

                        <!-- Input -->
                        <div class="mb-4">
                            <label for="number" class="form-label fw-semibold fs-5">
                                <i class="bi bi-123 text-danger"></i> Ingresa un Número
                            </label>
                            <input type="number" id="number" name="number" class="form-control form-control-lg shadow-sm"
                                placeholder="Ej: 5" required min="1" max="100" autofocus>
                            <small class="text-muted">Valores permitidos: 1 - 100</small>
                        </div>

                        <!-- Botones -->
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-danger btn-lg shadow">
                                <i class="bi bi-calculator"></i> Calcular Tabla
                            </button>
                            <a href="/" class="btn btn-outline-secondary">
                                <i class="bi bi-house"></i> Volver al Inicio
                            </a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Ejemplo visual -->
    <div class="row mt-4 g-3">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm" style="border-radius: 15px;">
                <div class="card-body text-center">
                    <i class="bi bi-lightbulb-fill text-warning" style="font-size: 2rem;"></i>
                    <h5 class="mt-2">Ejemplo</h5>
                    <p class="text-muted small">Si ingresas el número 5, obtendrás la tabla del 1x5 hasta el 10x5</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm" style="border-radius: 15px;">
                <div class="card-body text-center">
                    <i class="bi bi-check-circle-fill text-success" style="font-size: 2rem;"></i>
                    <h5 class="mt-2">Precisión</h5>
                    <p class="text-muted small">Resultados precisos y rápidos para cualquier número</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm" style="border-radius: 15px;">
                <div class="card-body text-center">
                    <i class="bi bi-star-fill text-primary" style="font-size: 2rem;"></i>
                    <h5 class="mt-2">Educativo</h5>
                    <p class="text-muted small">Ideal para aprender y practicar matemáticas</p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .form-control:focus {
        border-color: #f5576c;
        box-shadow: 0 0 0 0.25rem rgba(245, 87, 108, 0.25);
    }
</style>
@endsection